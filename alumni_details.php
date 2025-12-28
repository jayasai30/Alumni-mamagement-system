<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "alumnidb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get Alumni ID from URL
$alumni_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($alumni_id === 0) {
    die("Invalid request.");
}

// Fetch alumni details
$sql = "SELECT * FROM alumni WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $alumni_id);
$stmt->execute();
$result = $stmt->get_result();
$alumni = $result->fetch_assoc();

if (!$alumni) {
    die("Alumni not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($alumni['full_name']); ?> - Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('i2.JFIF') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            height: 100vh;
            color: white;
            text-align: center;
        }

        .header {
            font-size: 24px;
            font-weight: bold;
            background: rgba(0, 0, 102, 0.8);
            color: white;
            padding: 15px;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
        }
.profile {
    background: rgba(255, 255, 255, 0.2);
    padding: 20px;
    border-radius: 10px;
    backdrop-filter: blur(5px);
    width: 90%;
    max-width: 600px;
    text-align: center;
    margin-top: 80px;
}

.profile img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover; /* Ensures the image fills the circle */
    object-position: center top; /* Adjusts focus to the upper part of the image */
    margin-bottom: 10px;
    border: 3px solid white;
}

        .back-btn {
            background: yellow;
            color: black;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
            display: inline-block;
        }

        .back-btn:hover {
            background: orange;
        }
    </style>
</head>
<body>

    <div class="header">
        PKR Arts College for Women - Alumni Profile
     <center>
            <h6>Re-Accredited with 'A' Grade By NAAC | 4th place in state level | MBA, MCA Programmes - AICTE Approved</h6>
        </center>

    </div>

    <div class="profile">
        <a href="<?php echo htmlspecialchars($alumni['photo']); ?>" target="_blank">
            <img src="<?php echo htmlspecialchars($alumni['photo']); ?>" alt="Profile Picture">
        </a>

        <h2><?php echo htmlspecialchars($alumni['full_name']); ?></h2>

        <?php if (!empty($alumni['location'])): ?>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($alumni['location']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['degree'])): ?>
            <p><strong>Degree:</strong> <?php echo htmlspecialchars($alumni['degree']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['grad_year'])): ?>
            <p><strong>Graduation Year:</strong> <?php echo htmlspecialchars($alumni['grad_year']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['status'])): ?>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($alumni['status']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['job_role'])): ?>
            <p><strong>Job Role:</strong> <?php echo htmlspecialchars($alumni['job_role']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['company_name'])): ?>
            <p><strong>Company:</strong> <?php echo htmlspecialchars($alumni['company_name']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['company_location'])): ?>
            <p><strong>Company Location:</strong> <?php echo htmlspecialchars($alumni['company_location']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['institution_name'])): ?>
            <p><strong>Institution:</strong> <?php echo htmlspecialchars($alumni['institution_name']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['course_name'])): ?>
            <p><strong>Course Name:</strong> <?php echo htmlspecialchars($alumni['course_name']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['completion_year'])): ?>
            <p><strong>Course Completion Year:</strong> <?php echo htmlspecialchars($alumni['completion_year']); ?></p>
        <?php endif; ?>

      <?php if (!empty($alumni['email'])): ?>
    <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($alumni['email']); ?>" style="color: white;">
        <?php echo htmlspecialchars($alumni['email']); ?>
    </a></p>
<?php endif; ?>


        <?php if (!empty($alumni['phone'])): ?>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($alumni['phone']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['objective'])): ?>
            <p><strong>Objective:</strong> <?php echo htmlspecialchars($alumni['objective']); ?></p>
        <?php endif; ?>

        <?php if (!empty($alumni['linkedin'])): ?>
            <p><strong>LinkedIn:</strong> <a href="<?php echo htmlspecialchars($alumni['linkedin']); ?>" target="_blank">View Profile</a></p>
        <?php endif; ?>

        <a href="alumni.php" class="back-btn">🔙 Back to Alumni List</a>
    </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
