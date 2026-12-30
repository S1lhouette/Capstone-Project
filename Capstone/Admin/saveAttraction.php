<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Check if the user is logged in and has the role of 'Admin'
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'Admin') {
    header("Location: /Capstone/Main/login.php");
    exit();
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $city = $_POST['city'];
    $description = $_POST['description'];
    $userID = $_SESSION['userID'];

    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/Capstone/uploads/attraction_images/';
    $web_dir = '/Capstone/uploads/attraction_images/';
    $uploaded_path = '';

    // Create directory if it doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Handle file upload
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
        $originalName = basename($_FILES['picture']['name']);
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $uniqueName = 'attraction_' . uniqid() . '.' . $extension;
        $targetPath = $upload_dir . $uniqueName;

        if (move_uploaded_file($_FILES['picture']['tmp_name'], $targetPath)) {
            $uploaded_path = $web_dir . $uniqueName;
        }
    }

    // Prepare image path as JSON (single image stored in array format)
    $picture = json_encode([$uploaded_path]);

    // Insert into database
    $stmt = $dbConn->prepare("INSERT INTO attractionSpot (city, description, picture, userIDadmin) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $city, $description, $picture, $userID);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>
            alert('Attraction spots added successfully!');
            window.location.href = 'manageAttractionSpot.php';
        </script>";
        exit();
    } else {
        echo "Error saving destination.";
    }

    $stmt->close();
}
?>
