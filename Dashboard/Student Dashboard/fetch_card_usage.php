<?php
// Start session and include database connection
session_start();
include 'database.php';

// Get student account ID from session (used to fetch the student_id)
$student_account_id = $_SESSION['student_id'];

// Fetch student ID and class ID from students table
$query = "SELECT id, class_id FROM students WHERE student_accounts_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $student_account_id);
$stmt->execute();
$result = $stmt->get_result();
$student_data = $result->fetch_assoc();
$student_id = $student_data['id'];
$class_id = $student_data['class_id'];

// Fetch subjects for the student's class
$query = "SELECT id, subject_name FROM subjects WHERE class_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $class_id);
$stmt->execute();
$subjects = $stmt->get_result();

// Initialize response array
$response = [];

while ($subject = $subjects->fetch_assoc()) {
    $subject_id = $subject['id'];
    $subject_name = strlen($subject['subject_name']) > 15 ? substr($subject['subject_name'], 0, 15) . '...' : $subject['subject_name'];
    
    // Fetch attendance data for the student and subject (Total scans, Present, Absent, Late)
    $attendance_query = "SELECT 
                                COALESCE(SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END), 0) as present, 
                                COALESCE(SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END), 0) as late, 
                                COALESCE(SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END), 0) as absent
                          FROM attendance 
                          WHERE subject_id = ? AND student_id = ?";
    $attendance_stmt = $connection->prepare($attendance_query);
    $attendance_stmt->bind_param("ii", $subject_id, $student_id);
    $attendance_stmt->execute();
    $attendance_result = $attendance_stmt->get_result();
    $attendance_data = $attendance_result->fetch_assoc();

    // Assign values with null checks
    $present = $attendance_data['present'] ?? 0;
    $late = $attendance_data['late'] ?? 0;
    $absent = $attendance_data['absent'] ?? 0;
    
    // Total scan count (Only Present + Late)
    $total_scans = $present + $late;

    // Calculate attendance rate
    $total_attendance = $total_scans + $absent;
    $attendance_rate = $total_attendance > 0 ? ($total_scans / $total_attendance) * 100 : 0;

    // Determine color based on attendance rate
    $color = "#E74C3C"; // Default (Red - Critical)
    if ($attendance_rate >= 90) {
        $color = "#2ECC71"; // Green (Excellent)
    } elseif ($attendance_rate >= 75) {
        $color = "#27AE60"; // Blue-Green (Good)
    } elseif ($attendance_rate >= 50) {
        $color = "#F1C40F"; // Yellow-Orange (Average)
    } elseif ($attendance_rate >= 30) {
        $color = "#E67E22"; // Orange (Poor)
    }

    $response[] = [
        'subject_name' => $subject_name,
        'total_scans' => $total_scans,
        'present' => $present,
        'absent' => $absent,
        'late' => $late,
        'color' => $color // Include color in response
    ];
}

echo json_encode($response);
?>
