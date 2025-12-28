<?php
session_start();
$conn = new mysqli("localhost", "root", "", "alumnidb");

// Check if the connection failed
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$sql = "SELECT full_name, email, phone, location, degree, job_role, company_name, objective, photo FROM alumni WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];
    $degree = $_POST['degree'];
    $job_role = $_POST['job_role'];
    $company_name = $_POST['company_name'];
    $objective = $_POST['objective'];

    // Handle profile photo upload
    if (!empty($_FILES["photo"]["name"])) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $photo = $upload_dir . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], $photo);
    } else {
        $photo = $user['photo']; // Keep the old photo if no new one is uploaded
    }

    // Update user profile
    $update_sql = "UPDATE alumni SET full_name=?, email=?, phone=?, location=?, degree=?, job_role=?, company_name=?, objective=?, photo=? WHERE id=?";
    $stmt = $conn->prepare($update_sql);

    if (!$stmt) {
        die("Error preparing update statement: " . $conn->error);
    }

    $stmt->bind_param("sssssssssi", $full_name, $email, $phone, $location, $degree, $job_role, $company_name, $objective, $photo, $user_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Profile updated successfully!');
                window.location.href='dashboard.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Error updating profile: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('i2.JFIF') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color: white;
        }
        
        .container {
            background: rgba(0, 0, 0, 0.7);
            padding: 20px;
            border-radius: 10px;
            backdrop-filter: blur(5px);
            width: 90%;
            max-width: 500px;
            text-align: left;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border-radius: 5px;
            border: none;
            font-size: 16px;
        }

        .submit-btn {
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .submit-btn:hover {
            background-color: #45a049;
        }

        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            margin-bottom: 10px;
        }

        .success {
            color: green;
            text-align: center;
        }

        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2 style="text-align: center;">Edit Your Profile</h2>

        <!-- Display Success/Error Messages -->
        <?php if (isset($success_message)) { echo "<p class='success'>$success_message</p>"; } ?>
        <?php if (isset($error_message)) { echo "<p class='error'>$error_message</p>"; } ?>
        
        <!-- Profile Photo Preview -->
        <?php if (!empty($user['photo'])): ?>
            <img src="<?php echo htmlspecialchars($user['photo']); ?>" alt="Profile Photo" class="profile-photo">
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">

            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">

            <label for="location">Location:</label>
            <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($user['location']); ?>">

            <label for="degree">Degree Completed:</label>
            <input type="text" id="degree" name="degree" value="<?php echo htmlspecialchars($user['degree']); ?>">

            <label for="job_role">Job Role:</label>
            <input type="text" id="job_role" name="job_role" value="<?php echo htmlspecialchars($user['job_role']); ?>">

            <label for="company_name">Company Name:</label>
            <input type="text" id="company_name" name="company_name" value="<?php echo htmlspecialchars($user['company_name']); ?>">

            <label for="objective">Objective:</label>
            <textarea id="objective" name="objective"><?php echo htmlspecialchars($user['objective']); ?></textarea>
            
            <label for="photo">Upload New Photo:</label>
            <input type="file" id="photo" name="photo" accept="image/*">
            
            <button type="submit" class="submit-btn">Update Profile</button>
        </form>
    </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
