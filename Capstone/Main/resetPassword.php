<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  

$userID = isset($_SESSION['userID']) ? intval($_SESSION['userID']) : 0;

$token = $_GET['token'] ?? '';

if (empty($token)) {
    $_SESSION['errorMessage'] = "Invalid or missing token.";
    header("Location: /Capstone/Main/login.php");
    exit;
}

// Check if token exists and is not expired
$stmt = $dbConn->prepare("SELECT email FROM passwordReset WHERE token = ? AND expiresAt > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $_SESSION['errorMessage'] = "This reset link is invalid or has expired.";
    header("Location: /Capstone/Main/login.php");
    exit;
}

$stmt->bind_result($email);
$stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah!</title>
    <link href="/Capstone/Main/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<style>
    .input-group {
        margin-bottom: 20px;
    }

    .form-container {
        margin-top: 180px;
        margin-bottom: 50px;
        max-width: 70%;
    }

        .input-group input[type="password"],
        .input-group input[type="text"] {
            width: 100%;
            box-sizing: border-box;
            padding-right: 40px; 
        }
        
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #007bff;
            cursor: pointer;
            font-size: 14px;
            padding: 0 5px;
            height: 30px;
            line-height: 1;
        }

        @media (max-width: 768px) {
            .input-group input[type="password"],
            .input-group input[type="text"] {
                font-size: 12px;
            }
        }
</style>

    <?php include '../Main/header.php'; ?>

    <main>
        <div class="form-container">
            <h2>Reset Password</h2>
            <form class="profile-form" action="updatePassword.php" method="post">
                <hr class="nav-underline">
                
                <div class="input-group">
                    <label for="new-password">New Password</label>
                    <div style="position: relative;">
                        <input type="password" id="new-password" name="new-password" placeholder="Enter Your New Password" required />
                        <button type="button" class="toggle-password" onclick="togglePassword('new-password', this)">Show</button>
                    </div>
                </div>
                
                <div class="input-group">
                    <label for="confirm-new-password">Confirm New Password</label>
                    <div style="position: relative;">
                        <input type="password" id="confirm-new-password" name="confirm-new-password" placeholder="Enter Your New Password Again" required />
                        <button type="button" class="toggle-password" onclick="togglePassword('confirm-new-password', this)">Show</button>
                    </div>
                </div>
                
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                
                <div class="password-action-buttons">
                    <button type="button" class="btn-cancel" onclick="window.location.href='/Capstone/Main/login.php'">Cancel</button>
                    <button type="submit" class="btn-request">Change Password</button>
                </div>
            </form>
        </div>
    </main>

    <?php include '../Main/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('.profile-form').addEventListener('submit', function(e) {
        const newPass = document.getElementById('new-password');
        const confirmPass = document.getElementById('confirm-new-password');
        
        const newPassValue = newPass.value.trim();
        const confirmPassValue = confirmPass.value.trim();

        // Check if passwords match
        if (newPassValue !== confirmPassValue) {
            alert('Passwords do not match!');
            e.preventDefault();
            return;
        }
        
        // Check password length
        if (newPassValue.length < 8) {
            alert('Password must be at least 8 characters long');
            e.preventDefault();
            return;
        }

        // Check for complexity: uppercase, lowercase, number, and special character
        const complexityRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$!%*?&])[A-Za-z\d@#$!%*?&]{8,}$/;
        if (!complexityRegex.test(newPassValue)) {
            alert('Password must include at least one uppercase letter, one lowercase letter, one number, and one special character.');
            e.preventDefault();
            return;
        }

        // If all validations pass
        alert('Password is valid!');
    });
});
</script>
</body>
</html>