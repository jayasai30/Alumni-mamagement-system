<?php
session_start();
$conn = new mysqli("localhost", "root", "", "alumnidb");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Fetch all users initially
$query = "SELECT id, full_name, email FROM alumni ORDER BY full_name ASC";
$result = $conn->query($query);
$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
            color: #007bff;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        #userResults {
            margin-top: 20px;
        }
        .user {
            padding: 10px;
            background-color: #f1f1f1;
            margin: 5px 0;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .user:hover {
            background-color: #e9ecef;
        }
        .user a {
            color: #007bff;
            text-decoration: none;
        }
        .user a:hover {
            text-decoration: underline;
        }
    </style>
    <script>
        function searchUsers() {
            let query = document.getElementById("searchInput").value.trim();
            let resultsDiv = document.getElementById("userResults");

            fetch("search_users_ajax.php?query=" + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    resultsDiv.innerHTML = "";
                    if (data.length === 0) {
                        resultsDiv.innerHTML = "<p>No users found</p>";
                    } else {
                        data.forEach(user => {
                            let div = document.createElement("div");
                            div.classList.add("user");
                            div.innerHTML = `<a href="chat_page.php?user_id=${user.id}"><strong>${user.full_name}</strong> (${user.email})</a>`;
                            resultsDiv.appendChild(div);
                        });
                    }
                })
                .catch(error => console.error("Error:", error));
        }
    </script>
</head>
<body>
    <h2>Search Users</h2>
    <div class="container">
        <input type="text" id="searchInput" placeholder="Search users..." onkeyup="searchUsers()">
        <div id="userResults">
            <?php foreach ($users as $user): ?>
                <div class="user">
                    <a href="private_chat.php?user_id=<?= $user['id'] ?>"><strong><?= htmlspecialchars($user['full_name']) ?></strong> (<?= htmlspecialchars($user['email']) ?>)</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
