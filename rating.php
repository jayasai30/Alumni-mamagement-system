<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "alumnidb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = ""; // Variable to store success or error message

// Handle Rating Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $rating = intval($_POST['rating']);
    $review = $conn->real_escape_string($_POST['review']);

    // Validate Inputs
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<p class='error'>Invalid Email</p>";
    } elseif ($rating < 1 || $rating > 5) {
        $message = "<p class='error'>Invalid Rating</p>";
    } else {
        $sql = "INSERT INTO ratings (name, email, rating, review, approved) VALUES ('$name', '$email', '$rating', '$review', 0)";
        if ($conn->query($sql) === TRUE) {
            $message = "<p class='success'>Rating submitted successfully! Awaiting approval.</p>";
        } else {
            $message = "<p class='error'>Error: " . $conn->error . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background: #e0e0e0;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #f8f8f8;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .stars {
            display: flex;
            justify-content: center;
            margin: 10px 0;
        }
        .star {
            font-size: 30px;
            cursor: pointer;
            color: #bbb;
            transition: color 0.3s;
        }
        .star:hover, .selected {
            color: gold;
        }
        .review-box {
            margin-top: 20px;
            padding: 10px;
            background: #ffffff;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            text-align: left;
        }
        .review-box strong {
            color: #333;
        }
        .approved {
            color: green;
            font-weight: bold;
        }
        .pending {
            color: orange;
            font-weight: bold;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
            font-weight: bold;
        }
    </style>
    <script>
        function setRating(value) {
            document.getElementById('rating').value = value;
            let stars = document.querySelectorAll('.star');
            stars.forEach((star, index) => {
                star.classList.toggle('selected', index < value);
            });
        }
    </script>
</head>
<body>

    <div class="container">
        <h2>Rate PKR College</h2>
        
        <!-- Display Success/Error Message -->
        <?php echo $message; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <div class="stars">
                <span class="star" onclick="setRating(1)">★</span>
                <span class="star" onclick="setRating(2)">★</span>
                <span class="star" onclick="setRating(3)">★</span>
                <span class="star" onclick="setRating(4)">★</span>
                <span class="star" onclick="setRating(5)">★</span>
            </div>
            <input type="hidden" name="rating" id="rating" value="0">
            <textarea name="review" placeholder="Write your review..." required></textarea>
            <button type="submit">Submit</button>
        </form>

        <h3>Previous Ratings</h3>
        <?php
       $result = $conn->query("SELECT * FROM ratings WHERE approved = 1 ORDER BY submitted_at DESC");

        while ($row = $result->fetch_assoc()) {
            $status = ($row['approved'] == 1) ? "<span class='approved'>✔ Approved</span>" : "<span class='pending'>⏳ Pending Approval</span>";
            echo "<div class='review-box'>
                    <strong>{$row['name']}</strong> ({$row['email']}) - <b>{$row['rating']}★</b>
                    <p>{$row['review']}</p>
                    <p>Status: $status</p>
                  </div>";
        }
        ?>
    </div>

</body>
</html>
