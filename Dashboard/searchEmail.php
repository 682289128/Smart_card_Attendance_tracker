<?php
session_start();
include('database.php'); // Assuming this file connects to MySQL

header("Content-Type: application/json"); // Ensure response is JSON

// Check if teacher ID is set in session
if (!isset($_SESSION['teacher_id'])) {
    echo json_encode(["error" => "Teacher not logged in"]);
    exit;
}

$teacherId = $_SESSION['teacher_id'];
$query = isset($_GET['q']) ? trim($_GET['q']) : '';

// Check if query is empty
if ($query === '') {
    echo json_encode([]); // Return empty array if no search term is provided
    exit;
}

// Prepare SQL query to fetch students registered by this teacher where email starts with the input
$stmt = $connection->prepare("SELECT full_name, email, profile_picture FROM students WHERE email LIKE ? AND user_id = ? ORDER BY email ASC");
$searchTerm = "%" .$query . "%"; // Ensures search starts with input
$stmt->bind_param('si', $searchTerm, $teacherId);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

if (empty($students)) {
    echo json_encode(["message" => "Student not found"]); // Send a clear message for empty results
} else {
    echo json_encode($students);
}

$stmt->close();
$connection->close();
?>
