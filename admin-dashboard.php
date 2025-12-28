<?php
session_start();

// Admin Credentials
$admin_username = "pkr";
$admin_password = "alumni";

// Check if the admin is already logged in
if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if ($username === $admin_username && $password === $admin_password) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $error = "Invalid Admin Credentials!";
        }
    }
}

// Redirect to login form if not authenticated
if (!isset($_SESSION['admin_logged_in'])) {
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login</title>
        <style>
            body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
            form { display: inline-block; padding: 20px; border: 1px solid #ccc; border-radius: 10px; background-color: #f9f9f9; }
            input { padding: 10px; margin: 5px; width: 200px; }
            button { padding: 10px 20px; background-color: #007bff; color: white; border: none; cursor: pointer; }
            button:hover { background-color: #0056b3; }
        </style>
    </head>
    <body>
        <h2>Admin Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Admin Name" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
        <?php if (isset($error)) { echo "<p style='color: red;'>$error</p>"; } ?>
    </body>
    </html>
<?php
    exit();
}

// Database Connection
$conn = new mysqli("localhost", "root", "", "alumnidb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Alumni Data
$sql = "SELECT * FROM alumni";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #007bff; color: white; }
        .photo { width: 50px; height: 50px; border-radius: 50%; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .logout { float: right; padding: 10px; background: red; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>

    <button class="logout" onclick="logout()">Logout</button>
    <h2>Admin Dashboard - Alumni Data</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Location</th>
            <th>Degree</th>
            <th>Graduation Year</th>
            <th>Status</th>
            <th>Job Role</th>
            <th>Company Name</th>
            <th>Company Location</th>
            <th>Institution Name</th>
            <th>Course Name</th>
            <th>Completion Year</th>
            <th>Other Specify</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Objective</th>
            <th>LinkedIn</th>
            <th>Photo</th>
            <th>Created At</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['location']; ?></td>
                <td><?php echo $row['degree']; ?></td>
                <td><?php echo $row['grad_year']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo !empty($row['job_role']) ? $row['job_role'] : "-"; ?></td>
                <td><?php echo !empty($row['company_name']) ? $row['company_name'] : "-"; ?></td>
                <td><?php echo !empty($row['company_location']) ? $row['company_location'] : "-"; ?></td>
                <td><?php echo !empty($row['institution_name']) ? $row['institution_name'] : "-"; ?></td>
                <td><?php echo !empty($row['course_name']) ? $row['course_name'] : "-"; ?></td>
                <td><?php echo !empty($row['completion_year']) ? $row['completion_year'] : "-"; ?></td>
                <td><?php echo !empty($row['other_specify']) ? $row['other_specify'] : "-"; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><a href="mailto:<?php echo $row['email']; ?>"><?php echo $row['email']; ?></a></td>
                <td><?php echo !empty($row['objective']) ? $row['objective'] : "-"; ?></td>
                <td>
                    <?php if (!empty($row['linkedin'])): ?>
                        <a href="<?php echo $row['linkedin']; ?>" target="_blank">LinkedIn</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!empty($row['photo'])): ?>
                        <img src="<?php echo $row['photo']; ?>" alt="Profile Photo" class="photo">
                    <?php else: ?>
                        No Photo
                    <?php endif; ?>
                </td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
        <?php endwhile; ?>

    </table>

    <script>
        function logout() {
            if (confirm("Are you sure you want to log out?")) {
                window.location.href = "logout.php";
            }
        }
    </script>

</body>
</html>

<?php $conn->close(); ?>
