<?php
$servername = "localhost";  
$username = "root";         
$password = "";             
$dbname = "alumnidb";       

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling file upload
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["photo"]["name"]);
move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);

// Get form data
$full_name = $_POST['full_name'];
$location = $_POST['location'];
$degree = $_POST['degree'];
$grad_year = $_POST['grad_year'];
$status = $_POST['status'];
$job_role = isset($_POST['job_role']) ? $_POST['job_role'] : NULL;
$company_name = isset($_POST['company_name']) ? $_POST['company_name'] : NULL;
$company_location = isset($_POST['company_location']) ? $_POST['company_location'] : NULL;
$institution_name = isset($_POST['institution_name']) ? $_POST['institution_name'] : NULL;
$course_name = isset($_POST['course_name']) ? $_POST['course_name'] : NULL;
$completion_year = isset($_POST['completion_year']) ? $_POST['completion_year'] : NULL;
$other_specify = isset($_POST['other_specify']) ? $_POST['other_specify'] : NULL;
$phone = $_POST['phone'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$objective = isset($_POST['objective']) ? $_POST['objective'] : NULL;
$linkedin = isset($_POST['linkedin']) ? $_POST['linkedin'] : NULL;
$photo = $target_file;

// **Check if Email or Phone Number Already Exists**
$check_sql = "SELECT * FROM alumni_pending WHERE email = ? OR phone = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ss", $email, $phone);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('Email or Phone Number is already registered!'); window.location.href='signup.html';</script>";
} else {
    // **INSERT INTO `alumni_pending` TABLE**
    $sql = "INSERT INTO alumni_pending (full_name, location, degree, grad_year, status, job_role, company_name, company_location, institution_name, course_name, completion_year, other_specify, phone, email, password, objective, linkedin, photo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssssssss", $full_name, $location, $degree, $grad_year, $status, $job_role, $company_name, $company_location, $institution_name, $course_name, $completion_year, $other_specify, $phone, $email, $password, $objective, $linkedin, $photo);
    
    if ($stmt->execute()) {
        echo "<script>alert('Registration submitted for approval!'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}

$check_stmt->close();
$conn->close();
?>
