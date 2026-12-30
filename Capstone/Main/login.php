<?php
// Start the session
session_start();

// Include the database connection file
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get info from the form
    $username = $_POST['username'];
    $passwordHash = $_POST['password'];

    // Debugging: Check if inputs are received
    error_log("Username entered: $username");
    error_log("Password entered: $password");

    // Prepare the SQL statement to prevent SQL injection
    $stmt = $dbConn->prepare("SELECT userID, passwordHash, role, approvalStatus FROM Users WHERE username = ?");
    if (!$stmt) {
        die("Prepare failed: " . $dbConn->error);
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    // Check if the user exists
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($userID, $hashedPasswordFromDB, $role, $approvalStatus);
        $stmt->fetch();

        // Debugging: Log fetched data
        error_log("Fetched user: $username, Hashed Password: $hashedPasswordFromDB, Role: $role, Approval Status: $approvalStatus");

        // Verify the password
        if (password_verify($passwordHash, $hashedPasswordFromDB)) {
            // Check if the user is approved
            if ($approvalStatus === 'Approved') {
                // Password is correct and user is approved, start a session
                $_SESSION['userID'] = $userID;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;

                // Debugging: Log successful login
                error_log("Login successful for user: $username with role: $role");

                // Redirect based on role
                if ($role === 'Admin') {
                    header("Location: /Capstone/Admin/admin.php");
                } elseif ($role === 'Tourist') {
                    header("Location: /Capstone/Tourist/tourist.php");
                } elseif ($role === 'Tour Guide') {
                    header("Location: /Capstone/TourGuide/tourGuide.php");
                } else {
                    echo "<script>alert('Invalid role.'); window.location.href='login.php';</script>";
                }
                exit();
            } else {
                echo "<script>alert('Your account is not approved yet. Please wait for approval.'); window.location.href='login.php';</script>";
            }
        } else {
            echo "<script>alert('Invalid password. Please try again.'); window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('Username not found. Please check your username.'); window.location.href='login.php';</script>";
    }

    // Close the statement and connection
    $stmt->close();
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Advent+Pro:ital,wght@0,100..900;1,100..900&family=Josefin+Slab:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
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
    <div class="login-box" style="margin-top: 100px;">
    <p>Login</p>
    <form action="login.php" method="post">
        <div class="user-box">
            <input required="" name="username" type="text" required>
            <label>Username</label>
        </div>
        <div class="user-box" style="position: relative;">
            <input required="" name="password" type="password" required>
            <label>Password</label>
            <span class="toggle-password" style="position: absolute; right: 10px; top: 17px; cursor: pointer; color: #fff; font-size: 13px;" onclick="togglePasswordVisibility()">Show</span>
        </div>

        <div class="forget-password">
            <a href="forgotPassword.php">Forgot Password?</a>
        </div>

        <button class="login-btn" type="submit">Login</button>
    </form>
        <p style="color: #fff;">Don't have an account? <a href="signup.php" class="a2">Sign Up</a></p>
    </div>
</main>

<!-- Placeholder for footer -->
<?php include 'footer.php'; ?>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.querySelector('input[name="password"]');
        const toggleButton = document.querySelector('.toggle-password');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleButton.textContent = 'Hide';
        } else {
            passwordInput.type = 'password';
            toggleButton.textContent = 'Show';
        }
    }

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
</script>

</body>
</html>