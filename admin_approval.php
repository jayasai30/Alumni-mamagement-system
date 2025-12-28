<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "alumnidb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Approve a rating (set approved = 1)
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("UPDATE ratings SET approved = 1 WHERE id = $id");
    header("Location: admin_approval.php"); // Redirect back to approve page
    exit();
}

// Fetch only pending reviews (approved = 0)
$result = $conn->query("SELECT * FROM ratings WHERE approved = 0 ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Reviews</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .review-box {
            background: #fafafa;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            text-align: left;
        }
        .approve-btn {
            display: inline-block;
            padding: 8px 12px;
            background: green;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 5px;
        }
        .approve-btn:hover {
            background: darkgreen;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Pending Reviews</h2>
        
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="review-box">
                    <p><strong><?= htmlspecialchars($row['name']) ?></strong> (<?= htmlspecialchars($row['email']) ?>): <?= htmlspecialchars($row['review']) ?> (<?= $row['rating'] ?>★)</p>
                    <a class="approve-btn" href="admin_approval.php?id=<?= $row['id'] ?>">Approve ✅</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No pending reviews.</p>
        <?php endif; ?>

    </div>

</body>
</html>
