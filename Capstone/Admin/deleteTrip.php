<?php
header('Content-Type: application/json');

include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

function sendEmail($email, $username, $subject, $body) {
    $postData = http_build_query([
        'email' => $email,
        'username' => $username,
        'subject' => $subject,
        'body' => $body
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost/Capstone/Admin/adminSendEmail.php'); 
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

$tripID = $_POST['tripID'] ?? null;


if (!$tripID) {
    echo json_encode(['success' => false, 'message' => 'Trip ID is required.']);
    exit;
}

try {
    // Check for confirmed bookings
    $stmt = $dbConn->prepare("SELECT COUNT(*) FROM booking WHERE tripID = ? AND status = 'Confirmed'");
    $stmt->bind_param("s", $tripID);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        echo json_encode(['success' => false, 'message' => 'This trip cannot be deleted as it has confirmed bookings.']);
        exit;
    }
    
    $dbConn->begin_transaction();

    // Step 1: Get all bookingIDs for this trip
    $bookingIDs = [];
    $stmt = $dbConn->prepare("SELECT bookingID FROM booking WHERE tripID = ?");
    $stmt->bind_param("s", $tripID);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $bookingIDs[] = $row['bookingID'];
    }
    $stmt->close();

    // Step 2: Delete from ratingandreview where bookingID in (…)
    if (!empty($bookingIDs)) {
        $placeholders = implode(',', array_fill(0, count($bookingIDs), '?'));
        $types = str_repeat('s', count($bookingIDs));
        $stmt = $dbConn->prepare("DELETE FROM ratingandreview WHERE bookingID IN ($placeholders)");
        $stmt->bind_param($types, ...$bookingIDs);
        $stmt->execute();
        $stmt->close();
    }

    // Notify users with pending bookings
    $pendingStmt = $dbConn->prepare("
        SELECT u.email, u.username, ir.title 
        FROM booking b
        JOIN users u ON b.userIDtourist = u.userID
        JOIN ItineraryRequests ir ON b.tripID = ir.tripID
        WHERE b.tripID = ? AND b.status = 'Pending'
    ");
    $pendingStmt->bind_param("s", $tripID);
    $pendingStmt->execute();
    $pendingResult = $pendingStmt->get_result();

    while ($booking = $pendingResult->fetch_assoc()) {
        $subject = "Trip Plan Deletion Notification";
        $body = "Dear {$booking['username']},\n\nYour booked trip plan, \"{$booking['title']}\", which is still pending approved by the tour guide, has been deleted and is no longer available for booking.\n\nThank you for your understanding.\n\nBest regards,\nGo Lah! Team";

        $result = sendEmail($booking['email'], $booking['username'], $subject, $body);
        if ($result['status'] !== 'success') {
            error_log("Failed to send email to {$booking['email']}: {$result['message']}");
        }
    }

    $pendingStmt->close();

    // Delete from other related tables
    $tablesToDelete = ['booking', 'favourite', 'itineraryitems'];
    foreach ($tablesToDelete as $table) {
        $stmt = $dbConn->prepare("DELETE FROM $table WHERE tripID = ?");
        $stmt->bind_param("s", $tripID);
        $stmt->execute();
        $stmt->close();
    }

    // Delete trip pictures
        $getIRPicQuery = "SELECT picture FROM itineraryrequests WHERE tripID = ?";
        $stmt = $dbConn->prepare($getIRPicQuery);
        $stmt->bind_param("s", $tripID);
        $stmt->execute();
        $result = $stmt->get_result();
        $row3 = $result->fetch_assoc();
        $stmt->close();

        if ($row3 && !empty($row3['picture'])) {
            $pictures = json_decode($row3['picture'], true);

            if (is_array($pictures)) {
                foreach ($pictures as $path) {
                    $fullPath = $_SERVER['DOCUMENT_ROOT'] . $path;

                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }
                }
            }
        }

    // Delete from main table
    $stmt = $dbConn->prepare("DELETE FROM ItineraryRequests WHERE tripID = ?");
    $stmt->bind_param("s", $tripID);
    $stmt->execute();
    $stmt->close();
    $dbConn->commit();

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $dbConn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>

