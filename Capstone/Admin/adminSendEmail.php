<?php
// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';
require '../PHPMailer/Exception.php';

header('Content-Type: application/json'); // Set header for JSON response

// Retrieve data from POST request
$email = $_POST['email'] ?? '';
$body = $_POST['body'] ?? '';
$subject = $_POST['subject'] ?? '';
$username = $_POST['username'] ?? '';

// Check if email is provided
if (empty($email)) {
    echo "Email is required.";
    exit;
}

// Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
        // Server settings
        $mail->SMTPDebug = SMTP::DEBUG_OFF;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'golahhhhh@gmail.com'; // Your Gmail
        $mail->Password   = 'qtyh zdnf dfmr tbcw'; // App password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Optional: Allow self-signed certs for localhost
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        // Recipients
        $mail->setFrom('golahhhhh@gmail.com', 'Go Lah!');
        $mail->addAddress($email);

    // Content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = nl2br($body); // Convert newlines to <br> for HTML email

    $mail->send();
    echo json_encode(['status' => 'success']);
} catch (Exception $e) {
   echo json_encode(['status' => 'error', 'message' => "Mailer Error: {$mail->ErrorInfo}"]);
}
?>
