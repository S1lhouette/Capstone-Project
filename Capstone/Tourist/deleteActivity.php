<?php
// delete_activity.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php'; 
$response = ['success' => false, 'message' => ''];

if (!isset($dbConn) || $dbConn->connect_error) {
    $response['message'] = "Database connection error.";
    echo json_encode($response);
    exit;
}

switch ($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        $itemId = $_POST['itemId'] ?? null;
        error_log("Received itemId: " . $itemId);

        if (empty($itemId)) {
            $response['message'] = "Invalid activity ID provided for deletion."; // More specific message
            echo json_encode($response);
            exit;
        }

        $dbConn->begin_transaction();

        try {
            // Fetch tripID and dayLabel
            $fetchInfoStmt = $dbConn->prepare("SELECT tripID, dayLabel FROM itineraryitems WHERE itemID = ?");
            if (!$fetchInfoStmt) {
                throw new Exception("Prepare statement failed (fetchInfo): " . $dbConn->error);
            }
            $fetchInfoStmt->bind_param("s", $itemId);
            $fetchInfoStmt->execute();
            $fetchInfoStmt->bind_result($tripId, $dayLabel);
            
            if (!$fetchInfoStmt->fetch()) {
                $response['message'] = "Activity not found in database."; // More specific message
                $fetchInfoStmt->close();
                echo json_encode($response);
                $dbConn->rollback();
                exit;
            }
            $fetchInfoStmt->close();

            // Delete the activity
            $deleteStmt = $dbConn->prepare("DELETE FROM itineraryitems WHERE itemID = ?");
            if (!$deleteStmt) {
                throw new Exception("Prepare statement failed (delete): " . $dbConn->error);
            }
            $deleteStmt->bind_param("s", $itemId);

            if ($deleteStmt->execute()) {
                $sortAndUpdateStmt = $dbConn->prepare("
                    SELECT itemID FROM itineraryitems
                    WHERE tripID = ? AND dayLabel = ?
                    ORDER BY time ASC, position ASC
                ");
                if (!$sortAndUpdateStmt) {
                    throw new Exception("Prepare statement failed (sort): " . $dbConn->error);
                }
                $sortAndUpdateStmt->bind_param("ss", $tripId, $dayLabel); 
                $sortAndUpdateStmt->execute();
                $result = $sortAndUpdateStmt->get_result();

                $sortedIds = [];
                while ($row = $result->fetch_assoc()) {
                    $sortedIds[] = $row['itemID'];
                }
                $sortAndUpdateStmt->close();

                $updatePositionStmt = $dbConn->prepare("UPDATE itineraryitems SET position = ? WHERE itemID = ?");
                if (!$updatePositionStmt) {
                    throw new Exception("Prepare statement failed (update position): " . $dbConn->error);
                }
                foreach ($sortedIds as $index => $sortedItemId) {
                    $newPos = $index + 1; // Positions start from 1
                    $updatePositionStmt->bind_param("is", $newPos, $sortedItemId);
                    $updatePositionStmt->execute();
                }
                $updatePositionStmt->close();

                $dbConn->commit();
                $response['success'] = true;
                $response['message'] = "Activity deleted successfully and positions re-ordered.";
            } else {
                $dbConn->rollback();
                $response['message'] = "Failed to delete activity: {$deleteStmt->error}";
            }
            $deleteStmt->close();
        } catch (Exception $e) {
            $dbConn->rollback();
            $response['message'] = "Database error: {$e->getMessage()}";
        }
        break;

    default:
        $response['message'] = "Invalid request method.";
}

echo json_encode($response);
if (isset($dbConn)) {
    $dbConn->close();
}

?>