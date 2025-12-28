<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "alumnidb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all alumni grouped by field of study
$sql = "SELECT full_name, degree, COALESCE(job_role, 'Not Working') AS job_role, email, phone, photo, grad_year, status, company_name, objective FROM alumni ORDER BY degree";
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
        body {
            font-family: 'Arial', sans-serif;
            background-color: #F8F9FA;
            color: #222;
            margin: 0;
            padding: 20px;
        }
        .header {
            background: linear-gradient(90deg, #003366, #00509E);
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
        h2 {
            color: #002244;
            margin-top: 30px;
            border-bottom: 3px solid #B8860B;
            padding-bottom: 5px;
            text-transform: uppercase;
            font-size: 22px;
        }
        .print-btn {
            background: #B8860B;
            color: white;
            padding: 8px 15px;
            border: none;
            cursor: pointer;
            float: right;
            margin-bottom: 10px;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s ease-in-out;
        }
        .print-btn:hover {
            background: #8B6508;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            color: #222;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            border: 1px solid #B8860B;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #003366;
            color: white;
        }
        td {
            background: #FFF8E1;
        }
        .clear {
            clear: both;
        }
        .profile-pic {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #003366;
            transition: 0.3s ease-in-out;
        }
        .profile-pic:hover {
            transform: scale(1.1);
            border-color: #B8860B;
        }
        .email-link {
            color: #0056b3;
            text-decoration: none;
            font-weight: bold;
        }
        .email-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">PKR ARTS COLLEGE FOR WOMEN - Alumni List</div>
    
    <?php if (!empty($alumniData)) : ?>
        <?php foreach ($alumniData as $degree => $alumni) : ?>
            <h2><?php echo htmlspecialchars($degree); ?></h2>
            <button class="print-btn" onclick="printSection('<?php echo str_replace(' ', '_', $degree); ?>')">Print</button>
            <div class="clear"></div>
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alumni as $person) : ?>
                            <tr>
                                <td>
                                    <a href="<?php echo htmlspecialchars($person['photo']); ?>" target="_blank">
                                        <img src="<?php echo htmlspecialchars($person['photo']); ?>" alt="Profile Picture" class="profile-pic">
                                    </a>
                                </td>
                                <td><?php echo htmlspecialchars($person['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($person['degree']); ?></td>
                                <td><?php echo htmlspecialchars($person['grad_year']); ?></td>
                                <td><?php echo htmlspecialchars($person['status']); ?></td>
                                <td><?php echo htmlspecialchars($person['job_role']) ?: 'Not Working'; ?></td>
                                <td><?php echo htmlspecialchars($person['company_name']) ?: '-'; ?></td>
                                <td><?php echo htmlspecialchars($person['phone']); ?></td>
                                <td><a href="mailto:<?php echo htmlspecialchars($person['email']); ?>" class="email-link"><?php echo htmlspecialchars($person['email']); ?></a></td>
                                <td><?php echo htmlspecialchars($person['objective']) ?: '-'; ?></td>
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
        function printSection(id) {
            var printContents = document.getElementById(id).innerHTML;
            var newWin = window.open("", "", "width=900,height=700");
            newWin.document.write(`<!DOCTYPE html>
                <html lang="en">
                <head>
                    <title>Alumni List</title>
                    <style>
                        body { font-family: Arial, sans-serif; background-color: white; color: #222; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid #B8860B; padding: 12px; text-align: left; }
                        th { background: #003366; color: white; }
                        td { background: #FFF8E1; }
                        .profile-pic { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #003366; }
                    </style>
                </head>
                <body>
                    <h1 style="text-align:center;">Alumni List - ${id.replace('_', ' ')}</h1>
                    ${printContents}
                </body>
                </html>`);
            newWin.document.close();
            newWin.focus();
            newWin.print();
            newWin.close();
        }
    </script>
</body>
</html>
