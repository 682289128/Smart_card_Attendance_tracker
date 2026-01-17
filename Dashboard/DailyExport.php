

<?php
session_start();
include 'database.php'; // Ensure this file connects to MySQL using PDO or MySQLi

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'fetch_classes') {
        fetchClasses();
    } elseif ($_POST['action'] == 'fetch_subjects') {
        fetchSubjects();
    } elseif ($_POST['action'] == 'fetch_attendance') {
        fetchAttendance();
    }
}

function fetchClasses() {
    global $connection;
    $userId = $_SESSION['teacher_id'];
    
    $stmt = $connection->prepare("SELECT id, class_name FROM classes WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $classes = [];
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row;
    }
    echo json_encode($classes);
}

function fetchSubjects() {
    global $connection;
    $classId = $_POST['class_id'];
    
    $stmt = $connection->prepare("SELECT id, subject_name, description FROM subjects WHERE class_id = ?");
    $stmt->bind_param("i", $classId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $subjects = [];
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
    echo json_encode($subjects);
}

function fetchAttendance() {
    global $connection;
    $classId = $_POST['class_id'];
    $subjectId = $_POST['subject_id']; // Fetch subject ID instead of name
    $date = $_POST['date'];

    $stmt = $connection->prepare("
        SELECT a.student_id, a.attendance_time, a.final_scan, a.status, 
               s.full_name, s.profile_picture
        FROM attendance a
        JOIN students s ON a.student_id = s.id
        WHERE a.class_id = ? AND a.subject_id = ? AND DATE(a.attendance_date) = ?
    ");
    $stmt->bind_param("iis", $classId, $subjectId, $date);
    $stmt->execute();
    $result = $stmt->get_result();

    $attendanceRecords = [];
    while ($row = $result->fetch_assoc()) {
        $attendanceRecords[] = $row;
    }
    echo json_encode($attendanceRecords);
}?>