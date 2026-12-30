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

// Sanitize and retrieve form data
$username = trim($_POST['username']);
$countryCode = trim($_POST['country-code']);   
$contactNumber = trim($_POST['contact-number']); 
$bio = trim($_POST['bio']);
$languages = isset($_POST['languages']) ? implode(",", $_POST['languages']) : '';
$deliverTourAt = isset($_POST['deliversTourAt']) ? implode(",", $_POST['deliversTourAt']) : '';

// Profile picture handling
$upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/Capstone/uploads/profile_pictures/';
$web_dir = '/Capstone/uploads/profile_pictures/';
$profilePicturePath = null; // Will store the new path or null if no change/removed

// Important: Get the value from the hidden input, which will be "1" for remove, "0" otherwise
$removeImage = isset($_POST['remove-pic']) && $_POST['remove-pic'] === '1';

// Ensure upload directory exists
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Fetch current image path from the database to handle deletion correctly
$stmt = $dbConn->prepare("SELECT profilePicture, countryCode FROM users WHERE userID = ?");
$stmt->bind_param("s", $userID);
$stmt->execute();
$stmt->bind_result($currentDbImagePath, $currentDbCountryCode); // Added currentDbCountryCode
$stmt->fetch();
$stmt->close();

// Default profile picture path (must match the one in guideEditProfile.php)
$defaultProfilePicPath = '/Capstone/Image/tourGuide.png';

// --- Logic for handling profile picture updates ---

// Scenario 1: User explicitly clicked "Remove Photo"
if ($removeImage) {
    // Delete the old physical file if it exists and is not the default one
    // Only delete if the current path isn't empty AND isn't the default image AND the file actually exists
    if (!empty($currentDbImagePath) && $currentDbImagePath !== $defaultProfilePicPath && file_exists($_SERVER['DOCUMENT_ROOT'] . $currentDbImagePath)) {
        unlink($_SERVER['DOCUMENT_ROOT'] . $currentDbImagePath);
    }
    $profilePicturePath = ''; // Set to empty string for database to signify no custom profile pic
    // If you want to store the default image path in DB: $profilePicturePath = $defaultProfilePicPath;
}
// Scenario 2: User uploaded a new photo (and did NOT click remove, as remove takes precedence)
else if (isset($_FILES['profile-pic']) && $_FILES['profile-pic']['error'] === UPLOAD_ERR_OK) {

    // Validate image type
    $imageInfo = getimagesize($_FILES['profile-pic']['tmp_name']);
    if ($imageInfo === false || !in_array($imageInfo['mime'], ['image/jpeg', 'image/png', 'image/gif'])) {
        $_SESSION['errorMessage'] = "Invalid image file type. Only JPEG, PNG, GIF allowed.";
        header("Location: guideEditProfile.php");
        exit;
    }

    // Delete the old physical file before saving the new one
    // Only delete if the current path isn't empty AND isn't the default image AND the file actually exists
    if (!empty($currentDbImagePath) && $currentDbImagePath !== $defaultProfilePicPath && file_exists($_SERVER['DOCUMENT_ROOT'] . $currentDbImagePath)) {
        unlink($_SERVER['DOCUMENT_ROOT'] . $currentDbImagePath);
    }

    // Generate unique file name
    $extension = pathinfo($_FILES['profile-pic']['name'], PATHINFO_EXTENSION);
    $uniqueName = 'profile_' . uniqid() . '.' . $extension;
    $targetPath = $upload_dir . $uniqueName;

    // Move uploaded file
    if (move_uploaded_file($_FILES['profile-pic']['tmp_name'], $targetPath)) {
        $profilePicturePath = $web_dir . $uniqueName;
    } else {
        $_SESSION['errorMessage'] = "Failed to upload new profile picture.";
        header("Location: guideEditProfile.php");
        exit;
    }
}
// Scenario 3: No "Remove Photo" and no new "Upload Photo" - keep existing path
// In this case, $profilePicturePath remains null, and we won't include profilePicture in the UPDATE query
// unless the $currentDbImagePath was already empty or default, then we ensure it's still default.


// --- Build SQL update query ---
$sql = "UPDATE users SET username = ?, countryCode = ?, phoneNum = ?, languagesSpoken = ?, deliverTourAt = ?, bio = ?";
$params = [$username, $countryCode, $contactNumber, $languages, $deliverTourAt, $bio]; 
$types = "ssssss"; 

// Conditionally add profilePicture to the update statement
if ($removeImage || (isset($_FILES['profile-pic']) && $_FILES['profile-pic']['error'] === UPLOAD_ERR_OK)) {
    // If removeImage is true, $profilePicturePath will be '', otherwise it's the new uploaded path
    $sql .= ", profilePicture = ?";
    $params[] = $profilePicturePath; // This will be '' for remove, or the new path for upload
    $types .= "s";
}
// Edge case: if profilePicturePath was 'null' because no new upload and not removed,
// but the currentDbImagePath was the default, we should make sure it stays default.
// This is handled by the initial $profilePic logic in guideEditProfile.php which reads from DB.
// If profilePicture is NULL in DB, it will fetch default. If it's an empty string, it will also fetch default.
// So, it's fine to set to '' (empty string) for removal.

$sql .= " WHERE userID = ?";
$params[] = $userID;
$types .= "s";

// Execute SQL update
try {
    $stmt = $dbConn->prepare($sql);
    if (!$stmt) {
        throw new Exception("SQL Error: " . $dbConn->error);
    }

    $stmt->bind_param($types, ...$params);

    if (!$stmt->execute()) {
        throw new Exception($stmt->error);
    } elseif ($stmt->affected_rows > 0) {
        $_SESSION['successMessage'] = "Profile updated successfully.";
    } else {
        $_SESSION['errorMessage'] = "No changes made or update failed.";
    }

    $stmt->close();
} catch (Exception $e) {
    $_SESSION['errorMessage'] = "Failed to update profile. Please try again. Error: " . $e->getMessage(); // Added error message for debugging
}

$dbConn->close();
header("Location: guideEditProfile.php");
exit;
?>