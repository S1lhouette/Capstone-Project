<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get info from the form
    $username = $_POST['username'];
    $passwordHash = $_POST['password'];
    $email = $_POST['email'];
    $confirm_password = $_POST['confirm-password'];
    $phone = $_POST['phone'];
    $countryCode = $_POST['country-code'];

    // Validate phone number 
    if (!preg_match('/^[0-9]{8,15}$/', $phone)) {
        $error = "Invalid phone number. Please enter a valid number (8-15 digits).";
    }

    // Check if passwords match
    if ($passwordHash !== $confirm_password) {
        $error = "Passwords do not match. Please try again.";
    } else {
        // Hash the password
        $hashed_password = password_hash($passwordHash, PASSWORD_DEFAULT);

        // Check if the username already exists
        $stmt = $dbConn->prepare("SELECT username FROM Users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username already exists. Please choose another one.";
        }
        $stmt->close();

        // Check if the email already exists (only if username is unique)
        if (!$error) {
            $stmt = $dbConn->prepare("SELECT email FROM Users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $error = "Email already exists. Please use a different email.";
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
                $error = "Phone number already exists. Please use a different number.";
            }
            $stmt->close();
        }

        // If no errors, insert the user
        if (!$error) {
            $stmt = $dbConn->prepare("INSERT INTO Users (username, passwordHash, email, phoneNum, countryCode, role, approvalStatus) VALUES (?, ?, ?, ?, ?,'tourist', 'Approved')");
            $stmt->bind_param("sssss", $username, $hashed_password, $email, $phone, $countryCode);

            if ($stmt->execute()) {
                echo "<script>alert('Sign-up successful!'); window.location.href='/Capstone/Main/login.php';</script>";
                $stmt->close();
                $dbConn->close();
                exit();
            } else {
                $error = "Sign-up failed: Please try again.";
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
    <link rel="stylesheet" href="login.css">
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
    <div class="image-section"></div>
    <div class="login-box" style="margin-top: 70px;">
    <p>Sign Up</p>

    <?php if (!empty($error)): ?>
        <div class="error-message" style="color:red; margin-bottom:10px;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="signup.php" method="POST" >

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

        <div class="user-box" style="position: relative;">
            <input
            type="password"
            id="password"
            name="password"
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

        <!-- Terms Checkbox -->
        <div class="terms">
            <input type="checkbox" id="terms" name="terms" required />
            <label for="terms">I accept GoLah! Terms of Service and Privacy Policy</label>
        </div>

        <button class="login-btn" type="submit">SignUp</button>
    </form>
        <p>Already have an account? <a href="login.php" class="a2">Login</a></p>
    </div>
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