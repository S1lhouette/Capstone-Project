<?php
require 'conn.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';

$email = $_POST['email'] ?? '';

if (empty($email)) {
    header("Location: changePassword.php?status=empty");
    exit;
}

$stmt = $dbConn->prepare("SELECT userID FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $token = bin2hex(random_bytes(32));
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

    $insertStmt = $dbConn->prepare("INSERT INTO passwordReset (email, token, expiresAt) VALUES (?, ?, ?)");
    $insertStmt->bind_param("sss", $email, $token, $expires);
    $insertStmt->execute();

    $reset_link = "http://localhost/Capstone/Main/resetPassword.php?token=$token";

    $mail = new PHPMailer(true);

    try {
        $mail->SMTPDebug = SMTP::DEBUG_OFF;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'golahhhhh@gmail.com';
        $mail->Password   = 'qtyh zdnf dfmr tbcw';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        $mail->setFrom('noreply@golah.com', 'Go Lah!');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Reset your password';
        $mail->Body    = "Click <a href='$reset_link'>here</a> to reset your password. This link will expire in 1 hour.";
        $mail->AltBody = "Visit this link to reset your password: $reset_link";

        $mail->send();
        header("Location: forgotPassword.php?status=success");
    } catch (Exception $e) {
        header("Location: forgotPassword.php?status=error");
    }
} else {
    header("Location: forgotPassword.php?status=notfound");
}
exit;
?>
