<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Check admin access
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Admin') {
    http_response_code(403);
    echo "Unauthorized access.";
    exit();
}

$spotID = $_POST['spotID'] ?? $_GET['spotID'] ?? null;

// Step 1: Get picture paths
$getPicQuery = "SELECT picture FROM attractionspot WHERE spotID = ?";
$stmt = $dbConn->prepare($getPicQuery);
$stmt->bind_param("s", $spotID);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['spotID'])) {
    $spotID = $_POST['spotID'];

    // Count total attraction spots
    $countStmt = $dbConn->prepare("SELECT COUNT(*) FROM attractionspot");
    $countStmt->execute();
    $countStmt->bind_result($total);
    $countStmt->fetch();
    $countStmt->close();

    if ($total <= 1) {
        echo "Cannot delete the last remaining attraction spot.";
        exit();
    }

    if ($row) {
    $pictures = json_decode($row['picture'], true); 

    // Delete file from server
    foreach ($pictures as $path) {
        $fullPath = $_SERVER['DOCUMENT_ROOT'] . $path;
        if (file_exists($fullPath)) {
            unlink($fullPath); // Delete the file
        }
    }
    }

    // Prepare and execute delete
    $stmt = $dbConn->prepare("DELETE FROM attractionspot WHERE spotID = ?");
    $stmt->bind_param("s", $spotID);

    if ($stmt->execute()) {
        echo "Attraction spot deleted successfully.";
    } else {
        echo "Failed to delete attraction spot.";
    }

    $stmt->close();
    $dbConn->close();
} 
?>
