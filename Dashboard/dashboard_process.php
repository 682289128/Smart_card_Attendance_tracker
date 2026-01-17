<?php
session_start();
// Include database connection
include('database.php');

$user_id = $_SESSION['teacher_id']; // Current logged-in user ID


// Handle requests based on parameters
if (isset($_GET['class_id'])) {
    // Fetch subjects for a specific class
    $class_id = $_GET['class_id'];
    $subjectsQuery = "SELECT id, subject_name AS name FROM subjects WHERE user_id = $user_id AND class_id = $class_id";
    $subjectsResult = mysqli_query($connection, $subjectsQuery);
    $subjects = [];
    if ($subjectsResult) {
        while ($row = mysqli_fetch_assoc($subjectsResult)) {
            $subjects[] = $row;
        }
    }

    // Return subjects in JSON format
    header('Content-Type: application/json');
    echo json_encode(['subjects' => $subjects]);
} elseif (isset($_GET['fetch_stats'])) {
    // Fetch students count and attendance rate

    // Default values
    $studentsCount = 0;
    $attendanceRate = 0;

    // Fetch total number of students
    $studentsQuery = "SELECT COUNT(*) AS total_students FROM students WHERE user_id = $user_id";
    $studentsResult = mysqli_query($connection, $studentsQuery);
    if ($studentsResult && $row = mysqli_fetch_assoc($studentsResult)) {
        $studentsCount = $row['total_students'] ?? 0;
    }

    // Fetch attendance data
    $attendanceQuery = "SELECT 
                            SUM(CASE WHEN status IN ('present', 'late') THEN 1 ELSE 0 END) AS present_count,
                            SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) AS absent_count
                        FROM attendance WHERE user_id = $user_id";
    $attendanceResult = mysqli_query($connection, $attendanceQuery);
    if ($attendanceResult && $row = mysqli_fetch_assoc($attendanceResult)) {
        $presentCount = $row['present_count'] ?? 0;
        $absentCount = $row['absent_count'] ?? 0;
        $totalAttendance = $presentCount + $absentCount;

        // Calculate attendance rate
        if ($totalAttendance > 0) {
            $attendanceRate = round(($presentCount / $totalAttendance) * 100);
        }
    }

    // Return stats in JSON format
    header('Content-Type: application/json');
    echo json_encode([
        'studentsCount' => $studentsCount,
        'attendanceRate' => $attendanceRate
    ]);
} else {
    // Fetch all classes
    $classesQuery = "SELECT id, class_name AS name FROM classes WHERE user_id = $user_id";
    $classesResult = mysqli_query($connection, $classesQuery);
    $classes = [];
    if ($classesResult) {
        while ($row = mysqli_fetch_assoc($classesResult)) {
            $classes[] = $row;
        }
    }

    // Return classes in JSON format
    header('Content-Type: application/json');
    echo json_encode(['classes' => $classes]);
}
?>