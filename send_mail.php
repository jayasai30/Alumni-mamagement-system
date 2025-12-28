<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // PHPMailer must be installed

// Brevo SMTP Settings
$smtpHost = "smtp-relay.brevo.com";
$smtpPort = 587;
$smtpUser = "85e00f001@smtp-brevo.com"; // Updated Brevo login
$smtpPass = "UCyRgHQVndOASZ6x"; // Updated SMTP password

// Get receiver email (ensure this is being sent)
$receiverEmail = $_POST['receiver_email'] ?? null;

if (!$receiverEmail) {
    die("Receiver email not found.");
}

// Email Content
$subject = "New Message from PKR Alumni";
$message = "You have received a new message on the PKR Alumni Platform. Check it now!";

// Initialize PHPMailer
$mail = new PHPMailer(true);

try {
    // SMTP settings
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUser;
    $mail->Password = $smtpPass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $smtpPort;

    // Sender & Recipient
    $mail->setFrom("pkrartscollegefforwomen@gmail.com", "PKR Alumni"); // Ensure this email is verified in Brevo
    $mail->addAddress($receiverEmail); // Dynamically sending to the receiver email

    // Email Content
    $mail->Subject = $subject;
    $mail->Body = $message;

    // Send Mail
    if ($mail->send()) {
        echo "Email sent successfully to $receiverEmail!";
    } else {
        echo "Email failed: " . $mail->ErrorInfo;
    }
} catch (Exception $e) {
    echo "Email Error: {$mail->ErrorInfo}";
}
?>
