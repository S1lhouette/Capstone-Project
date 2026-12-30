<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  //absolute path (you must enter specific path)

// Check if the user is logged in and has the role of 'Tourist'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Tourist') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

// Check if bookingID and status are provided
if (isset($_POST['bookingID'])) {
    $bookingID = $_POST['bookingID'];
    

    // Prepare and execute the SQL update
    $stmt = $dbConn->prepare("UPDATE booking SET status = 'Cancelled' WHERE bookingID = ?");
    $stmt->bind_param("s", $bookingID);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Trip approval status updated"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update status"]);
    }

    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>