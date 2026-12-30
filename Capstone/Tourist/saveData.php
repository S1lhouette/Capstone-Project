<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php'; 

// Set content type to JSON
header('Content-Type: application/json');

// Initialize a response array
$response = ['success' => false, 'message' => ''];

if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Tourist') {
    $response['message'] = "Unauthorized access.";
    echo json_encode($response);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userID = $_SESSION['userID'] ?? '';
    $city = $_POST['city'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $adults = intval($_POST['adults'] ?? 0);
    $children = intval($_POST['children'] ?? 0);
    $elderly = intval($_POST['elderly'] ?? 0);
    $pax = $adults + $children + $elderly;
    $approvalStatus = 'Approved'; // Default approval status

    // Validate input
    if (empty($city) || empty($start_date) || empty($end_date) || $pax <= 0) {
        $response['message'] = "Invalid input. Please select a city, valid date range, and at least one pax.";
        echo json_encode($response);
        exit();
    }

    // Calculate trip duration in days
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = $start->diff($end);
    $days = $interval->days + 1;

    if ($days <= 0) {
        $response['message'] = "End date must be after start date.";
        echo json_encode($response);
        exit();
    }

    // Step 1: Request AI-generated itinerary
    $data = [
        'user_id' => $userID,
        'city' => $city,
        'days' => $days,
        'start_date' => $start_date,
        'end_date' => $end_date,
        'pax' => $pax,
        'adults' => $adults,
        'children' => $children,
        'elderly' => $elderly
    ];

    $options = [
        'http' => [
            'header' => "Content-type: application/json\r\n",
            'method' => 'POST',
            'timeout' => 30, // Increased timeout for AI generation
            'content' => json_encode($data),
            'ignore_errors' => true // Get full response even on HTTP errors
        ],
    ];
    $context = stream_context_create($options);
    $responseAI = @file_get_contents('http://localhost:3000/generate', false, $context);

    if ($responseAI === false) {
        $response['message'] = "AI server not responding. Please ensure your Node.js server is running and accessible.";
        echo json_encode($response);
        exit();
    }

    $parsed = json_decode($responseAI, true);

    // Check for JSON decoding errors or invalid structure
    if (json_last_error() !== JSON_ERROR_NONE) {
        $response['message'] = "AI response is not valid JSON. Error: " . json_last_error_msg() . ". Raw: " . substr($responseAI, 0, 200);
        file_put_contents('debug_log_ai_invalid_json.txt', "AI Response:\n{$responseAI}");
        echo json_encode($response);
        exit();
    }

    if (!is_array($parsed) || !isset($parsed['title']) || !isset($parsed['itinerary'])) {
        $response['message'] = "Invalid AI response format. Missing 'title' or 'itinerary'.";
        file_put_contents('debug_log_ai_invalid_format.txt', "AI Response:\n{$responseAI}");
        echo json_encode($response);
        exit();
    }

    $title = $parsed['title'];
    $itinerary = $parsed['itinerary'];


    if (!isset($dbConn) || !$dbConn) {
        $response['message'] = "Database connection error in save_data.php.";
        echo json_encode($response);
        exit();
    }

    $dbConn->begin_transaction();
    $tripId = null; 

    try {
        $stmt = $dbConn->prepare("
            INSERT INTO itineraryrequests (userID, city, duration, startDate, endDate, pax, adultnum, childNum, elderlyNum, title, approvalStatus)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        if (!$stmt) {
            throw new Exception("Prepare statement for itineraryrequests failed: " . $dbConn->error);
        }
        $stmt->bind_param("ssissiiiiss", $userID, $city, $days, $start_date, $end_date, $pax, $adults, $children, $elderly, $title, $approvalStatus);
        
        if (!$stmt->execute()) {
            throw new Exception("Execute statement for itineraryrequests failed: " . $stmt->error);
        }
        $stmt->close(); // Close the insert statement

        $retrieveTripIdStmt = $dbConn->prepare("SELECT tripID FROM itineraryrequests WHERE userID = ? AND city = ? AND startDate = ? AND endDate = ? ORDER BY requestTime DESC LIMIT 1");
        if (!$retrieveTripIdStmt) {
            throw new Exception("Prepare statement for retrieving tripID failed: " . $dbConn->error);
        }
        $retrieveTripIdStmt->bind_param("ssss", $userID, $city, $start_date, $end_date);
        $retrieveTripIdStmt->execute();
        $result = $retrieveTripIdStmt->get_result();
        $row = $result->fetch_assoc();
        $retrieveTripIdStmt->close();

        if ($row && isset($row['tripID'])) {
            $tripId = $row['tripID']; 
        } else {
            throw new Exception("Failed to retrieve the newly generated tripID.");
        }

        // Check if tripId is still null (or invalid) after retrieval attempt
        if ($tripId === null || $tripId === 0 || $tripId === '') { 
            throw new Exception("Retrieved tripID is invalid or empty: " . $tripId);
        }


        // Step 3: Insert itinerary items
        $itemStmt = $dbConn->prepare("
            INSERT INTO itineraryitems (tripID, dayLabel, activityText, position, time, location, description, latitude, longitude)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        if ($itemStmt === false) {
            throw new Exception('Prepare statement for itineraryitems failed: ' . $dbConn->error);
        }

        foreach ($itinerary as $dayLabel => $activities) {
            $position = 1;
            // Ensure $activities is an array before iterating
            if (!is_array($activities)) {
                error_log("AI response: activities for day {$dayLabel} is not an array. Skipping.");
                continue;
            }
            foreach ($activities as $item) {
                $time = $item['time'] ?? '';
                $location = $item['location'] ?? '';
                $latitude = $item['latitude'] ?? null;
                $longitude = $item['longitude'] ?? null;
                $activityText = $item['activity'] ?? '';
                $description = $item['description'] ?? '';

                $itemStmt->bind_param(
                    "sssisssdd",
                    $tripId, // Use the retrieved tripId here
                    $dayLabel,
                    $activityText,
                    $position,
                    $time,
                    $location,
                    $description,
                    $latitude,
                    $longitude
                );

                if (!$itemStmt->execute()) {
                    error_log("Error inserting item for trip {$tripId}, day {$dayLabel}, activity '{$activityText}': {$itemStmt->error}");
                }
                $position++;
            }
        }
        $itemStmt->close();

        $dbConn->commit();
        $response['success'] = true;
        $response['message'] = "Itinerary generated and saved successfully!";
        $response['tripId'] = $tripId; // Send the new ID back to JavaScript

    } catch (Exception $e) {
        $dbConn->rollback();
        $response['message'] = "Database Transaction Error: " . $e->getMessage();
        error_log("Database Transaction Error in save_data.php: " . $e->getMessage());
    } finally {
        // Ensure $dbConn is closed only if it was successfully opened
        if (isset($dbConn) && $dbConn instanceof mysqli) {
            $dbConn->close();
        }
    }
} else {
    $response['message'] = "Invalid request method.";
}

// Send the JSON response back to the client
echo json_encode($response);
?>