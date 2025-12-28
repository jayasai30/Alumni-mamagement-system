<?php
session_start();
include "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $sender_id = $_SESSION['user_id']; // Get sender ID from session
    $receiver_id = $_POST['receiver_id'];
    $receiver_email = $_POST['receiver_email'];
    $message = $_POST['message'];

    // Store message in database
    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $sender_id, $receiver_id, $message);
    if ($stmt->execute()) {
        // Send Email Notification
        include "send_mail.php"; 
        header("Location: chat_window.php?receiver_id=$receiver_id&receiver_email=$receiver_email");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
