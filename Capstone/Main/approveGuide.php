<?php
require 'db_connection.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;

$id = $_GET['id']; // ID of the guide to approve

// Approve guide
$conn->query("UPDATE users SET is_approved = 1 WHERE id = $id");

// Get their email
$res = $conn->query("SELECT email FROM users WHERE id = $id");
$row = $res->fetch_assoc();
$guide_email = $row['email'];

// Send email
$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'golahhhhh@gmail.com';
$mail->Password = 'qtyh zdnf dfmr tbcw';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;

$mail->setFrom('noreply@yourdomain.com', 'Go Lah!');
$mail->addAddress($guide_email);
$mail->isHTML(true);
$mail->Subject = 'You have been approved as a Tour Guide!';
$mail->Body = "Congratulations! You have been approved as a tour guide. <a href='http://localhost/yourproject/login.php'>Login here</a>";

if ($mail->send()) {
    echo "Tour guide approved and notified.";
} else {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
?>
