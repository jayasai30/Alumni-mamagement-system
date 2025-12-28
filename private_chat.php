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
    <title>Private Chat</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        h2 {
            text-align: center;
            margin-top: 20px;
            color: #0056b3;
            font-size: 24px;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        /* Search Input */
        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
        }

        /* User List */
        #userResults {
            margin-top: 20px;
        }

        .user {
            padding: 12px;
            background-color: #f9f9f9;
            margin: 8px 0;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
        }

        .user:hover {
            background-color: #e3f2fd;
            transform: scale(1.02);
            border-color: #007bff;
        }

        .user a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            flex-grow: 1;
        }

        .user a:hover {
            text-decoration: underline;
        }

        /* Loading Animation */
        #loading {
            display: none;
            text-align: center;
            font-size: 18px;
            color: #007bff;
            margin-top: 10px;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            .container {
                width: 90%;
                padding: 15px;
            }
        }
    </style>
    <script>
        function searchUsers() {
            let query = document.getElementById("searchInput").value.trim();
            let resultsDiv = document.getElementById("userResults");
            let loading = document.getElementById("loading");

            if (query.length < 1) {
                resultsDiv.innerHTML = "<p>Start typing to search...</p>";
                return;
            }

            loading.style.display = "block"; // Show loading animation

            fetch("search_users_ajax.php?query=" + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    resultsDiv.innerHTML = "";
                    loading.style.display = "none"; // Hide loading animation

                    if (data.length === 0) {
                        resultsDiv.innerHTML = "<p>No users found</p>";
                    } else {
                        data.forEach(user => {
                            let div = document.createElement("div");
                            div.classList.add("user");
                            div.innerHTML = `<a href="chat_window.php?user_id=${user.id}">
                                                <strong>${user.full_name}</strong> (${user.email})
                                            </a>`;
                            resultsDiv.appendChild(div);
                        });
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    resultsDiv.innerHTML = "<p style='color: red;'>Error loading results</p>";
                    loading.style.display = "none";
                });
        }
    </script>
</head>
<body>
    <h2>Private Chat</h2>
    <div class="container">
        <input type="text" id="searchInput" placeholder="Search alumni by name..." onkeyup="searchUsers()">
        <div id="loading">Loading...</div>
        <div id="userResults">
            <?php foreach ($users as $user): ?>
                <div class="user">
                    <a href="chat_window.php?user_id=<?= $user['id'] ?>">
                        <strong><?= htmlspecialchars($user['full_name']) ?></strong> (<?= htmlspecialchars($user['email']) ?>)
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
