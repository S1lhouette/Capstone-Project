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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah!</title>
    <link href="/Capstone/Main/style.css" rel="stylesheet">
    <style>
    .form-container {
        margin-top: 180px;
        margin-bottom: 50px;
        max-width: 80%;
    }
    </style>
</head>
<body>
    <?php include '../Main/header.php'; ?> 

    <main>
        <div class="form-container">
            <h2>Delete Account</h2>
            <hr class="nav-underline"><br>

            <?php if (isset($_SESSION['errorMessage'])): ?>
                <div class="message error"><?php echo $_SESSION['errorMessage']; unset($_SESSION['errorMessage']); ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['successMessage'])): ?>
                <div class="message success"><?php echo $_SESSION['successMessage']; unset($_SESSION['successMessage']); ?></div>
            <?php endif; ?>

            <p class="confirmation-text">Are you sure you want to delete your account? This action cannot be undone.</p>

            <form action="deleteAccountHandler.php" method="post" onsubmit="return confirmDeletion();">
                <div class="password-action-buttons">
                    <button type="button" class="btn-cancel" onclick="history.back()">Cancel</button>
                    <button type="submit" class="btn-danger">Delete Account</button>
                </div>
            </form>
        </div>
    </main>

<!-- Placeholder for footer -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/footer.php'; ?>

    <script>
        function confirmDeletion() {
            return confirm("Are you absolutely sure you want to delete your account? This action is permanent.");
        }
    </script>
</body>
</html>