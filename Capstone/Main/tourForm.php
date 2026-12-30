<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  //absolute path (you must enter specific path)

$error = '';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get info from the form
    $username = $_POST['username'];
    $passwordHash = $_POST['password'];
    $email = $_POST['email'];
    $confirm_password = $_POST['confirm-password'];
    $languagesSpoken = isset($_POST['language']) ? implode(',', $_POST['language']) : '';
    $deliverTourAt = isset($_POST['deliversTourAt']) ? implode(',', $_POST['deliversTourAt']) : '';
    $phone = $_POST['phone'];
    $countryCode = $_POST['country-code'];

    // Validate phone number 
    if (!preg_match('/^[0-9]{8,15}$/', $phone)) {
        $error = "Invalid phone number. Please enter a valid number (8-15 digits).";
    }

    // Validate email
    if (!$error && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    }

    // Check if passwords match
    if (!$error && $passwordHash !== $confirm_password) {
        $error = 'Passwords do not match. Please try again.';
    }

    // Validate languages spoken
    if (!$error && empty($languagesSpoken)) {
        $error = 'Please select at least one language.';
    }

    // Validate deliver tour locations
    if (!$error && empty($deliverTourAt)) {
        $error = 'Please select at least one location.';
    }

    // Validate terms checkbox
    if (!$error && !isset($_POST['terms'])) {
        $error = 'You must accept the Terms of Service and Privacy Policy.';
    }

    // Handle PDF file
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0) {
        $pdfTmpPath = $_FILES['pdf_file']['tmp_name'];
        $pdfName = $_FILES['pdf_file']['name'];
        $pdfExt = strtolower(pathinfo($pdfName, PATHINFO_EXTENSION));

        // Check extension
        if ($pdfExt != 'pdf') {
            echo "<script>alert('Only PDF files are allowed.'); window.location.href='tourForm.php';</script>";
            exit();
        }

        // Check MIME type
        $pdfMime = mime_content_type($pdfTmpPath);
        if ($pdfMime !== 'application/pdf') {
            echo "<script>alert('Invalid PDF file.'); window.location.href='tourForm.php';</script>";
            exit();
        }

        // Create folder if it doesn't exist
        $uploadFolder = $_SERVER['DOCUMENT_ROOT'] . "/Capstone/uploads/certificates/";
        if (!is_dir($uploadFolder)) {
            mkdir($uploadFolder, 0755, true);
        }

        // Unique file name
        $newPdfName = $username . "_license_" . time() . ".pdf";
        $destination = $uploadFolder . $newPdfName;

        // Save relative path to store in DB (now matches the actual upload location)
        $certificatePath = "/Capstone/uploads/certificates/" . $newPdfName;

        // Move the file
        if (!move_uploaded_file($pdfTmpPath, $destination)) {
            echo "<script>alert('Failed to upload PDF file.'); window.location.href='tourForm.php';</script>";
            exit();
        }
        } else {
            echo "<script>alert('Please upload a license or certificate PDF.'); window.location.href='tourForm.php';</script>";
            exit();
        }

    // If no errors, proceed with database operations
    if (!$error) {
        // Hash the password
        $hashed_password = password_hash($passwordHash, PASSWORD_DEFAULT);

        // Check if the username already exists
        $stmt = $dbConn->prepare("SELECT username FROM Users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Username already exists. Please choose another one.';
        }
        $stmt->close();

        // Check if the email already exists
        if (!$error) {
            $stmt = $dbConn->prepare("SELECT email FROM Users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $error = 'Email already exists. Please use a different email.';
            }
            $stmt->close();
        }

        // Check if the phone number already exists
        if (!$error) {
            $stmt = $dbConn->prepare("SELECT phoneNum FROM Users WHERE phoneNum = ?");
            $stmt->bind_param("s", $phone);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $error = 'Phone number already exists. Please use a different number.';
            }
            $stmt->close();
        }

        // Insert the user into the database
        if (!$error) {
            $stmt = $dbConn->prepare("INSERT INTO Users 
                (username, email, passwordHash, languagesSpoken, role, approvalStatus, certificate, deliverTourAt, phoneNum, countryCode) 
                VALUES (?, ?, ?, ?, 'Tour Guide', 'Pending', ?, ?, ?, ?)");
            $stmt->bind_param("ssssssss", $username, $email, $hashed_password, $languagesSpoken, $certificatePath, $deliverTourAt, $phone, $countryCode);

            if ($stmt->execute()) {
                // Get the newly generated userID
                $newUserIDQuery = "SELECT userID FROM Users WHERE username = ? LIMIT 1";
                $idStmt = $dbConn->prepare($newUserIDQuery);
                $idStmt->bind_param("s", $username);
                $idStmt->execute();
                $idStmt->bind_result($newUserID);
                $idStmt->fetch();
                $idStmt->close();
                
                // Log the new userID
                error_log("New tour guide created with userID: " . $newUserID);
                
                echo "<script>alert('Sign-up successful!'); window.location.href='/Capstone/Main/login.php';</script>";
                $stmt->close();
                $dbConn->close();
                exit();
            } else {
                $error = 'Sign-up failed: Please try again.';
            }
            $stmt->close();
        }
    }

    $dbConn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah!</title>
    <link rel="stylesheet" href="/Capstone/Main/login.css">
    <link rel="stylesheet" href="/Capstone/Main/header.css">
