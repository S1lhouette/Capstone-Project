<?php
// delete_itinerary.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php'; // Adjust path if necessary

$response = ['success' => false, 'message' => ''];

if (!isset($dbConn) || $dbConn->connect_error) {
    $response['message'] = "Database connection error.";
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tripId = $_POST['tripId'] ?? null;

    if (empty($tripId)) {
        $response['message'] = "Invalid trip ID provided.";
        echo json_encode($response);
        exit;
    }

    $dbConn->begin_transaction();

    try {
        // 1. Delete all itinerary items associated with this tripID
        $deleteItemsStmt = $dbConn->prepare("DELETE FROM itineraryitems WHERE tripID = ?");
        if (!$deleteItemsStmt) {
            throw new Exception("Failed to prepare delete items statement: {$dbConn->error}");
        }
        $deleteItemsStmt->bind_param("s", $tripId);
        if (!$deleteItemsStmt->execute()) {
            throw new Exception("Failed to delete itinerary items: {$deleteItemsStmt->error}");
        }
        $deleteItemsStmt->close();

        // 2. Delete the itinerary request itself
        $deleteRequestStmt = $dbConn->prepare("DELETE FROM itineraryrequests WHERE tripID = ?");
        if (!$deleteRequestStmt) {
            throw new Exception("Failed to prepare delete request statement: {$dbConn->error}");
        }
        $deleteRequestStmt->bind_param("s", $tripId);
        if (!$deleteRequestStmt->execute()) {
            throw new Exception("Failed to delete itinerary request: {$deleteRequestStmt->error}");
        }
        $deleteRequestStmt->close();

        $dbConn->commit();
        $response['success'] = true;
        $response['message'] = "Entire itinerary deleted successfully.";

    } catch (Exception $e) {
        $dbConn->rollback();
        $response['message'] = "Database error: {$e->getMessage()}";
    } finally {
        if (isset($dbConn)) {
            $dbConn->close();
        }
    }
} else {
    $response['message'] = "Invalid request method.";
}

echo json_encode($response);
?>