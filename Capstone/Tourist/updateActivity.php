<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php';


switch ($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        $itemID = $_POST['itemID'] ?? '';
        $tripID = $_POST['tripID'] ?? '';
        $time = $_POST['time'] ?? ''; 
        $location = $_POST['location'] ?? '';
        $latitude = $_POST['latitude'] ?? null;
        $longitude = $_POST['longitude'] ?? null;
        $activityText = $_POST['activityText'] ?? '';
        $description = $_POST['description'] ?? '';

        // Basic validation
        if (empty($itemID) || empty($tripID) || empty($time) || empty($location) || empty($activityText)) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields or invalid time format.']);
            exit;
        }

        // Prepare and execute the UPDATE statement
        $stmt = $dbConn ? $dbConn->prepare("UPDATE itineraryitems SET time = ?, location = ?, latitude = ?, longitude = ?, activityText = ?, description = ? WHERE itemID = ? AND tripID = ?") : false;
        if ($stmt === false) {
            $errorMsg = (is_object($dbConn) && property_exists($dbConn, 'error')) ? $dbConn->error : 'Database connection failed.';
            echo json_encode(['success' => false, 'message' => "Prepare failed: {$errorMsg}"]);
            exit;
        }

        $stmt->bind_param("ssddssss", $time, $location, $latitude, $longitude, $activityText, $description, $itemID, $tripID);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true, 'message' => 'Activity updated successfully.']);
            } else {
                echo json_encode(['success' => true, 'message' => 'No changes made or activity not found.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => "Failed to update activity: {$stmt->error}"]);
        }

        $stmt->close();
        $dbConn->close();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
      break;
}
