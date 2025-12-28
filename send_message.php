<?php
include "db_connect.php";
include "send_mails.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $alumni_name = mysqli_real_escape_string($conn, $_POST['alumni_name']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Store message in database
    $sql = "INSERT INTO group_chat (alumni_name, message) VALUES ('$alumni_name', '$message')";
    if (mysqli_query($conn, $sql)) {
        
        // Fetch all valid alumni emails
        $query = "SELECT email FROM alumni WHERE email IS NOT NULL AND email != ''";  
        $result = mysqli_query($conn, $query);
        $validEmails = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $receiverEmail = trim($row['email']); 
            
            // Validate email format
            if (filter_var($receiverEmail, FILTER_VALIDATE_EMAIL)) {
                $validEmails[] = $receiverEmail;
            }
        }

        // Check if valid emails exist before sending
        if (!empty($validEmails)) {
            sendEmailNotification($validEmails, $alumni_name, $message);
        } else {
            echo "No valid email addresses found.";
        }

        header("Location: group_chat.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

function sendEmailNotification($emailList, $alumni_name, $message) {
    foreach ($emailList as $receiverEmail) {
        sendEmail($receiverEmail, "New Message from $alumni_name", "$alumni_name sent a new message: $message");
    }
}
?>
