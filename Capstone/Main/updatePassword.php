<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST['token'] ?? '';
    $newPassword = $_POST['new-password'] ?? '';
    $confirmPassword = $_POST['confirm-new-password'] ?? '';

    // Validate password match
    if ($newPassword !== $confirmPassword) {
        echo "<script>alert('Passwords do not match.'); window.location.href='reset_password.php?token=" . htmlspecialchars($token) . "';</script>";
        exit();
    }

    // Hash the new password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Validate token and get email
    $stmt = $dbConn->prepare("SELECT email FROM passwordreset WHERE token = ? AND expiresAt >= NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($email);
        $stmt->fetch();
        $stmt->close();

        // Update password in users table
        $stmt = $dbConn->prepare("UPDATE users SET passwordHash = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashedPassword, $email);
        $stmt->execute();
        $stmt->close();

        // Delete used token
        $stmt = $dbConn->prepare("DELETE FROM passwordreset WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Your password has been reset successfully!'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Invalid or expired reset token.'); window.location.href='forgetPassword.php';</script>";
    }

    $dbConn->close();
}
?>
