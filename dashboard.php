<?php
session_start();
include "db_connection.php"; // Database connection

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$sql = "SELECT full_name, email, job_role, company_name, phone, location, degree, objective, photo FROM alumni WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Function to display "Not Provided" for empty fields
function displayField($value) {
    return !empty($value) ? htmlspecialchars($value) : "<span style='color: gray;'>Not Provided</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PKR Alumni</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            background: #1e1e2e;
            color: white;
            min-height: 100vh;
        }
        .sidebar {
            width: 220px;
            background: #151528;
            padding: 20px;
            position: fixed;
            height: 100%;
        }
        .sidebar h2 {
            color: #00aaff;
            text-align: center;
            margin-bottom: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            text-decoration: none;
            margin: 5px 0;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background: #00aaff;
        }
        .content {
            margin-left: 240px;
            flex: 1;
            padding: 20px;
        }
        .profile-card {
            background: #222233;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            max-width: 400px;
            margin: auto;
        }
        .profile-card img {
  	width: 120px;
   	height: 120px;
    	border-radius: 50%;
    	object-fit: cover;
    	object-position: top; /* Adjusts to show the upper part (face) */
    	border: 3px solid white;
	}
        .profile-card p {
            margin: 10px 0;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            margin: 5px;
            background: #00aaff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background: #0088cc;
        }
        .chat-box {
            background: #2c2c3e;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .chat-box h3 {
            margin-bottom: 10px;
            color: #00aaff;
        }
        .message {
            padding: 10px;
            background: #3b3b50;
            border-radius: 5px;
            margin: 5px 0;
        }
	.user-icon {
   	 color: white;
    	filter: invert(1); /* Makes black images white */
	}

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>PKR Alumni</h2>
        <a href="index.html">🏠 Home</a>
        <a href="alumni.php">👩‍💻Alumni Page</a>
        <a href="dash_message.php">📩 Messages</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="profile-card">
            <h2>Welcome, <?php echo displayField($user['full_name']); ?>!</h2>
            <?php if (!empty($user['photo'])): ?>
                <img src="<?php echo htmlspecialchars($user['photo']); ?>" alt="Profile Photo">
            <?php else: ?>
                <p><span style="color: gray;">No Profile Photo</span></p>
            <?php endif; ?>

            <p><strong>Email:</strong> <?php echo displayField($user['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo displayField($user['phone']); ?></p>
            <p><strong>Location:</strong> <?php echo displayField($user['location']); ?></p>
            <p><strong>Degree:</strong> <?php echo displayField($user['degree']); ?></p>
            <p><strong>Job Role:</strong> <?php echo displayField($user['job_role']); ?></p>
            <p><strong>Company:</strong> <?php echo displayField($user['company_name']); ?></p>
            <p><strong>Objective:</strong> <?php echo displayField($user['objective']); ?></p>

            <a href="edit_profile.php" class="btn">Edit Profile</a>
            <a href="login.html" class="btn">Logout</a>
        </div>

        
</body>
</html>