</head>
<body>

<style>
    .breadcrumb {
        display: none !important;
    }
</style>

<!-- Placeholder for header -->
<?php include 'header.php'; ?>

<main>
  
    <div class="login-box">
    <p>Sign Up - Tour Guide</p>
    <form action="tourForm.php" method="POST" enctype="multipart/form-data" >

    <?php if (!empty($error)): ?>
        <div class="error-message" style="color:red; margin-bottom:10px;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
        
        <div class="user-box">
            <input
            type="text"
            id="username"
            name="username"
            required
            />
            <label>Username</label>
        </div>

        <div class="user-box">
            <input
            type="email"
            id="email"
            name="email"
            required
            pattern="[gmail|yahoo|outlook|edu]+@[a-z]+\.[a-z]{2,3}"
            title="Please enter a valid email address"
            />
            <label>Email</label>
        </div>

        <div class="user-box" style="top: -20px; position: relative;">
            <label for="phone">Phone Number</label>
            <div style="display: flex; align-items: flex-start;">
                <!-- Dropdown for country codes -->
                <select id="country-code" name="country-code" class="country-code-dropdown"></select>
                <div style="flex: 1; display: flex; flex-direction: column; margin-left: 8px;">
                    <!-- Phone number input -->
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        required
                        maxlength="13"
                        style="width: 100%;"
                    />
                    <div id="contact-number-error"></div>
                </div>
            </div>
        </div>

        <!-- Language (Multiple Choice as Checkboxes) -->
        <label style="color: #fff; position: relative; top: -10px; font-size: 17px">Languages Spoken</label>
            <div id="language-checkbox" style="margin-bottom: 15px; color: #fff; letter-spacing: 1.5px;">
                <input type="checkbox" id="lang-english" name="language[]" value="English">
                <label for="lang-english">English</label><br>
                
                <input type="checkbox" id="lang-chinese" name="language[]" value="Chinese">
                <label for="lang-chinese">Chinese</label><br>
                
                <input type="checkbox" id="lang-malay" name="language[]" value="Malay">
                <label for="lang-malay">Malay</label><br>
                
                <input type="checkbox" id="lang-others" name="language[]" value="Others">
                <label for="lang-others">Others</label>
            </div>

            <!-- Deliver Tour At -->
            <label style="color: #fff; position: relative; top: -10px; font-size: 17px">Deliver Tour At</label>
            <div id="location-checkbox" style="margin-bottom: 15px; color: #fff; letter-spacing: 1.5px;">
                <div class="checkbox-columns">
                    <input type="checkbox" id="loc-johor" name="deliversTourAt[]" value="Johor">
                    <label for="loc-johor">Johor</label><br>
                    
                    <input type="checkbox" id="loc-kedah" name="deliversTourAt[]" value="Kedah">
                    <label for="loc-kedah">Kedah</label><br>
                    
                    <input type="checkbox" id="loc-kelantan" name="deliversTourAt[]" value="Kelantan">
                    <label for="loc-kelantan">Kelantan</label><br>
                    
                    <input type="checkbox" id="loc-klang" name="deliversTourAt[]" value="Klang Valley">
                    <label for="loc-klang">Klang Valley</label><br>
                    
                    <input type="checkbox" id="loc-labuan" name="deliversTourAt[]" value="Labuan">
                    <label for="loc-labuan">Labuan</label><br>
                    
                    <input type="checkbox" id="loc-malacca" name="deliversTourAt[]" value="Malacca">
                    <label for="loc-malacca">Malacca</label><br>
                    
                    <input type="checkbox" id="loc-sembilan" name="deliversTourAt[]" value="Negeri Sembilan">
                    <label for="loc-sembilan">Negeri Sembilan</label><br>

                    <input type="checkbox" id="loc-pahang" name="deliversTourAt[]" value="Pahang">
                    <label for="loc-pahang">Pahang</label><br>
                    
                    <input type="checkbox" id="loc-penang" name="deliversTourAt[]" value="Penang">
                    <label for="loc-penang">Penang</label><br>
                    
                    <input type="checkbox" id="loc-perak" name="deliversTourAt[]" value="Perak">
                    <label for="loc-perak">Perak</label><br>
                    
                    <input type="checkbox" id="loc-perlis" name="deliversTourAt[]" value="Perlis">
                    <label for="loc-perlis">Perlis</label><br>
                    
                    <input type="checkbox" id="loc-sabah" name="deliversTourAt[]" value="Sabah">
                    <label for="loc-sabah">Sabah</label><br>
                    
                    <input type="checkbox" id="loc-sarawak" name="deliversTourAt[]" value="Sarawak">
                    <label for="loc-sarawak">Sarawak</label><br>

                    <input type="checkbox" id="loc-terengganu" name="deliversTourAt[]" value="Terengganu">
                    <label for="loc-terengganu">Terengganu</label><br>
                </div>
            </div>
        <br>

        <div class="user-box" style="position: relative;">
            <input
            type="password"
            id="password"
            name="password"
            pattern=".{8,}"
            required
            />
            <label>Password</label>
            <span class="toggle-password" style="position: absolute; right: 10px; top: 17px; cursor: pointer; color: #fff; font-size: 13px;" onclick="togglePasswordVisibility('password')">Show</span>
        </div>

        <div class="user-box" style="position: relative;">
            <input
            type="password"
            id="confirm-password"
            name="confirm-password"
            required
            />
            <label>Confirm Password</label>
            <span class="toggle-password" style="position: absolute; right: 10px; top: 17px; cursor: pointer; color: #fff; font-size: 13px;" onclick="togglePasswordVisibility('confirm-password')">Show</span>
        </div>

        <!-- Cert PDF Upload -->
        <div class="custom-file-upload">
            <label class="custom-file-label">License/Certificate</label>
            <div class="file-upload-container">
                <!-- Main file upload button -->
                <label for="pdf_file" class="file-upload-btn" id="file-upload-label">
                    Choose PDF File
                </label>
                <!-- Actual file input (hidden but functional) -->
                <input type="file" id="pdf_file" name="pdf_file" accept="application/pdf" required 
                    style="opacity:0; position:absolute; z-index:-1;" onchange="updateFileName(this)">
                <!-- Change button (initially hidden) -->
                <button type="button" id="change-file-btn" class="change-file-btn" onclick="clearFileSelection()" 
                        style="display:none;">
                    Change File
                </button>
            </div>
            <div id="file-name-display" class="file-name-display"></div>
            <span class="certificate-note">Please rename your PDF file with your name before uploading.</span>
        </div>

        <!-- Terms Checkbox -->
        <div class="terms">
            <input type="checkbox" id="terms" name="terms" required />
            <label for="terms">I accept GoLah! Terms of Service and Privacy Policy</label>
        </div>

        <button class="login-btn" type="submit">SignUp</button>
    </form>
        <p>Already have an account? <a href="login.php" class="a2">Login</a></p>
    </div>
    <br><br>
