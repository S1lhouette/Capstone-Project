<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');  

$userID = isset($_SESSION['userID']) ? intval($_SESSION['userID']) : 0;

$email = '';

if ($userID > 0) {
    $stmt = $dbConn->prepare("SELECT email FROM users WHERE userID = ?");
    $stmt->bind_param("s", $userID);
    $stmt->execute();
    $stmt->bind_result($email);
    $stmt->fetch();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoLah!</title>
    <link href="/Capstone/Main/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .form-container {
        margin-top: 180px;
        margin-bottom: 50px;
        max-width: 50%;
    }

    @media (max-width: 1030px) {
        .form-container {
            max-width: 80%;
        }
    }

    @media (max-width: 700px) {
        .form-container {
            max-width: 100%;
            margin-top: 100px;
        }
    }
    </style>
</head>

<body>
    <!-- Placeholder for header -->
    <?php include '../Main/header.php'; ?> 

    <!-- Main Section -->
    <main>
        <div class="form-container">
            <h2>Forgot Password</h2>
            <form class="profile-form" action="sendResetLink.php" method="post">
                <hr class="nav-underline">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"/>
                </div>
                <div class="password-action-buttons">
                    <button type="button" class="btn-cancel" onclick="history.back()">Cancel</button>
                    <button type="submit" class="btn-request">Request Password Reset</button>

                        <?php if (isset($_GET['status'])): ?>
                        <script>
                            <?php if ($_GET['status'] === 'success'): ?>
                                alert("Reset link sent to your email!");
                            <?php elseif ($_GET['status'] === 'error'): ?>
                                alert("Failed to send reset link. Please try again.");
                            <?php elseif ($_GET['status'] === 'notfound'): ?>
                                alert("Email not found.");
                            <?php elseif ($_GET['status'] === 'empty'): ?>
                                alert("Email is required.");
                            <?php endif; ?>
                        </script>
                        <?php endif; ?>

                </div>
            </form>
        </div>
    </main>

    <!-- Placeholder for footer -->
    <?php include '../Main/footer.php'; ?>

</body>
</html>