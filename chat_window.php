<?php
session_start();
include "db_connect.php"; // Include database connection file

// Fetch all registered alumni
$alumniQuery = "SELECT id, full_name, email FROM alumni";
$alumniResult = mysqli_query($conn, $alumniQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Window | PKR Alumni</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9; /* Light grey background */
            color: #333; /* Dark grey text */
            margin: 0;
            padding: 0;
        }
        .container {
            display: flex;
            height: 100vh;
        }

        /* === Alumni List Section === */
        .alumni-list {
            width: 30%;
            padding: 20px;
            background-color: #1f2937; /* Dark grey background */
            color: white;
            border-right: 2px solid #374151;
        }
        .alumni-list h3 {
            text-align: center;
            margin-bottom: 15px;
            font-size: 20px;
        }
        .search-box {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #9ca3af;
            background-color: #374151;
            color: white;
        }
        .search-box::placeholder {
            color: #d1d5db;
        }
        .alumni-list ul {
            list-style-type: none;
            padding: 0;
        }
        .alumni-list li {
            margin: 8px 0;
            padding: 10px;
            background-color: #374151;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: background 0.3s;
        }
        .alumni-list a {
            text-decoration: none;
            color: white;
            font-weight: bold;
            display: block;
        }
        .alumni-list li:hover {
            background-color: #4b5563;
        }

        /* === Chat Box Section === */
        .chat-box {
            width: 70%;
            padding: 20px;
            background-color: #f9fafb; /* Light background */
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .message-box {
            width: 90%;
            height: 400px;
            background-color: white;
            color: black;
            border-radius: 10px;
            overflow-y: auto;
            padding: 15px;
            border: 1px solid #ddd;
            display: flex;
            flex-direction: column;
        }

        /* === Message Formatting (Sender & Receiver) === */
        .message {
            max-width: 70%;
            padding: 10px 15px;
            margin: 8px 0;
            border-radius: 10px;
            font-size: 14px;
        }
        .sender {
            background-color: #2563EB; /* Blue */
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

        /* === Message Input Box === */
        .input-box {
            width: 90%;
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            background-color: white;
            border-radius: 5px;
            padding: 8px;
            border: 1px solid #ddd;
        }
        .input-box input {
            width: 80%;
            padding: 8px;
            border: none;
            outline: none;
            font-size: 14px;
        }
        .input-box button {
            padding: 10px 15px;
            background-color: #2563EB;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .input-box button:hover {
            background-color: #1E40AF;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?> <!-- ✅ Header included -->

    <div class="container">
        <!-- Left Side: Alumni List -->
        <div class="alumni-list">
            <h3>Alumni List</h3>
            <input type="text" class="search-box" id="searchInput" placeholder="Search Alumni...">
            <ul id="alumniList">
                <?php while ($alumni = mysqli_fetch_assoc($alumniResult)) { ?>
                    <li>
                        <a href="?receiver_id=<?php echo $alumni['id']; ?>&receiver_email=<?php echo $alumni['email']; ?>">
                            <?php echo htmlspecialchars($alumni['full_name']); ?>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>

        <!-- Right Side: Chat Window -->
        <div class="chat-box">
            <?php
            if (isset($_GET['receiver_id'])) {
                $receiver_id = $_GET['receiver_id'];
                $receiver_email = $_GET['receiver_email'];
                $_SESSION['receiver_id'] = $receiver_id;
                $_SESSION['receiver_email'] = $receiver_email;

                // Fetch messages between logged-in user and selected alumni
                $chatQuery = "SELECT * FROM messages WHERE 
                              (sender_id = '{$_SESSION['user_id']}' AND receiver_id = '$receiver_id') 
                              OR (sender_id = '$receiver_id' AND receiver_id = '{$_SESSION['user_id']}') 
                              ORDER BY timestamp ASC";
                $chatResult = mysqli_query($conn, $chatQuery);
            ?>
                <h3>Chat with <?php echo htmlspecialchars($receiver_email); ?></h3>
                <div class="message-box">
                    <?php while ($chat = mysqli_fetch_assoc($chatResult)) { ?>
                        <div class="message <?php echo ($chat['sender_id'] == $_SESSION['user_id']) ? 'sender' : 'receiver'; ?>">
                            <b><?php echo ($chat['sender_id'] == $_SESSION['user_id']) ? 'You' : 'Alumni'; ?>:</b>
                            <?php echo htmlspecialchars($chat['message']); ?>
                        </div>
                    <?php } ?>
                </div>

                <!-- Message Input Box -->
                <form method="POST" action="email_notify.php" class="input-box">
                    <input type="hidden" name="receiver_id" value="<?php echo $receiver_id; ?>">
                    <input type="hidden" name="receiver_email" value="<?php echo $receiver_email; ?>">
                    <input type="text" name="message" placeholder="Type your message..." required>
                    <button type="submit">Send</button>
                </form>
            <?php } else { ?>
                <h3>Select an alumni to chat</h3>
            <?php } ?>
        </div>
    </div>

    <script>
        // Live Search for Alumni List
        document.getElementById("searchInput").addEventListener("keyup", function() {
            let filter = this.value.toLowerCase();
            let listItems = document.querySelectorAll("#alumniList li");

            listItems.forEach(item => {
                let text = item.textContent.toLowerCase();
                item.style.display = text.includes(filter) ? "" : "none";
            });
        });
    </script>
</body>
</html>
