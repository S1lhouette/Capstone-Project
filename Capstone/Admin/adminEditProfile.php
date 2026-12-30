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

// Retrieve admin details
$query = "SELECT username, email, profilePicture FROM users WHERE userID = ? AND role = 'Admin'";
$stmt = $dbConn->prepare($query);
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Exit if no admin found
if (!$admin) {
    echo "Admin not found."; // Consider redirecting or showing a proper error page
    exit();
}

// Assign variables
$username = $admin['username'];
$email = $admin['email'];

// Define the default profile picture path for admin
$defaultProfilePicPath = '/Capstone/Image/admin.png'; // Make sure this path is correct

// Determine the profile picture path to display
// Corrected: Use $admin['profilePicture'] instead of $guide['profilePicture']
if (!empty($admin['profilePicture']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $admin['profilePicture'])) {
    $profilePic = htmlspecialchars($admin['profilePicture']);
} else {
    $profilePic = $defaultProfilePicPath;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>GoLah! - Admin Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/Capstone/TourGuide/editProfile.css" />
    <style>
    .profile-container {
        margin-top: 180px;
        margin-bottom: 50px;
        max-width: 80%;
    }

    @media (max-width: 480px) {
        .password-row {
            font-size: 8px;
            gap: 5px;
        }

        .change-password-button{
            padding: 3px 10px;
            font-size: 8.5px;
        }
    }
    </style>
</head>
<body>
    <?php include '../Main/header.php'; ?>

<main>
    <div class="profile-container">

        <?php
        // Display Success/Error Message at the top of the form for visibility
        if (isset($_SESSION['successMessage'])) {
            echo '<div class="message success">' . $_SESSION['successMessage'] . '</div>';
            unset($_SESSION['successMessage']);
        }
        if (isset($_SESSION['errorMessage'])) {
            echo '<div class="message error">' . $_SESSION['errorMessage'] . '</div>';
            unset($_SESSION['errorMessage']);
        }
        ?>

        <form action="adminUpdateProfile.php" method="POST" class="profile-form" enctype="multipart/form-data">
            <div class="profile-picture">
                <div class="picture-wrapper">
                    <img src="<?php echo $profilePic; ?>" alt="Admin Profile Pic" class="edit-profile-img" id="profile-pic">
                </div>

                <div class="button-group-profile">
                    <label for="upload-pic" class="upload-button">Upload New Photo</label>
                    <input type="file" id="upload-pic" name="profile-pic" accept="image/*" onchange="previewImage(event)">

                    <button type="button" class="remove-photo-button" id="remove-pic-button">Remove Photo</button>
                    <input type="hidden" id="remove-pic-hidden" name="remove-pic" value="0">
                </div>
            </div>

            <script>
                // Make sure this default path is consistent with your PHP and adminUpdateProfile.php
                const defaultProfilePicPath = '<?php echo $defaultProfilePicPath; ?>'; // PHP variable passed to JS

                function previewImage(event) {
                    console.log("previewImage triggered."); // Debugging: Check if function is called
                    const file = event.target.files[0];

                    if (file) {
                        console.log("File selected:", file.name, "Type:", file.type); // Debugging: Check if file is found
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            console.log("FileReader loaded. Setting image src."); // Debugging: Check if FileReader completes
                            document.getElementById('profile-pic').src = e.target.result;
                            // Unset the remove flag if a new image is uploaded
                            document.getElementById('remove-pic-hidden').value = "0";
                        };
                        reader.onerror = function (e) {
                            console.error("FileReader error:", e); // Debugging: Catch FileReader errors
                        };
                        reader.readAsDataURL(file);
                    } else {
                        console.log("No file selected or file input cancelled."); // Debugging: If no file was chosen
                    }
                }

                document.addEventListener('DOMContentLoaded', function() {
                    const removePicButton = document.getElementById('remove-pic-button');
                    const profilePic = document.getElementById('profile-pic');
                    const removePicHidden = document.getElementById('remove-pic-hidden');

                    removePicButton.addEventListener('click', function() {
                        console.log("Remove photo button clicked."); // Debugging
                        profilePic.src = defaultProfilePicPath; // Set to default image
                        removePicHidden.value = "1"; // Set hidden input to indicate removal
                    });
                });
            </script>

            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
            </div>

            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" value="<?php echo htmlspecialchars($email); ?>" readonly style="cursor: not-allowed;">
            </div>

            <div class="input-group password-group">
                <label for="password">Password</label>
                <div class="password-row">
                    <input type="password" id="password" name="password" value="******" readonly style="cursor: not-allowed;">
                    <button type="button" class="change-password-button" onclick="location.href='/Capstone/Main/changePassword.php'">Change Password</button>
                </div>
            </div>

            <button type="submit" class="save-button">Save Changes</button>
        </form>

    </div>
</main>

    <?php include '../Main/footer.php'; ?>
</body>
</html>