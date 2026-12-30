<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';

$mail = new PHPMailer(true);

$mail->SMTPDebug = 2;

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'golahhhhh@gmail.com';
    $mail->Password   = 'qtyh zdnf dfmr tbcw'; // use Gmail App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Optional (if you're having SSL issues)
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ];

    $mail->setFrom('golahhhhh@gmail.com', 'Go Lah!');
    $mail->addAddress('thongyutung@gmail.com', 'Test User'); // Change this to your email

    $mail->isHTML(true);
    $mail->Subject = 'Test Email from Go Lah!';
    $mail->Body    = '<h3>Hello!</h3><p>This is a test email from Go Lah! application.</p>';
    $mail->AltBody = 'This is a test email from Go Lah! application.';

    $mail->send();
    echo '✅ Email sent successfully.';
} catch (Exception $e) {
    echo "❌ Email could not be sent. Error: {$mail->ErrorInfo}";
}
