<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  //absolute path (you must enter specific path)

// Check if the user is logged in and has the role of 'Admin'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Admin') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

// Check if tripID and status are provided
if (isset($_POST['tripID']) && isset($_POST['status'])) {
    $tripID = $_POST['tripID'];
    $status = $_POST['status'];

    // Ensure status is either 'Approved' or 'Denied'
    if ($status !== 'Approved' && $status !== 'Denied') {
        echo json_encode(["status" => "error", "message" => "Invalid status"]);
        exit();
    }

    // Prepare and execute the SQL update
    $stmt = $dbConn->prepare("UPDATE itineraryrequests SET approvalStatus = ? WHERE tripID = ?");
    $stmt->bind_param("ss", $status, $tripID);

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