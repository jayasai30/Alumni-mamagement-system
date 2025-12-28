<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['email']) || empty($_POST['password'])) {
        echo "<script>
                alert('Please fill in all fields.');
                window.location.href='login.html';
              </script>";
        exit();
    }

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $conn = new mysqli("localhost", "root", "", "alumnidb");

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Use the correct field names as per your table (full_name instead of name)
    $sql = "SELECT id, full_name, password FROM alumni WHERE email = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die("Database error: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['full_name'];
            
            header("Location: alumni.php"); // Redirect to the alumni dashboard
            exit();
        }
    }

    // If invalid, redirect back to login.html with an alert
    echo "<script>
            alert('Oops! Invalid email or password.');
            window.location.href='login.html';
          </script>";
    exit();
}
?>
