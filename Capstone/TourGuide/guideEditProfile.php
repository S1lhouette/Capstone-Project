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

// Retrieve tour guide details
$query = "SELECT username, email, phoneNum, bio, languagesSpoken, deliverTourAt, profilePicture, countryCode 
          FROM users 
          WHERE userID = ? AND role = 'Tour Guide' AND approvalStatus = 'Approved'";
$stmt = $dbConn->prepare($query);
$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$guide = $result->fetch_assoc();

// If no tour guide found, exit
if (!$guide) {
    echo "Tour guide not found or not approved.";
    exit();
}

// Assign variables
$username = $guide['username'];
$email = $guide['email'];
$phoneNum = $guide['phoneNum'];
$bio = $guide['bio'];
$languagesSpoken = $guide['languagesSpoken'];
$deliversTourAt = $guide['deliverTourAt'];
$countryCode = $guide['countryCode'];

// Determine the profile picture to display
$defaultProfilePic = '/Capstone/Image/tourGuide.png'; // Define your default profile picture path
if (!empty($guide['profilePicture']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $guide['profilePicture'])) {
    $profilePic = htmlspecialchars($guide['profilePicture']);
} else {
    $profilePic = $defaultProfilePic; // Use default if no picture or file doesn't exist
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
    <title>GoLah!</title>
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
            padding: 10px 10px;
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

        <form action="guideUpdateProfile.php" method="POST" class="profile-form" enctype="multipart/form-data">
            <div class="profile-picture">
                <div class="picture-wrapper">
                    <img src="<?php echo $profilePic; ?>" alt="Guide Profile Pic" class="edit-profile-img" id="profile-pic">
                </div>

                <div class="button-group-profile">
                    <label for="upload-pic" class="upload-button">Upload New Photo</label>
                    <input type="file" id="upload-pic" name="profile-pic" accept="image/*" onchange="previewImage(event)">
                    
                    <button type="button" class="remove-photo-button" id="remove-pic-button">Remove Photo</button>
                    <input type="hidden" id="remove-pic-hidden" name="remove-pic" value="0">
                </div>
            </div>

            <script>
                // Define the default profile picture path from PHP for JavaScript use
                const defaultProfilePicPath = '<?php echo $defaultProfilePic; ?>';

                function previewImage(event) {
                    var reader = new FileReader();
                    reader.onload = function() {
                        var profilePic = document.getElementById('profile-pic'); 
                        profilePic.src = reader.result;
                        // Unset the remove flag if a new image is uploaded
                        document.getElementById('remove-pic-hidden').value = "0";
                    };
                    reader.readAsDataURL(event.target.files[0]);
                }

                document.addEventListener('DOMContentLoaded', function() {
                    const removePicButton = document.getElementById('remove-pic-button');
                    const profilePic = document.getElementById('profile-pic');
                    const removePicHidden = document.getElementById('remove-pic-hidden');

                    removePicButton.addEventListener('click', function() {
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
                <input type="email" id="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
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

            <div class="input-group password-group">
                <label for="password">Password</label>
                <div class="password-row">
                    <input type="password" id="password" name="password" value="********" readonly>
                    <button type="button" class="change-password-button" onclick="location.href='/Capstone/Main/changePassword.php'">Change Password</button>
                </div>
            </div>

            <div class="input-group">
                <label>Language(s) Spoken</label>
                <div class="checkbox-group">
                    <div class="checkbox-item">
                        <input type="checkbox" name="languages[]" id="chkLanguage" value="Chinese" <?php if (strpos($languagesSpoken, 'Chinese') !== false) echo 'checked'; ?>>
                        <label for="chkLanguage">Chinese</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="languages[]" id="chkEnglish" value="English" <?php if (strpos($languagesSpoken, 'English') !== false) echo 'checked'; ?>>
                        <label for="chkEnglish">English</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="languages[]" id="chkMalay" value="Malay" <?php if (strpos($languagesSpoken, 'Malay') !== false) echo 'checked'; ?>>
                        <label for="chkMalay">Malay</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="languages[]" id="chkOthers" value="Others" <?php if (strpos($languagesSpoken, 'Others') !== false) echo 'checked'; ?>>
                        <label for="chkOthers">Others</label>
                    </div>
                </div>
            </div>

            <div class="input-group">
                <label>Delivers Tour At</label>
                <div class="checkbox-group two-columns">
                    <div class="column">
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="johor" value="Johor" <?php if (strpos($deliversTourAt, 'Johor') !== false) echo 'checked'; ?>>
                            <label for="johor">Johor</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="kedah" value="Kedah" <?php if (strpos($deliversTourAt, 'Kedah') !== false) echo 'checked'; ?>>
                            <label for="kedah">Kedah</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="kelantan" value="Kelantan" <?php if (strpos($deliversTourAt, 'Kelantan') !== false) echo 'checked'; ?>>
                            <label for="kelantan">Kelantan</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="klang-valley" value="Klang Valley" <?php if (strpos($deliversTourAt, 'Klang Valley') !== false) echo 'checked'; ?>>
                            <label for="klang-valley">Klang Valley</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="labuan" value="Labuan" <?php if (strpos($deliversTourAt, 'Labuan') !== false) echo 'checked'; ?>>
                            <label for="labuan">Labuan</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="malacca" value="Malacca" <?php if (strpos($deliversTourAt, 'Malacca') !== false) echo 'checked'; ?>>
                            <label for="malacca">Malacca</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="negeri-sembilan" value="Negeri Sembilan" <?php if (strpos($deliversTourAt, 'Negeri Sembilan') !== false) echo 'checked'; ?>>
                            <label for="negeri-sembilan">Negeri Sembilan</label>
                        </div>
                    </div>
                    <div class="column">
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="pahang" value="Pahang" <?php if (strpos($deliversTourAt, 'Pahang') !== false) echo 'checked'; ?>>
                            <label for="pahang">Pahang</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="penang" value="Penang" <?php if (strpos($deliversTourAt, 'Penang') !== false) echo 'checked'; ?>>
                            <label for="penang">Penang</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="perak" value="Perak" <?php if (strpos($deliversTourAt, 'Perak') !== false) echo 'checked'; ?>>
                            <label for="perak">Perak</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="perlis" value="Perlis" <?php if (strpos($deliversTourAt, 'Perlis') !== false) echo 'checked'; ?>>
                            <label for="perlis">Perlis</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="sabah" value="Sabah" <?php if (strpos($deliversTourAt, 'Sabah') !== false) echo 'checked'; ?>>
                            <label for="sabah">Sabah</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="sarawak" value="Sarawak" <?php if (strpos($deliversTourAt, 'Sarawak') !== false) echo 'checked'; ?>>
                            <label for="sarawak">Sarawak</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="deliversTourAt[]" id="terengganu" value="Terengganu" <?php if (strpos($deliversTourAt, 'Terengganu') !== false) echo 'checked'; ?>>
                            <label for="terengganu">Terengganu</label>
                        </div>
                    </div>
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
</main>

    <?php include '../Main/footer.php'; ?>
</body>
</html>