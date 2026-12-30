<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php';

$response = ['success' => false, 'message' => '', 'activities' => []];

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $tripId = trim($_GET['tripID'] ?? '');
    $dayLabel = trim($_GET['dayLabel'] ?? '');

    if (empty($tripId) || empty($dayLabel)) {
        $response['message'] = "Invalid trip ID or day label.";
        echo json_encode($response);
        exit;
    }

    try {
        $stmt = $dbConn->prepare("
            SELECT itemID, dayLabel, time, location, activityText, description, position, latitude, longitude
            FROM itineraryitems
            WHERE tripID = ? AND dayLabel = ?
            ORDER BY time ASC, position ASC
        ");
        $stmt->bind_param("ss", $tripId, $dayLabel);
        $stmt->execute();
        $result = $stmt->get_result();

        $activities = [];
        while ($row = $result->fetch_assoc()) {
            $activities[] = $row;
        }
        $stmt->close();

        $response['success'] = true;
        $response['activities'] = $activities;
        $response['message'] = "Activities fetched successfully.";

    } catch (Exception $e) {
        $response['message'] = "Database error: " . $e->getMessage();
    }
} else {
    $response['message'] = "Invalid request method.";
}

echo json_encode($response);
if (isset($dbConn) && $dbConn instanceof mysqli) {
    $dbConn->close();
}
