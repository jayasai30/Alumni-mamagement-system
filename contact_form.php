<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // PHPMailer must be installed

// Brevo SMTP Settings
$smtpHost = "smtp-relay.brevo.com";
$smtpPort = 587;
$smtpUser = "85e00f001@smtp-brevo.com"; // Updated Brevo login
$smtpPass = "UCyRgHQVndOASZ6x"; // Updated SMTP password

// Check if form data is received
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? 'No Name';
    $receiverEmail = $_POST['receiver_email'] ?? null;
    $messageContent = $_POST['message'] ?? 'No Message';

    if (!$receiverEmail) {
        echo "<script>alert('Error: Receiver email is missing.'); window.history.back();</script>";
        exit;
    }

    // Email Content
    $subject = "New Contact Form Message from $name";
    $message = "You have received a message from $name.\n\n";
    $message .= "Email: $receiverEmail\n";
    $message .= "Message:\n$messageContent";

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
        $mail->addAddress("pkrartscollegefforwomen@gmail.com"); // Recipient

        // Email Content
        $mail->Subject = $subject;
        $mail->Body = $message;

        // Send Mail
        if ($mail->send()) {
            echo "<script>alert('Email sent successfully!'); window.location.href='contact.html';</script>";
        } else {
            echo "<script>alert('Email failed: " . $mail->ErrorInfo . "'); window.history.back();</script>";
        }
    } catch (Exception $e) {
        echo "<script>alert('Email Error: {$mail->ErrorInfo}'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.history.back();</script>";
}
?>
