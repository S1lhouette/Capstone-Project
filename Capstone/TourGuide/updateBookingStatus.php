<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Check if the user is logged in and has the role of 'Tour Guide'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Tour Guide') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

// Check if bookingID and status are provided
if (isset($_POST['bookingID']) && isset($_POST['status'])) {
    $bookingID = $_POST['bookingID'];
    $newStatus = $_POST['status'];

    // validate status    
    if ($newStatus !== 'Confirmed' && $newStatus !== 'Cancelled' && $newStatus !== 'Completed') {
        echo json_encode(["status" => "error", "message" => "Invalid status"]);
        exit();
    }

    // Get booking's current startDate and current status
    $stmt = $dbConn->prepare("SELECT startDate, status FROM booking WHERE bookingID = ?");
    $stmt->bind_param("s", $bookingID);
    $stmt->execute();
    $stmt->bind_result($startDate, $currentStatus);
    $stmt->fetch();
    $stmt->close();

    $today = date('Y-m-d');

    // If expired and still pending → cancel and inform the user
    if ($currentStatus === 'Pending' && $startDate < $today) {
        $updateStmt = $dbConn->prepare("UPDATE booking SET status = 'Cancelled' WHERE bookingID = ?");
        $updateStmt->bind_param("s", $bookingID);
        $updateStmt->execute();
        $updateStmt->close();

        echo json_encode(["status" => "error", "message" => "This booking is no longer available and is now cancelled automatically."]);
        exit();
    }

    // Otherwise, update to the requested status
    $updateStmt = $dbConn->prepare("UPDATE booking SET status = ? WHERE bookingID = ?");
    $updateStmt->bind_param("ss", $newStatus, $bookingID);

    if ($updateStmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Booking status updated successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update booking status."]);
    }

    $updateStmt->close();

} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>

