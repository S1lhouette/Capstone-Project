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

// Check if userID and status are provided
if (isset($_POST['userID']) && isset($_POST['status'])) {
    $userID = $_POST['userID'];
    $status = $_POST['status'];

    // Ensure status is either 'Approved' or 'Rejected'
    if ($status !== 'Approved' && $status !== 'Denied') {
        echo json_encode(["status" => "error", "message" => "Invalid status"]);
        exit();
    }

    // Prepare and execute the SQL update
    $stmt = $dbConn->prepare("UPDATE users SET approvalStatus = ? WHERE userID = ?");
    $stmt->bind_param("ss", $status, $userID);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "User approval status updated"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to update status"]);
    }

    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
