
<?php
session_start();
include 'database.php';

// Get student account ID from session
$student_account_id = $_SESSION['student_id'];

// Fetch student ID
$query = "SELECT id FROM students WHERE student_accounts_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $student_account_id);
$stmt->execute();
$result = $stmt->get_result();
$student_data = $result->fetch_assoc();
$student_id = $student_data['id'];

// Fetch today's card scans
$query = "SELECT attendance_date, attendance_time FROM attendance 
          WHERE student_id = ? AND status IN ('present', 'late') AND attendance_date = CURDATE() 
          ORDER BY attendance_time DESC";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$response = [];
while ($row = $result->fetch_assoc()) {
    $response[] = [
        'attendance_date' => $row['attendance_date'],
        'attendance_time' => $row['attendance_time']
    ];
}

// Return JSON response
echo json_encode($response);
?>




