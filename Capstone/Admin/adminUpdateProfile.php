<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

// Get user ID from session
$userID = isset($_SESSION['userID']) ? urldecode($_SESSION['userID']) : '';
error_log("Received userID: '" . $userID . "'");

// Validate userID format
if (empty($userID)) {
    echo "User ID cannot be empty.";
    exit;
}

// New User ID
$userID = preg_replace('/[^A-Za-z0-9]/', '', $userID);

if (!preg_match('/^U\d+$/', $userID)) {
    echo "Invalid user ID format. ID must start with 'U' followed by numbers.";
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';

// Profile picture handling setup
$upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/Capstone/uploads/profile_pictures/';
$web_dir = '/Capstone/uploads/profile_pictures/';
$defaultProfilePicPath = '/Capstone/Image/admin.png'; // Make sure this path is correct for admins

$profilePicturePathToSave = null; // This will store the path to be saved in the database (or empty string)

// Check if the "remove photo" button was clicked (from the hidden input)
$removeImage = isset($_POST['remove-pic']) && $_POST['remove-pic'] === '1';

// Ensure the upload directory exists
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Fetch the user's current profile picture path from the database
$stmt = $dbConn->prepare("SELECT profilePicture FROM users WHERE userID = ?");
$stmt->bind_param("s", $userID);
$stmt->execute();
$stmt->bind_result($currentDbImagePath);
$stmt->fetch();
$stmt->close();

// --- Logic for handling profile picture updates ---

// Scenario 1: User explicitly clicked "Remove Photo"
if ($removeImage) {
    // Delete the old physical file if it exists and is not the default one
    if (!empty($currentDbImagePath) && $currentDbImagePath !== $defaultProfilePicPath && file_exists($_SERVER['DOCUMENT_ROOT'] . $currentDbImagePath)) {
        unlink($_SERVER['DOCUMENT_ROOT'] . $currentDbImagePath);
    }
    // Set the path to an empty string in the database to remove the custom picture
    $profilePicturePathToSave = '';
}
// Scenario 2: User uploaded a new photo (and did NOT click remove)
else if (isset($_FILES['profile-pic']) && $_FILES['profile-pic']['error'] === UPLOAD_ERR_OK) {

    // Validate image file type
    $imageInfo = getimagesize($_FILES['profile-pic']['tmp_name']);
    if ($imageInfo === false || !in_array($imageInfo['mime'], ['image/jpeg', 'image/png', 'image/gif'])) {
        $_SESSION['errorMessage'] = "Invalid image file type. Only JPEG, PNG, GIF allowed.";
        header("Location: adminEditProfile.php");
        exit;
    }

    // Before saving the new image, delete the old one if it's not the default
    if (!empty($currentDbImagePath) && $currentDbImagePath !== $defaultProfilePicPath && file_exists($_SERVER['DOCUMENT_ROOT'] . $currentDbImagePath)) {
        unlink($_SERVER['DOCUMENT_ROOT'] . $currentDbImagePath);
    }

    // Generate a unique file name for the new image
    $extension = pathinfo($_FILES['profile-pic']['name'], PATHINFO_EXTENSION);
    $uniqueName = 'profile_admin_' . uniqid() . '.' . $extension; // Added 'admin' for clarity/uniqueness
    $targetPath = $upload_dir . $uniqueName;

    // Move the uploaded file to the target directory
    if (move_uploaded_file($_FILES['profile-pic']['tmp_name'], $targetPath)) {
        $profilePicturePathToSave = $web_dir . $uniqueName; // Store the web-accessible path
    } else {
        $_SESSION['errorMessage'] = "Failed to upload new profile picture.";
        header("Location: adminEditProfile.php");
        exit;
    }
}
// Scenario 3: No "Remove Photo" and no new "Upload Photo" - keep the existing path in the DB
// In this case, $profilePicturePathToSave remains null, and the profilePicture column will not be included
// in the UPDATE query, thus preserving its current value.

// --- Build the SQL update query ---
$sql = "UPDATE users SET username = ?";
$params = [$username];
$types = "s";

// Conditionally add profilePicture to the update statement if it needs to change
// (either removed, or a new one uploaded)
if ($removeImage || (isset($_FILES['profile-pic']) && $_FILES['profile-pic']['error'] === UPLOAD_ERR_OK)) {
    $sql .= ", profilePicture = ?";
    $params[] = $profilePicturePathToSave; // This will be '' for remove, or the new path for upload
    $types .= "s"; // 's' for string (filepath)
}

$sql .= " WHERE userID = ? AND role = 'Admin'";
$params[] = $userID;
$types .= "s";

// Execute the SQL update
try {
    $stmt = $dbConn->prepare($sql);
    if (!$stmt) {
        throw new Exception("SQL Error: " . $dbConn->error);
    }

    $stmt->bind_param($types, ...$params);

    if (!$stmt->execute()) { // Check execute return value directly
        throw new Exception("Failed to update profile. Error: " . $stmt->error);
    } elseif ($stmt->affected_rows > 0) {
        $_SESSION['successMessage'] = "Profile updated successfully.";
    } else {
        $_SESSION['errorMessage'] = "No changes made to profile details.";
    }

    $stmt->close();
} catch (Exception $e) {
    $_SESSION['errorMessage'] = "Failed to update profile. Please try again. Error: " . $e->getMessage();
}

$dbConn->close();
header("Location: adminEditProfile.php");
exit();
?>