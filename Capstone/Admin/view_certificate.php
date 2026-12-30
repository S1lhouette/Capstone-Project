<?php
session_start();

// Only allow admins
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
//     http_response_code(403);
//     echo "Access denied.";
//     exit();
// }

// Check for the file passed as query
if (!isset($_GET['file'])) {
    http_response_code(400);
    echo "No file specified.";
    exit();
}

$filename = basename($_GET['file']);
$filepath = $_SERVER['DOCUMENT_ROOT'] . "/Capstone/uploads/certificates/" . $filename;

// Make sure the file exists and is a PDF
if (!file_exists($filepath) || pathinfo($filepath, PATHINFO_EXTENSION) !== 'pdf') {
    http_response_code(404);
    echo "File not found.";
    exit();
}

// Serve the file securely
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filepath));
readfile($filepath);
exit();
?>
