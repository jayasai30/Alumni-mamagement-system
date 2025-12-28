<?php
session_start();
$conn = new mysqli("localhost", "root", "", "alumnidb");

if ($conn->connect_error) {
    die(json_encode(["error" => "Database connection failed: " . $conn->connect_error]));
}

$search = isset($_GET['query']) ? trim($_GET['query']) : "";

if ($search === "") {
    $query = "SELECT id, full_name, email FROM alumni ORDER BY full_name ASC";
} else {
    $query = "SELECT id, full_name, email FROM alumni WHERE full_name LIKE ? ORDER BY full_name ASC";
}

$stmt = $conn->prepare($query);
if ($search !== "") {
    $searchParam = "%$search%";
    $stmt->bind_param("s", $searchParam);
}
$stmt->execute();
$result = $stmt->get_result();

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode($users);
?>
