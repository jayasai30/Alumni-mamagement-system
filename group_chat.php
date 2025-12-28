<?php
include "db_connect.php"; 

// Fetch messages from the database
$sql = "SELECT * FROM group_chat ORDER BY created_at ASC"; // Oldest messages first
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Group Chat | PKR</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color:#e0e0e5; /* Light grey */
            margin: 0;
            padding: 0;
        }
        .container {
            width: 60%;
            margin: 40px auto;
            background: white;
            padding: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            color: #1f2937; /* Dark grey */
            margin-bottom: 10px;
        }

        /* === Chat Box Styling === */
        .chat-box {
            height: 400px;
            overflow-y: auto;
            border: 1px solid #ddd;
            padding: 15px;
            background: #f9fafb;
            border-radius: 5px;
            display: flex;
            flex-direction: column;
        }
        .message {
            max-width: 70%;
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 10px;
            font-size: 14px;
        }
        .sender {
            background-color: #3B82F6; /* Softer Blue */
            color: white;
            align-self: flex-end;
            text-align: right;
        }
        .receiver {
            background-color: #e5e7eb; /* Grey */
            color: black;
            align-self: flex-start;
            text-align: left;
        }
        .message small {
            display: block;
            font-size: 10px;
            color: #666;
            margin-top: 3px;
        }

        /* === Input & Button Styling === */
        .chat-form {
            margin-top: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .chat-input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .send-btn {
            background: #3B82F6; /* Same Soft Blue */
            color: white;
            border: none;
            padding: 12px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .send-btn:hover {
            background: #2563EB;
        }
    </style>
</head>
<body>
	<?php include 'header.php'; ?> <!-- ✅ Header included -->

    <div class="container">
        <h2>📢 Alumni Group Chat</h2>
        <div class="chat-box" id="chatBox">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="message <?php echo ($row['alumni_name'] == $_SESSION['user_name']) ? 'sender' : 'receiver'; ?>">
                    <strong><?php echo htmlspecialchars($row['alumni_name']); ?>:</strong> 
                    <?php echo htmlspecialchars($row['message']); ?>
                    <small><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></small>
                </div>
            <?php } ?>
        </div>

        <!-- Chat Form -->
        <form action="send_message.php" method="POST" class="chat-form">
            <input type="text" name="alumni_name" placeholder="Enter your name" required class="chat-input">
            <textarea name="message" class="chat-input" placeholder="Type your message..." required></textarea>
            <button type="submit" class="send-btn">Send</button>
        </form>
    </div>

    <script>
        // Auto-scroll to latest message
        var chatBox = document.getElementById("chatBox");
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>
</body>
</html>
