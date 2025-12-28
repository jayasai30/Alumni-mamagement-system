<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Options | PKR Alumni</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
	     background-image: url('i4.JPEG'); /* Replace with your image path */
  	     background-size: cover; /* Ensures the image covers the whole page */
    	     background-position: center; /* Centers the image */
             background-repeat: no-repeat; /* Prevents repeating */
             height: 100vh; /* Ensures full height coverage */                                     	     font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
        }
        /* Header Styling */
        .header {
            background: #003366;
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 22px;
            font-weight: bold;
        }
        /* Container */
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h2 {
            color: #003366;
            margin-bottom: 20px;
            font-size: 24px;
            text-transform: uppercase;
        }
        .chat-option {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            background: #ffffff;
            border: 2px solid #003366;
            border-radius: 8px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }
        .chat-option:hover {
            background: #003366;
            color: white;
        }
        .chat-option h3 {
            margin: 0;
            font-size: 18px;
        }
        .chat-option p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #555;
        }
        .chat-option:hover p {
            color: white;
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>  <!-- ✅ This will bring in the header file -->
    
    <div class="container">
        <h2>Chat Options</h2>

        <div class="chat-option" onclick="window.location.href='chat_window.php'">
            <div>
                <h3>Private Chat</h3>
                <p>Connect one-on-one with alumni & students</p>
            </div>
        </div>

        <div class="chat-option" onclick="window.location.href='group_chat.php'">
            <div>
                <h3>Group Chat</h3>
                <p>Engage in discussions with multiple members</p>
            </div>
        </div>
    </div>

</body>
</html>
