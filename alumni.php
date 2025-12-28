<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "alumnidb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the search term (if any)
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

// Prepare SQL query securely
$sql = "SELECT id, full_name, 
        CASE 
            WHEN job_role IS NULL OR job_role = '' THEN 'Unemployed' 
            ELSE job_role 
        END AS job_role 
        FROM alumni 
        WHERE full_name LIKE ? 
        LIMIT 10";

$stmt = $conn->prepare($sql);
$searchParam = "%$searchTerm%";
$stmt->bind_param("s", $searchParam);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PKR Arts College for Women - Registered Alumni</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('i2.JFIF') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            position: relative;
        }

        .container {
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 10px;
            backdrop-filter: blur(5px);
            width: 90%;
            max-width: 800px;
            text-align: center;
            margin-top: 80px;
        }

        h1 {
            font-family: 'Arial', sans-serif;
            color: #fff;
            font-weight: bold;
            font-size: 48px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.6);
            margin-bottom: 20px;
        }

        h2 {
            color: white;
            margin-bottom: 15px;
        }

        .search-box {
            margin-bottom: 15px;
        }

        .search-box input {
            padding: 8px;
            width: 70%;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .search-box button {
            padding: 8px;
            border: none;
            background-color: #007bff;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }

        .search-box button:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border-radius: 5px;
            overflow: hidden;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid white;
        }

        th {
            background: rgba(255, 255, 255, 0.3);
        }

        td a {
            color: yellow;
            text-decoration: none;
            font-weight: bold;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .full-list-btn {
            margin-top: 15px;
            padding: 10px;
            background-color: #007bff;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .full-list-btn:hover {
            background-color: #0056b3;
        }

        .bottom-buttons {
            position: absolute;
            bottom: 20px;
            left: 20px;
            display: flex;
            gap: 10px;
        }

        .bottom-buttons button {
            padding: 10px;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 50px;
            height: 50px;
        }

        .chat-btn {
            background-color: rgba(255, 255, 255, 0.3);
        }

        .chat-btn:hover {
            background-color: rgba(255, 255, 255, 0.5);
        }

        .dashboard-btn {
            background-color: rgba(255, 255, 255, 0.4);
        }

        .dashboard-btn:hover {
            background-color: rgba(255, 255, 255, 0.6);
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>PKR Arts College for Women</h1>
        <h2>Registered Alumni</h2>

        <form class="search-box" method="GET" action="">
            <input type="text" name="search" placeholder="Search Alumni..." value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button type="submit">Search</button>
        </form>

        <table>
            <tr>
                <th>S. No</th>
                <th>Name</th>
                <th>Job Role</th>
                <th>Profile</th>
            </tr>
            <?php
            $serialNo = 1;
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$serialNo}</td>
                            <td>" . htmlspecialchars($row['full_name']) . "</td>
                            <td>" . htmlspecialchars($row['job_role']) . "</td>
                            <td><a href='alumni_details.php?id=" . htmlspecialchars($row['id']) . "'>View Profile</a></td>
                          </tr>";
                    $serialNo++;
                }
            } else {
                echo "<tr><td colspan='4'>No alumni found.</td></tr>";
            }
            ?>
        </table>

        <button class="full-list-btn" onclick="window.location.href='alumni_list.php'">View Full Alumni List</button>
    </div>

    <div class="bottom-buttons">
        <button class="chat-btn" onclick="window.location.href='chat.php'">💬chat</button>
        <button class="dashboard-btn" onclick="window.location.href='dashboard.php'">📊Dashboard</button>
    </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
