<?php
// update_positions.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    error_log("Received POST request for update_positions.php"); 
    
    $tripId = $_POST['tripId'] ;
    $movedItemId = $_POST['moved_item_id'] ?? '';
    $newDay = $_POST['new_day'] ?? 0;
    $originalDay = $_POST['original_day'] ?? $newDay;
    $newOrder = $_POST['new_order'];

    error_log("Request Params: TripID=$tripId, MovedItemID=$movedItemId, NewDay=$newDay, OriginalDay=$originalDay, NewOrder=" . json_encode($newOrder)); 

    if (empty($tripId) || empty($movedItemId) || $newDay <= 0 || !is_array($newOrder)) {
        error_log("Invalid input parameters detected.");
        echo json_encode(['status' => 'error', 'message' => 'Invalid input parameters.']);
        exit;
    }

    $dbConn->begin_transaction();

    try {
        // --- Step 1: Get original data for the moved item ---
        $movedItemOriginalTime = null;
        $stmt = $dbConn->prepare("SELECT dayLabel, time FROM itineraryitems WHERE itemID = ? AND tripID = ?");
        if (!$stmt) {
            throw new Exception("Failed to prepare statement for moved item: {$dbConn->error}");
        }
        $stmt->bind_param("ss", $movedItemId, $tripId);
        $stmt->execute();
        $stmt->bind_result($movedItemCurrentDayLabel, $movedItemOriginalTime);
        $stmt->fetch();
        $stmt->close();

        error_log("Moved item original data: DayLabel=$movedItemCurrentDayLabel, Time=$movedItemOriginalTime");

        if ($movedItemOriginalTime === null) {
            throw new Exception("Moved item (ID: $movedItemId) not found or has no time.");
        }

        // --- Step 2: Determine the displaced item and its original time in the new day ---
        $displacedItemId = null;
        $displacedItemOriginalTime = null;

        $currentNewDayItems = [];
        $stmt = $dbConn->prepare("SELECT itemID, time FROM itineraryitems WHERE tripID = ? AND dayLabel = ? ORDER BY position ASC, time ASC");
        if (!$stmt) {
            throw new Exception("Failed to prepare statement for current new day items: {$dbConn->error}");
        }
        $stmt->bind_param("ss", $tripId, $newDay);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $currentNewDayItems[] = ['id' => $row['itemID'], 'time' => $row['time']];
        }
        $stmt->close();
        error_log("Current items in new day ($newDay): " . json_encode($currentNewDayItems));

        $newPositionIndex = array_search($movedItemId, $newOrder);
        error_log("New position index of moved item ($movedItemId) in newOrder: " . ($newPositionIndex !== false ? $newPositionIndex : 'not found'));


        // Find the displaced item: the item that was at the new position before the move (excluding the moved item itself)
        $displacedItemId = null;
        $displacedItemOriginalTime = null;

        if ($newPositionIndex !== false) {
            // Build a list of item IDs in the new day before the move
            $currentNewDayItemIds = array_column($currentNewDayItems, 'id');
            // Remove the moved item from the current list (since it's being moved)
            $filteredCurrentNewDayItemIds = array_values(array_diff($currentNewDayItemIds, [$movedItemId]));
            // The displaced item is the one that was at the new position index before the move
            if (isset($filteredCurrentNewDayItemIds[$newPositionIndex])) {
                $displacedItemId = $filteredCurrentNewDayItemIds[$newPositionIndex];
                // Fetch the displaced item's time from the database
                $stmt = $dbConn->prepare("SELECT time FROM itineraryitems WHERE itemID = ? AND tripID = ?");
                if (!$stmt) {
                    throw new Exception("Failed to prepare statement for displaced item: {$dbConn->error}");
                }
                $stmt->bind_param("ss", $displacedItemId, $tripId);
                $stmt->execute();
                $stmt->bind_result($displacedItemOriginalTime);
                if ($stmt->fetch()) {
                    error_log("Displaced item found: ID=$displacedItemId, Time=$displacedItemOriginalTime");
                } else {
                    $displacedItemId = null;
                    $displacedItemOriginalTime = null;
                    error_log("Displaced item not found in database.");
                }
                $stmt->close();
            } else {
                error_log("No displaced item found at new position index ($newPositionIndex) after filtering moved item.");
            }
        } else {
            error_log("No valid new position index for moved item ($movedItemId) in newOrder.");
        }


        // --- Step 3: Perform the time swap if a displaced item was found ---
        if ($displacedItemId && $displacedItemOriginalTime !== null && $displacedItemId != $movedItemId) {
            error_log("Attempting time swap between $movedItemId (old time: $movedItemOriginalTime) and $displacedItemId (old time: $displacedItemOriginalTime)");
            // Swap times
            $updateTimeStmt1 = $dbConn->prepare("UPDATE itineraryitems SET time = ? WHERE itemID = ? AND tripID = ?");
            if (!$updateTimeStmt1) {
                throw new Exception("Failed to prepare update time statement 1: {$dbConn->error}");
            }
            $updateTimeStmt1->bind_param("sss", $displacedItemOriginalTime, $movedItemId, $tripId);
            if (!$updateTimeStmt1->execute()) {
                throw new Exception("Failed to update time for moved item {$movedItemId}: {$updateTimeStmt1->error}");
            }
            $updateTimeStmt1->close();
            error_log("Time updated for moved item ($movedItemId) to $displacedItemOriginalTime.");

            $updateTimeStmt2 = $dbConn->prepare("UPDATE itineraryitems SET time = ? WHERE itemID = ? AND tripID = ?");
            if (!$updateTimeStmt2) {
                throw new Exception("Failed to prepare update time statement 2: {$dbConn->error}");
            }
            $updateTimeStmt2->bind_param("sss", $movedItemOriginalTime, $displacedItemId, $tripId);
            if (!$updateTimeStmt2->execute()) {
                throw new Exception("Failed to update time for displaced item {$displacedItemId}: {$updateTimeStmt2->error}");
            }
            $updateTimeStmt2->close();
            error_log("Time updated for displaced item ($displacedItemId) to $movedItemOriginalTime.");
        } else {
            error_log("No time swap performed as no valid displaced item was identified or IDs are the same.");
        }

        // --- Step 4: Update day and re-index positions for the new day ---
        if ($movedItemCurrentDayLabel != $newDay) {
            error_log("Updating dayLabel for item $movedItemId from $movedItemCurrentDayLabel to $newDay.");
            $updateDayStmt = $dbConn->prepare("UPDATE itineraryitems SET dayLabel = ? WHERE itemID = ? AND tripID = ?");
            if (!$updateDayStmt) {
                throw new Exception("Failed to prepare update day statement: {$dbConn->error}");
            }
            $updateDayStmt->bind_param("sss", $newDay, $movedItemId, $tripId);
            if (!$updateDayStmt->execute()) {
                throw new Exception("Failed to update day for item {$movedItemId}: {$updateDayStmt->error}");
            }
            $updateDayStmt->close();
        }

        error_log("Re-indexing positions for new day ($newDay). New order: " . json_encode($newOrder));
        $updatePositionStmt = $dbConn->prepare("UPDATE itineraryitems SET position = ? WHERE itemID = ? AND tripID = ? AND dayLabel = ?");
        if (!$updatePositionStmt) {
            throw new Exception("Failed to prepare update position statement: {$dbConn->error}");
        }

        foreach ($newOrder as $position => $orderedItemId) {
            error_log("Updating position $position for item $orderedItemId in day $newDay.");
            if (!$updatePositionStmt->bind_param("isss", $position, $orderedItemId, $tripId, $newDay)) {
                throw new Exception("Binding parameters failed for position update: {$updatePositionStmt->error}");
            }
            if (!$updatePositionStmt->execute()) {
                throw new Exception("Failed to update position for item {$orderedItemId}: {$updatePositionStmt->error}");
            }
        }
        $updatePositionStmt->close();

        // --- Step 5: If moved between days, re-index positions for the ORIGINAL day as well ---
        if ($originalDay != $newDay) {
            error_log("Re-indexing positions for original day ($originalDay) as item was moved out.");
            $originalDayRemainingItems = [];
            $stmt = $dbConn->prepare("SELECT itemID FROM itineraryitems WHERE tripID = ? AND dayLabel = ? ORDER BY position ASC, time ASC");
            if (!$stmt) {
                throw new Exception("Failed to prepare statement for original day remaining items: {$dbConn->error}");
            }
            $stmt->bind_param("ss", $tripId, $originalDay);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $originalDayRemainingItems[] = $row['itemID'];
            }
            $stmt->close();
            error_log("Remaining items in original day ($originalDay): " . json_encode($originalDayRemainingItems));

            $updateOriginalDayPositionStmt = $dbConn->prepare("UPDATE itineraryitems SET position = ? WHERE itemID = ? AND tripID = ? AND dayLabel = ?");
            if (!$updateOriginalDayPositionStmt) {
                throw new Exception("Failed to prepare update original day position statement: {$dbConn->error}");
            }

            foreach ($originalDayRemainingItems as $position => $orderedItemId) {
                error_log("Updating position $position for item $orderedItemId in original day $originalDay.");
                if (!$updateOriginalDayPositionStmt->bind_param("isss", $position, $orderedItemId, $tripId, $originalDay)) {
                    throw new Exception("Binding parameters failed for original day position update: {$updateOriginalDayPositionStmt->error}");
                }
                if (!$updateOriginalDayPositionStmt->execute()) {
                    throw new Exception("Failed to update position for original day item {$orderedItemId}: {$updateOriginalDayPositionStmt->error}");
                }
            }
            $updateOriginalDayPositionStmt->close();
        }

        $dbConn->commit();
        echo json_encode(['status' => 'success', 'message' => 'Positions, day, and time updated successfully.']);
        error_log("Transaction committed successfully.");

    } catch (Exception $e) {
        $dbConn->rollback();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        error_log("Transaction rolled back. Error: " . $e->getMessage());
    } finally {
        $dbConn->close();
        error_log("Database connection closed.");
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    error_log("Invalid request method: " . $_SERVER['REQUEST_METHOD']);
}
