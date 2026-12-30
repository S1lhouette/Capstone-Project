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

// If not logged in, redirect to login page
if ($userID === 0) {
    header("Location: /Capstone/Main/login.php");
    exit();
}

// Retrieve tourist details
$query = "SELECT username, email, countryCode, phoneNum, bio, profilePicture
          FROM users
          WHERE userID = ? AND role = 'Tourist'";
$stmt = $dbConn->prepare($query);
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$tourist = $result->fetch_assoc();

// If no tourist found, exit
if (!$tourist) {
    echo "Tourist not found.";
    exit();
}

// Assign variables
$username = $tourist['username'];
$email = $tourist['email'];
$countryCode = $tourist['countryCode'];
$phoneNum = $tourist['phoneNum'];
$bio = $tourist['bio'];


// Determine the profile picture path to display
// Make sure this default path matches the one in your JavaScript and touristUpdateProfile.php
$defaultProfilePicPath = '/Capstone/Image/tourist.png';
if (!empty($tourist['profilePicture']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $tourist['profilePicture'])) {
    $profilePic = htmlspecialchars($tourist['profilePicture']);
} else {
    $profilePic = $defaultProfilePicPath;
}

// Set default country code if fetched value is empty or null
if (empty($countryCode)) {
    $countryCode = '+60'; // Default to Malaysia if nothing is saved
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah! - Edit Tourist Profile</title>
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

        <form action="touristUpdateProfile.php" method="POST" class="profile-form" enctype="multipart/form-data">
            <div class="profile-picture">
                <div class="picture-wrapper">
                    <img src="<?php echo $profilePic; ?>" alt="Tourist Profile Pic" class="edit-profile-img" id="profile-pic">
                </div>

                <div class="button-group-profile">
                    <label for="upload-pic" class="upload-button">Upload New Photo</label>
                    <input type="file" id="upload-pic" name="profile-pic" accept="image/*" onchange="previewImage(event)">

                    <button type="button" class="remove-photo-button" id="remove-pic-button">Remove Photo</button>
                    <input type="hidden" id="remove-pic-hidden" name="remove-pic" value="0">
                </div>
            </div>

            <script>
                // Make sure this default path is consistent with your PHP and touristUpdateProfile.php
                const defaultProfilePicPath = '<?php echo $defaultProfilePicPath; ?>';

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
                <label for="username">Username</label> <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
            </div>

            <div class="input-group">
                <label for="email">Email</label> <input type="email" id="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
            </div>

            <div class="input-group">
                <label for="contact-number">Contact Number</label>
                <div class="contact-number-row" style="display: flex; align-items: flex-start; flex-direction: row; width: 100%;">
                    <select id="country-code" name="country-code" class="country-code-dropdown"></select>
                    <div style="flex: 1; display: flex; flex-direction: column; margin-left: 8px;">
                        <input type="tel" id="contact-number" name="contact-number" value="<?php echo htmlspecialchars($phoneNum); ?>" maxlength="13" style="width: 100%;">
                        <div id="contact-number-error" style="color: red; font-size: 14px; margin-top: 2px;"></div>
                    </div>
                </div>
            </div>

            <script src="/Capstone/countryCode.js" defer></script>
            <script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.profile-form');
    const countryCodeDropdown = document.getElementById('country-code');
    const contactNumberInput = document.getElementById('contact-number');
    const contactNumberError = document.getElementById('contact-number-error');

    const selectedCountryCode = "<?php echo htmlspecialchars($countryCode); ?>"; // PHP value from DB

    if (typeof countries !== 'undefined' && Array.isArray(countries)) {
        countries.forEach(country => {
            const option = document.createElement('option');
            option.value = country.code;
            option.textContent = `${country.code} (${country.name})`;

            // Pre-select the country code from the database
            if (country.code === selectedCountryCode) {
                option.selected = true;
            }

            countryCodeDropdown.appendChild(option);
        });
    } else {
        console.error("Countries data not available. Please ensure countryCode.js is loaded correctly and defines a 'countries' array.");
    }

    const minLength = 8;
    const maxLength = 13;

    function validateContactNumber() {
        let inputValue = contactNumberInput.value;
        const digitsOnly = inputValue.replace(/\D/g, '');
        contactNumberInput.value = digitsOnly;

        if (digitsOnly.length < minLength) {
            contactNumberError.textContent = `Minimum ${minLength} digits required.`;
            return false;
        } else if (digitsOnly.length > maxLength) {
            contactNumberError.textContent = `Maximum ${maxLength} digits allowed.`;
            return false;
        }

        contactNumberError.textContent = '';
        return true;
    }

    contactNumberInput.addEventListener('blur', validateContactNumber);

    form.addEventListener('submit', function (e) {
        if (!validateContactNumber()) {
            e.preventDefault(); // Stop form submission
            contactNumberInput.focus(); // Focus back to the field
        }
    });
});
            </script>

            <div class="input-group">
                <label for="password">Password</label>
                <div class="password-row">
                    <input type="password" id="password" name="password" value="********" readonly>
                    <button type="button" class="change-password-button" onclick="location.href='/Capstone/Main/changePassword.php'">Change Password</button>
                </div>
            </div>

            <div class="input-group">
                <label for="bio">Bio</label>
                <textarea id="bio" name="bio" rows="4" cols="50" style="width: 100%;"><?php echo htmlspecialchars($bio); ?></textarea>
            </div>

            <button type="submit" class="save-button">Save Changes</button>
        </form>

        <hr>

        <form action="/Capstone/Main/deleteAccount.php" method="post">
            <button type="submit" class="delete-button">Delete Account</button>
        </form>
    </div>

<?php include '../Main/footer.php'; ?>
</body>
</html>