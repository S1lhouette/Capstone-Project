<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Check if user is logged in
if (!isset($_SESSION['userID'])) {
    $_SESSION['feedback_error'] = "You must be logged in to submit feedback.";
    header("Location: /Capstone/Main/login.php");
    exit();
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    $_SESSION['feedback_error'] = "Invalid request method.";
    header("Location: /Capstone/Tourist/bookingHistory.php");
    exit();
}

// Get form data
$bookingID = isset($_POST['bookingID']) ? trim($_POST['bookingID']) : '';
$tripRating = isset($_POST['triprating']) ? intval($_POST['triprating']) : 0;
$guideRating = isset($_POST['guiderating']) ? intval($_POST['guiderating']) : 0;
$tripFeedback = isset($_POST['tripFeedback']) ? $_POST['tripFeedback'] : '';
$guideFeedback = isset($_POST['guideFeedback']) ? $_POST['guideFeedback'] : '';
$guideName = isset($_POST['guideName']) ? $_POST['guideName'] : '';

// Validate data
if (empty($bookingID) || $tripRating <= 0 || $guideRating <= 0 || empty($tripFeedback)) {
    $_SESSION['feedback_error'] = "Please provide all required information.";
    header("Location: /Capstone/Tourist/feedback.php?bookingID=" . $bookingID);
    exit();
}

// Insert feedback into database
$stmt = $dbConn->prepare("
    INSERT INTO ratingandreview 
    (bookingID, tripreview, triprating, tourguiderating, tourguidereview) 
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param("ssiss", $bookingID, $tripFeedback, $tripRating, $guideRating, $guideFeedback);

if ($stmt->execute()) {
    $_SESSION['feedback_success'] = "Thank you! Your feedback has been submitted successfully.";
    header("Location: /Capstone/Tourist/feedback.php?bookingID=" . $bookingID);
    exit();
} else {
    $_SESSION['feedback_error'] = "Error saving your feedback. Please try again. Error: " . $stmt->error;
    header("Location: /Capstone/Tourist/feedback.php?bookingID=" . $bookingID);
    exit();
}

$stmt->close();
$dbConn->close();
?>