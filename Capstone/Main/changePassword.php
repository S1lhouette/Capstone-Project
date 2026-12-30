<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

$userID = $_SESSION['userID'] ?? '';
$role = $_SESSION['role'] ?? '';

if (empty($userID)) {
    header("Location: login.php");
    exit;
}

$email = '';
$stmt = $dbConn->prepare("SELECT email FROM users WHERE userID = ?");
$stmt->bind_param("s", $userID);
$stmt->execute();
$stmt->bind_result($email);
$stmt->fetch();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['newPassword'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    $resultStatus = '';

    if (empty($newPassword) || empty($confirmPassword)) {
        $resultStatus = 'empty';
    } elseif ($newPassword !== $confirmPassword) {
        $resultStatus = 'mismatch';
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $dbConn->prepare("UPDATE users SET passwordHash = ? WHERE userID = ?");
        $stmt->bind_param("ss", $hashedPassword, $userID);
        if ($stmt->execute()) {
            $resultStatus = 'success';
        } else {
            $resultStatus = 'error';
        }
        $stmt->close();
    }

    // Fix session role if missing
    if (!isset($_SESSION['role'])) {
        $stmt = $dbConn->prepare("SELECT role FROM users WHERE userID = ?");
        $stmt->bind_param("s", $userID);
        $stmt->execute();
        $stmt->bind_result($role);
        $stmt->fetch();
        $stmt->close();
        $_SESSION['role'] = $role;
    } else {
        $role = $_SESSION['role'];
    }

    // Determine which profile page to return to
    $fromPage = match ($role) {
        'Admin' => '/Capstone/Admin/adminEditProfile.php',
        'Tourist' => '/Capstone/Tourist/touristEditProfile.php',
        'Tour Guide' => '/Capstone/TourGuide/guideEditProfile.php',
    };

    // Redirect with status and fromPage
    header("Location: changePassword.php?status=$resultStatus&from=$fromPage");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GoLah! - Change Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="/Capstone/Main/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            margin-top: 180px;
            margin-bottom: 50px;
            max-width: 70%;
        }

        .input-group {
        margin-bottom: 20px;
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
</head>
<body>
<?php include '../Main/header.php'; ?>

<main>
    <?php
    $status = $_GET['status'] ?? '';
    $from = $_GET['from'] ?? '';

    if (!empty($status) && !empty($from)) {
        $message = match ($status) {
            'success' => 'Password changed successfully.',
            'mismatch' => 'Passwords do not match.',
            'empty' => 'Please fill in both password fields.',
            'error' => 'An error occurred. Please try again later.',
            default => ''
        };

        // Escape both message and from page safely
        $safeMessage = htmlspecialchars($message, ENT_QUOTES);
        $safeFrom = htmlspecialchars($from, ENT_QUOTES);

        echo "<script>
            window.onload = function() {
                alert('$safeMessage');
                window.location.href = '$safeFrom';
            };
        </script>";
    }
    ?>

    <div class="form-container">
        <h2>Change Password</h2>
        <form class="profile-form" action="changePassword.php" method="post">
            <hr class="nav-underline">
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly />
            </div>
            <div class="input-group">
                <label for="newPassword">New Password</label>
                <div style="position:relative;">
                    <input type="password" id="newPassword" name="newPassword" required />
                    <button type="button" class="toggle-password" onclick="togglePassword('newPassword', this)">Show</button>
                </div>
            </div>
            <div class="input-group">
                <label for="confirmPassword">Confirm Password</label>
                <div style="position:relative;">
                    <input type="password" id="confirmPassword" name="confirmPassword" required />
                    <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword', this)">Show</button>
                </div>
            </div>
            <div class="password-action-buttons">
                <button type="button" class="btn-cancel" onclick="history.back()">Cancel</button>
                <button type="submit" class="btn-request">Change Password</button>
            </div>
        </form>
    </div>
</main>

<?php include '../Main/footer.php'; ?>

<script>
    // Client-side password validation
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('.profile-form').addEventListener('submit', function(e) {
            const newPass = document.getElementById('newPassword');
            const confirmPass = document.getElementById('confirmPassword');
            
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

    // Show password
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            btn.textContent = "Hide";
        } else {
            input.type = "password";
            btn.textContent = "Show";
        }
    }
</script>
</body>
</html>
