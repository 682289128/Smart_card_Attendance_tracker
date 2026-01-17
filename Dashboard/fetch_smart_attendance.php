<?php
require 'database.php'; // Ensure you have a connection file
session_start();

$user_id = $_SESSION['teacher_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    // Delete attendance record
    $delete_id = $_POST['delete_id'];
    $delete_query = "DELETE FROM attendance WHERE id = ? AND user_id = ?";
    $stmt = $connection->prepare($delete_query);
    $stmt->bind_param("ii", $delete_id, $user_id);
    
    if ($stmt->execute()) {
        echo "Attendance record deleted successfully.";
    } else {
        echo "Failed to delete attendance record.";
    }
    exit; // Stop execution after delete operation
}

// Get today's date
$current_date = date("Y-m-d");

// Fetch today's attendance records with student, class, and subject details
$query = "SELECT 
            a.id AS attendance_id,
            s.profile_picture,
            s.full_name AS student_name,
            c.class_name,
            sub.subject_name,
            a.attendance_time AS start_time,
            a.final_scan AS end_time,
            a.status
          FROM attendance a
          JOIN students s ON a.student_id = s.id
          JOIN classes c ON a.class_id = c.id
          JOIN subjects sub ON a.subject_id = sub.id
          WHERE DATE(a.attendance_date) = ? AND a.user_id = ? 
          ORDER BY a.attendance_time DESC"; // Newest records first

$stmt = $connection->prepare($query);
$stmt->bind_param("si", $current_date, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$attendance_records = [];

while ($row = $result->fetch_assoc()) {
    $attendance_records[] = $row;
}

// Return JSON response
echo json_encode($attendance_records);
?>