<?php
include 'database.php';
session_start();

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    echo json_encode(["error" => "Unauthorized access"]);
    exit;
}

$student_account_id = $_SESSION['student_id'];

// Fetch student_id from the students table
$query = "SELECT id FROM students WHERE student_accounts_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $student_account_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    echo json_encode(["error" => "Student not found"]);
    exit;
}

$student_id = $row['id'];

// Fetch attendance records
$query = "
    SELECT 
        a.subject_id, 
        a.attendance_date, 
        a.attendance_time, 
        a.final_scan, 
        a.status, 
        s.subject_name, 
        s.description AS teacher_name
    FROM attendance a
    JOIN subjects s ON a.subject_id = s.id
    WHERE a.student_id = ?
    ORDER BY a.attendance_date DESC
";

$stmt = $connection->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$attendanceData = [];
while ($row = $result->fetch_assoc()) {
    $attendanceData[] = $row;
}

echo json_encode($attendanceData);
$stmt->close();
?>
