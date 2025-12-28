<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "alumnidb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all alumni grouped by field of study
$sql = "SELECT id, full_name, degree, COALESCE(job_role, 'Not Working') AS job_role, email, phone, photo, grad_year, status, company_name, objective FROM alumni ORDER BY degree";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

// Organize data by degree
$alumniData = [];
while ($row = $result->fetch_assoc()) {
    $alumniData[$row['degree']][] = $row;
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni List - PKR College</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #F8F9FA; color: #222; margin: 0; padding: 20px; }
        .header { background: linear-gradient(90deg, #003366, #00509E); color: white; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; text-transform: uppercase; border-radius: 8px; }
        h2 { color: #002244; margin-top: 30px; border-bottom: 3px solid #B8860B; padding-bottom: 5px; text-transform: uppercase; font-size: 22px; }
        .search-box { margin: 20px 0; text-align: center; }
        input[type="text"] { padding: 10px; width: 50%; font-size: 16px; border: 1px solid #B8860B; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; background: white; color: #222; margin-top: 20px; border-radius: 10px; overflow: hidden; }
        th, td { border: 1px solid #B8860B; padding: 12px; text-align: left; }
        th { background: #003366; color: white; }
        td { background: #FFF8E1; }
        .profile-pic { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
        .remove-btn { background: red; color: white; padding: 5px 10px; border: none; cursor: pointer; border-radius: 5px; }
        .remove-btn:hover { background: darkred; }
        .email-link { color: #0056b3; text-decoration: none; font-weight: bold; }
        .email-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="header">PKR ARTS COLLEGE FOR WOMEN - Alumni List</div>

    <div class="search-box">
        <input type="text" id="search" placeholder="Search Alumni..." onkeyup="searchAlumni()">
    </div>

    <?php if (!empty($alumniData)) : ?>
        <?php foreach ($alumniData as $degree => $alumni) : ?>
            <h2><?php echo htmlspecialchars($degree); ?></h2>
            <div id="<?php echo str_replace(' ', '_', $degree); ?>">
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Degree</th>
                            <th>Graduation Year</th>
                            <th>Status</th>
                            <th>Job Role</th>
                            <th>Company</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Objective</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alumni as $person) : ?>
                            <tr class="alumni-row">
                                <td><img src="<?php echo htmlspecialchars($person['photo']); ?>" alt="Profile Picture" class="profile-pic"></td>
                                <td><?php echo htmlspecialchars($person['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($person['degree']); ?></td>
                                <td><?php echo htmlspecialchars($person['grad_year']); ?></td>
                                <td><?php echo htmlspecialchars($person['status']); ?></td>
                                <td><?php echo htmlspecialchars($person['job_role']) ?: 'Not Working'; ?></td>
                                <td><?php echo htmlspecialchars($person['company_name']) ?: '-'; ?></td>
                                <td><?php echo htmlspecialchars($person['phone']); ?></td>
                                <td><a href="mailto:<?php echo htmlspecialchars($person['email']); ?>" class="email-link"><?php echo htmlspecialchars($person['email']); ?></a></td>
                                <td><?php echo htmlspecialchars($person['objective']) ?: '-'; ?></td>
                                <td><button class="remove-btn" onclick="removeAlumni(<?php echo $person['id']; ?>)">Remove</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p style="text-align:center; font-size:18px; font-weight:bold; color:#D32F2F;">No alumni data available.</p>
    <?php endif; ?>

    <script>
        function searchAlumni() {
            let input = document.getElementById('search').value.toLowerCase();
            let rows = document.getElementsByClassName('alumni-row');

            for (let row of rows) {
                let text = row.innerText.toLowerCase();
                if (text.includes(input)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        }

        function removeAlumni(id) {
            if (confirm("Are you sure you want to remove this alumni?")) {
                let formData = new FormData();
                formData.append("id", id);

                fetch("remove_alumni.php", {
                    method: "POST",
                    body: formData
                }).then(response => response.text()).then(data => {
                    if (data === "success") {
                        alert("Alumni removed successfully.");
                        location.reload();
                    } else {
                        alert("Failed to remove alumni.");
                    }
                }).catch(error => console.error("Error:", error));
            }
        }
    </script>
</body>
</html>
