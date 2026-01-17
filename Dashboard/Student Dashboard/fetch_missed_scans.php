
<?php
session_start();
require 'database.php'; // Include your database connection

// Assume student ID is stored in session
if (!isset($_SESSION['student_id'])) {
    echo json_encode([]); // No student logged in
    exit();
}

// Step 1: Get student ID from session
$student_account_id = $_SESSION['student_id'];

// Step 2: Fetch student_id from students table
$query = "SELECT id FROM students WHERE student_accounts_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $student_account_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([]); // Student not found
    exit();
}

$row = $result->fetch_assoc();
$student_id = $row['id'];

// Step 3: Fetch missed scans (absent records) from attendance table
$today_date = date("Y-m-d"); // Get today's date

$query = "SELECT subject_id, attendance_date FROM attendance 
          WHERE student_id = ? AND status = 'absent' AND attendance_date = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("is", $student_id, $today_date);
$stmt->execute();
$result = $stmt->get_result();

$missed_scans = [];
while ($row = $result->fetch_assoc()) {
    $missed_scans[] = [
        "subject_id" => $row['subject_id'],
        "date" => $row['attendance_date']
    ];
}

// Step 4: Get subject names from subjects table
foreach ($missed_scans as &$scan) {
    $query = "SELECT subject_name FROM subjects WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $scan['subject_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $subject = $result->fetch_assoc();
    
    $scan['subject'] = $subject['subject_name'];
}

// Step 5: Return data as JSON
echo json_encode($missed_scans);
?>
