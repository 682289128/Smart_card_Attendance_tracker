

<?php
session_start();
include 'database.php';

$student_account_id = $_SESSION['student_id'];

$query = "SELECT c.id, c.created_at, c.status, c.response, c.category 
          FROM complaints c
          WHERE c.student_id = (SELECT id FROM students WHERE student_accounts_id = ?)
          ORDER BY c.created_at DESC";

$stmt = $connection->prepare($query);
$stmt->bind_param("i", $student_account_id);
$stmt->execute();
$result = $stmt->get_result();

$complaints = [];
while ($row = $result->fetch_assoc()) {
    $complaints[] = $row;
}

echo json_encode($complaints);
$stmt->close();
$connection->close();
?>