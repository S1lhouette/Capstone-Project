<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Check if user is admin 
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Admin') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tripRatingID'], $_POST['tripID'])) {
    $tripRatingID = isset($_POST['tripRatingID']) ? trim($_POST['tripRatingID']) : '';
    $tripID = isset($_POST['tripID']) ? trim($_POST['tripID']) : '';

    $stmt = $dbConn->prepare("DELETE FROM ratingandreview WHERE tripRatingID = ?");
    $stmt->bind_param("s", $tripRatingID);

    if ($stmt->execute()) {
        echo "<script>
            alert('Review deleted successfully.');
            window.location.href = '/Capstone/Admin/viewTrip.php?tripID={$tripID}';
        </script>";
    } else {
        echo "<script>
            alert('Failed to delete review.');
            window.location.href = '/Capstone/Admin/viewTrip.php?tripID={$tripID}';
        </script>";
    }
    $stmt->close();
}
?>