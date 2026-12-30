<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php';

switch ($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        $tripID = $_POST['tripID'] ?? '';
        $dayLabel = $_POST['dayLabel'] ?? '';
        $time = $_POST['time'] ?? '';
        $location = $_POST['location'] ?? '';
        $latitude = $_POST['latitude'] ?? null;
        $longitude = $_POST['longitude'] ?? null;
        $activityText = $_POST['activityText'] ?? '';
        $description = $_POST['description'] ?? '';

        // Basic validation
        if (empty($tripID) || empty($dayLabel) || empty($time) || empty($location) || empty($activityText)) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields or invalid time format.']);
            exit;
        }

        // Get the maximum position for the current day to add the new item at the end
        $maxPosStmt = $dbConn->prepare("SELECT MAX(position) FROM itineraryitems WHERE tripID = ? AND dayLabel = ?");
        $maxPosStmt->bind_param("ss", $tripID, $dayLabel);
        $maxPosStmt->execute();
        $maxPosStmt->bind_result($maxPosition);
        $maxPosStmt->fetch();
        $maxPosStmt->close();
        $newPosition = ($maxPosition !== null) ? $maxPosition + 1 : 0; // Start at 0 or max+1

        // Prepare and execute the INSERT statement
        $stmt = $dbConn->prepare("INSERT INTO itineraryitems (tripID, dayLabel, time, location, latitude, longitude, activityText, description, position) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt === false) {
            $errorMsg = (is_object($dbConn) && property_exists($dbConn, 'error')) ? $dbConn->error : 'Unknown error';
            echo json_encode(['success' => false, 'message' => "Prepare failed: {$errorMsg}"]);
            exit;
        }

        $stmt->bind_param("ssssddssi", $tripID, $dayLabel, $time, $location, $latitude, $longitude, $activityText, $description, $newPosition);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Activity added successfully.', 'id' => $stmt->insert_id]);
        } else {
            echo json_encode(['success' => false, 'message' => "Failed to add activity: {$stmt->error}"]);
        }

        $stmt->close();
        $dbConn->close();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
        break;
}