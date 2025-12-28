<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; 

function sendEmail($receiverEmail, $subject, $message) {
    $smtpHost = "smtp-relay.brevo.com";
    $smtpPort = 587;
    $smtpUser = "8277df002@smtp-brevo.com"; 
    $smtpPass = "Uvr7T6JGd91EtMhw"; 

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $smtpHost;
        $mail->SMTPAuth = true;
        $mail->Username = $smtpUser;
        $mail->Password = $smtpPass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $smtpPort;

        $mail->setFrom("sjaisai08@gmail.com", "PKR Alumni");
        $mail->addAddress($receiverEmail);

        $mail->Subject = $subject;
        $mail->Body = $message;

        $mail->send();
    } catch (Exception $e) {
        error_log("Email sending failed: {$mail->ErrorInfo}");
    }
}
?>
