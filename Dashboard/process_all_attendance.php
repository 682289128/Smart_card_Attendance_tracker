<?php
// Include your database connection file
include 'database.php';
session_start();;
$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $classId = $_POST['class_id'];
    $subjectId = $_POST['subject_id'];
    $attendanceDate = $_POST['attendance_date'];
    $time = date('H:i:s'); // Get the current time

    // Validate inputs
    if (empty($status) || empty($classId) || empty($subjectId) || empty($attendanceDate)) {
        echo "All fields are required!";
        exit;
    }

    // Retrieve students in the selected class
    $query = "SELECT id FROM students WHERE class_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $classId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Insert attendance for each student
    $insertQuery = "INSERT INTO attendance (user_id, student_id, subject_id, class_id, status, attendance_date, attendance_time) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $insertStmt = $connection->prepare($insertQuery);

    
    while ($student = $result->fetch_assoc()) {
        $insertStmt->bind_param(
            'iiissss',
            $user_id,
            $student['id'],
            $subjectId,
            $classId,
            $status,
            $attendanceDate,
            $time
        );
        $insertStmt->execute();
    }

    echo "All students are marked as $status successfully!";
    $stmt->close();
    $insertStmt->close();
    $connection->close();
}
?>