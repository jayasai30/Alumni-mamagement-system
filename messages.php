<?php
session_start();
include "db_connection.php"; // Database connection

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - PKR Alumni</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('i2.JFIF') no-repeat center center/cover;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: white;
            text-align: center;
            padding-top: 80px;
        }

        .header {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 0;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: white;
            z-index: 1000;
        }

        .container {
            background: rgba(0, 0, 0, 0.7);
            padding: 20px;
            border-radius: 10px;
            backdrop-filter: blur(5px);
            width: 90%;
            max-width: 400px;
            text-align: center;
            margin-top: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        .msg-btn {
            display: block;
            width: 100%;
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }

        .private-btn {
            background-color: #007bff;
        }

        .private-btn:hover {
            background-color: #0056b3;
        }

        .group-btn {
            background-color: #28a745;
        }

        .group-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

    <div class="header">
        PKR ARTS COLLEGE FOR WOMEN
    </div>

    <div class="container">
        <h2>Messages</h2>
        <button class="msg-btn private-btn" onclick="window.location.href='private_chat_reply.php'">Private Message</button>
        <button class="msg-btn group-btn" onclick="window.location.href='group_chat_reply.php'">Group Message</button>
    </div>

</body>
</html>