</main>

<!-- Placeholder for footer -->
<?php include 'footer.php'; ?>

<script>
    function togglePasswordVisibility(inputId) {
        const passwordInput = document.getElementById(inputId);
        const toggleButton = passwordInput.nextElementSibling.nextElementSibling;
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleButton.textContent = 'Hide';
        } else {
            passwordInput.type = 'password';
            toggleButton.textContent = 'Show';
        }
    }

    function updateFileName(input) {
        const fileNameDisplay = document.getElementById('file-name-display');
        const changeFileBtn = document.getElementById('change-file-btn');
        const fileUploadLabel = document.getElementById('file-upload-label');
        
        if (input.files && input.files.length > 0) {
            // Display file name
            fileNameDisplay.textContent = "Selected: " + input.files[0].name;
            fileNameDisplay.style.color = "#7eeaee";
            
            // Show change button
            changeFileBtn.style.display = "inline-block";
            
            // Update main button style
            fileUploadLabel.classList.add('file-selected');
        } else {
            // Reset display
            fileNameDisplay.textContent = "";
            changeFileBtn.style.display = "none";
            fileUploadLabel.classList.remove('file-selected');
        }
    }
    
    function clearFileSelection() {
        const fileInput = document.getElementById('pdf_file');
        fileInput.value = '';
        updateFileName(fileInput);
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('pdf_file');
        updateFileName(fileInput);
    });

    // Password validation script
    function validatePassword(password) {
        // Check if password meets all requirements
        const hasUppercase = /[A-Z]/.test(password);
        const hasLowercase = /[a-z]/.test(password);
        const hasNumber = /[0-9]/.test(password);
        const isLongEnough = password.length >= 8;
        
        return {
            valid: hasUppercase && hasLowercase && hasNumber && isLongEnough,
            hasUppercase,
            hasLowercase,
            hasNumber,
            isLongEnough
        };
    }

    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        const form = document.querySelector('form');
        
        // Create feedback element
        const feedbackElement = document.createElement('div');
        feedbackElement.className = 'password-feedback';
        feedbackElement.style.fontSize = '15px';
        feedbackElement.style.marginTop = '-5px';
        feedbackElement.style.color = '#7eeaee';
        passwordInput.parentNode.appendChild(feedbackElement);
        
        // Add input event listener for real-time feedback
        passwordInput.addEventListener('input', function() {
            const result = validatePassword(this.value);
            
            if (this.value.length > 0) {
                let feedbackText = '<ul style="margin: 0; margin-bottom: 20px; padding-left: 15px; letter-spacing: 1.2px;">';
                feedbackText += `<li style="color: ${result.hasUppercase ? '#77ff62' : '#ff3f3f'}">Uppercase letter</li>`;
                feedbackText += `<li style="color: ${result.hasLowercase ? '#77ff62' : '#ff3f3f'}">Lowercase letter</li>`;
                feedbackText += `<li style="color: ${result.hasNumber ? '#77ff62' : '#ff3f3f'}">Number</li>`;
                feedbackText += `<li style="color: ${result.isLongEnough ? '#77ff62' : '#ff3f3f'}">At least 8 characters</li>`;
                feedbackText += '</ul>';
                feedbackElement.innerHTML = feedbackText;
            } else {
                feedbackElement.innerHTML = '';
            }
            
            // Update validity for form validation
            if (!result.valid) {
                passwordInput.setCustomValidity('Password must meet all requirements');
            } else {
                passwordInput.setCustomValidity('');
            }
        });
        
        // Add form submit handler
        form.addEventListener('submit', function(event) {
            const password = passwordInput.value;
            const result = validatePassword(password);
            
            if (!result.valid) {
                event.preventDefault();
                alert('Password must contain at least one uppercase letter, one lowercase letter, one number, and be at least 8 characters long.');
            }
            
            // Confirmation password matching validation
            const confirmPassword = document.getElementById('confirm-password').value;
            if (password !== confirmPassword) {
                event.preventDefault();
                alert('Passwords do not match.');
            }
        });
    });

    // Input box label animation script
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.user-box input');
        
        inputs.forEach(input => {
            // Initial check
            if (input.value.trim() !== '') {
                const label = input.nextElementSibling;
                label.style.top = '-20px';
                label.style.fontSize = '12px';
            }
            
            // Listen for any input
            input.addEventListener('input', function() {
                const label = this.nextElementSibling;
                if (this.value.trim() !== '') {
                    label.style.top = '-20px';
                    label.style.fontSize = '12px';
                } else {
                    label.style.top = '';
                    label.style.fontSize = '';
                }
            });
            
            // Focus and blur events
            input.addEventListener('focus', function() {
                const label = this.nextElementSibling;
                label.style.top = '-20px';
                label.style.fontSize = '12px';
            });
            
            input.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    const label = this.nextElementSibling;
                    label.style.top = '';
                    label.style.fontSize = '';
                }
            });
        });
    });

    // Add to the form submit handler
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        
        // Add to existing form submit handler
        form.addEventListener('submit', function(event) {
            // Existing validation code
            
            // Location validation
            const locationCheckboxes = document.querySelectorAll('input[name="deliversTourAt[]"]');
            let locationSelected = false;
            
            locationCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    locationSelected = true;
                }
            });
            
            if (!locationSelected) {
                event.preventDefault();
                alert('Please select at least one location where you can deliver tours.');
            }
        });
    });

