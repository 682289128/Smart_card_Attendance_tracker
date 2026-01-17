
<?php
include 'database.php';
session_start();


$student_account_id = $_SESSION['student_id'];

// Fetch the student ID from the students table
$query_student = "SELECT id FROM students WHERE student_accounts_id = ?";
$stmt = $connection->prepare($query_student);
$stmt->bind_param("s", $student_account_id);
$stmt->execute();
$result_student = $stmt->get_result();

if ($result_student->num_rows > 0) {
    $row_student = $result_student->fetch_assoc();
    $student_id = $row_student['id'];

    $date = date('Y-m-d'); // Today's date passed from frontend

    // Fetch attendance records for the student
    $query_attendance = "
        SELECT 
            attendance.attendance_time, 
            attendance.status, 
            subjects.subject_name AS subject_name, 
            classes.class_name AS class_name 
        FROM attendance 
        JOIN subjects ON attendance.subject_id = subjects.id 
        JOIN classes ON attendance.class_id = classes.id 
        WHERE attendance.student_id = ? AND DATE(attendance.attendance_date) = CURDATE()";
    $stmt = $connection->prepare($query_attendance);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result_attendance = $stmt->get_result();

    $attendance_data = [];
    while ($row = $result_attendance->fetch_assoc()) {
        $attendance_data[] = [
            "time" => date("h:i A", strtotime($row['attendance_time'])),
            "subject_name" => $row['subject_name'],
            "class_name" => $row['class_name'],
            "status" => $row['status']
        ];
    }

    echo json_encode($attendance_data);
} else {
    echo json_encode(["error" => "Student not found"]);
}
?>