<?php
session_start();
include "db_connection.php"; // Database connection

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch Private Messages (Latest 10)
$msg_query = "SELECT m.id, m.sender_id, a.full_name, m.message, m.timestamp
              FROM messages m 
              LEFT JOIN alumni a ON m.sender_id = a.id 
              WHERE m.receiver_id = ? 
              ORDER BY m.timestamp DESC 
              LIMIT 10";
$msg_stmt = $conn->prepare($msg_query);
$msg_stmt->bind_param("i", $user_id);
$msg_stmt->execute();
$messages = $msg_stmt->get_result();

// Fetch Group Messages (Latest 10)
$group_query = "SELECT alumni_name, message, created_at 
                FROM group_chat 
                ORDER BY created_at DESC 
                LIMIT 10";
$group_result = $conn->query($group_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            text-align: center;
        }
        .container {
            display: flex;
            justify-content: space-around;
            margin: 20px auto;
            max-width: 80%;
        }
        .message-box {
            width: 45%;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            max-height: 400px;
        }
        .message {
            background: rgba(0, 123, 255, 0.1);
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 8px;
            text-align: left;
        }
        .message strong {
            color: #007bff;
        }
        .timestamp {
            display: block;
            font-size: 12px;
            color: gray;
            text-align: right;
        }
        h3 {
            background: #007bff;
            color: white;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        .view-btn {
            display: block;
            width: 100%;
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
            text-decoration: none;
        }
        .view-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<h1>PKR ARTS COLLEGE FOR WOMEN</h1>
        <h2>Re-Accredited with 'A' Grade By NAAC | 4th place in state level | MBA,MCA Programmes -AICTE Approved</h2>

<h2>📩 Messages</h2>

<div class="container">
    <!-- Private Messages Section -->
    <div class="message-box">
        <h3>Private Messages</h3>
        <?php while ($msg = $messages->fetch_assoc()): ?>
            <div class="message">
                <strong><?php echo htmlspecialchars($msg['full_name']); ?>:</strong> 
                <?php echo htmlspecialchars($msg['message']); ?>
                <span class="timestamp"><?php echo date("d M, h:i A", strtotime($msg['timestamp'])); ?></span>
            </div>
        <?php endwhile; ?>
        <a href="chat_window.php" class="view-btn">View All Private Messages</a>
    </div>

    <!-- Group Messages Section -->
    <div class="message-box">
        <h3>Group Messages</h3>
        <?php while ($grp = $group_result->fetch_assoc()): ?>
            <div class="message">
                <strong><?php echo htmlspecialchars($grp['alumni_name']); ?>:</strong> 
                <?php echo htmlspecialchars($grp['message']); ?>
                <span class="timestamp"><?php echo date("d M, h:i A", strtotime($grp['created_at'])); ?></span>
            </div>
        <?php endwhile; ?>
        <a href="group_chat.php" class="view-btn">Join Group Chat</a>
    </div>
</div>

</body>
</html>
