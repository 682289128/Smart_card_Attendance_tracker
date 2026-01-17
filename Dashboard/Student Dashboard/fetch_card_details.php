<?php
// Ensure error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'database.php'; // Your DB connection file
session_start();

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$student_account_id = $_SESSION['student_id'];

$query = "SELECT student_card_id, student_card_assigned_at FROM students WHERE student_accounts_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $student_account_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Format timestamp
    $formattedDate = $row['student_card_assigned_at'] ? date("F j, Y", strtotime($row['student_card_assigned_at'])) : 'Not Registered';

    echo json_encode([
        'student_card_id' => $row['student_card_id'] ?: 'Not Assigned',
        'student_card_assigned_at' => $formattedDate
    ]);
} else {
    echo json_encode(['error' => 'No data found']);
}

$stmt->close();
$connection->close();
?>