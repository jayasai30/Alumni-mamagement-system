<?php
session_start();
include "db_connection.php"; // Include your database connection

// Handle approval form submission
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['approve'])) {
    if (!empty($_POST['selected_alumni'])) {
        foreach ($_POST['selected_alumni'] as $id) {
            // Fetch alumni details from pending table
            $stmt = $conn->prepare("SELECT * FROM alumni_pending WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                // Insert into approved alumni table
                $insertStmt = $conn->prepare("INSERT INTO alumni (full_name, location, degree, grad_year, job_role, company_name, company_location, phone, email, password, objective, linkedin, photo) 
                                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                $insertStmt->bind_param("sssisssssssss", 
                    $row['full_name'], 
                    $row['location'], 
                    $row['degree'], 
                    $row['grad_year'], 
                    $row['job_role'], 
                    $row['company_name'], 
                    $row['company_location'], 
                    $row['phone'], 
                    $row['email'], 
                    $row['password'],  // ✅ Password is now included
                    $row['objective'], 
                    $row['linkedin'], 
                    $row['photo']
                );

                if ($insertStmt->execute()) {
                    // Delete from pending table after successful approval
                    $deleteStmt = $conn->prepare("DELETE FROM alumni_pending WHERE id = ?");
                    $deleteStmt->bind_param("i", $id);
                    $deleteStmt->execute();
                } else {
                    echo "<script>alert('Error in approving alumni: " . $insertStmt->error . "');</script>";
                }
            }
        }
        echo "<script>alert('Selected alumni approved successfully!'); window.location='approve_alumni.php';</script>";
    } else {
        echo "<script>alert('No alumni selected for approval.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approve Alumni</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        .photo-container {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ddd;
        }
        .photo-container img {
            width: 80%;  
            height: 80%;
            object-fit: cover;
            object-position: top center;  
            border-radius: 50%;
        }
        .btn {
            padding: 8px 15px;
            margin-top: 10px;
            border: none;
            cursor: pointer;
        }
        .btn-approve {
            background-color: #28a745;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Pending Alumni Approval</h2>
        <form method="post">
            <table>
                <tr>
                    <th>Select</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Degree</th>
                    <th>Graduation Year</th>
                    <th>Job Role</th>
                    <th>Company</th>
                    <th>Phone</th>
                    <th>Email</th>
                </tr>
                <?php
                // Fetch pending alumni
                $result = $conn->query("SELECT * FROM alumni_pending");
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td><input type='checkbox' name='selected_alumni[]' value='{$row['id']}'></td>
                                <td>
                                    <div class='photo-container'>
                                        <a href='{$row['photo']}' target='_blank'>
                                            <img src='{$row['photo']}' alt='Profile Photo'>
                                        </a>
                                    </div>
                                </td>
                                <td>{$row['full_name']}</td>
                                <td>{$row['location']}</td>
                                <td>{$row['degree']}</td>
                                <td>{$row['grad_year']}</td>
                                <td>{$row['job_role']}</td>
                                <td>{$row['company_name']}</td>
                                <td>{$row['phone']}</td>
                                <td>{$row['email']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='10'>No pending alumni found.</td></tr>";
                }
                ?>
            </table>
            <button type="submit" name="approve" class="btn btn-approve">Approve Selected</button>
        </form>
    </div>
</body>
</html>
