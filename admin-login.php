<?php
session_start();

// Set correct admin credentials
$correct_admin = "pkr";
$correct_password = "alumni";

// Get input from form
$admin_name = $_POST['admin_name'];
$admin_password = $_POST['admin_password'];

// Check if input matches correct credentials
if ($admin_name === $correct_admin && $admin_password === $correct_password) {
    $_SESSION['admin_logged_in'] = true;
    header("Location: adim_view.html"); // Redirect to dashboard
} else {
    header("Location: admin-login.html?error=1"); // Redirect back with error message
}
?>