// Country code dropdown 
    document.addEventListener('DOMContentLoaded', function () {
    const countryCodeDropdown = document.getElementById('country-code');
    const contactNumberInput = document.getElementById('phone');
    const contactNumberError = document.getElementById('contact-number-error');

    // Populate country code dropdown
    if (typeof countries !== 'undefined' && Array.isArray(countries)) {
        countries.forEach(country => {
            const option = document.createElement('option');
            option.value = country.code;
            option.textContent = `${country.code} (${country.name})`;
            countryCodeDropdown.appendChild(option);
        });

        // Set default country code to Malaysia
        countryCodeDropdown.value = "+60";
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

    // Prevent form submission if invalid
    const form = document.querySelector('form');
    form.addEventListener('submit', function (e) {
        if (!validateContactNumber()) {
            e.preventDefault();
            contactNumberInput.focus();
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    // Get existing references to elements
    const contactNumberInput = document.getElementById('phone');
    
    // Add keypress event listener to prevent non-numeric input
    contactNumberInput.addEventListener('keypress', function(e) {
        // Get the character code
        const charCode = (e.which) ? e.which : e.keyCode;
        
        // If the character is not a digit (0-9), prevent the input
        if (charCode < 48 || charCode > 57) {
            e.preventDefault();
            return false;
        }
    });
    
    // Add input event listener to remove any non-numeric characters that might get pasted
    contactNumberInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Rest of your existing validation code
});
</script>

<script src="/Capstone/countryCode.js" defer></script>

</body>
</html>