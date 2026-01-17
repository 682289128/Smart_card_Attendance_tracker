<?php
include 'database.php';
session_start();



$student_id = $_SESSION['student_id'];
$today = date('Y-m-d');
$day_name = date('l'); // e.g., Monday, Tuesday

// Fetch student_id using student_accounts_id
$query_student = "SELECT id, class_id FROM students WHERE student_accounts_id = ?";
$stmt = $connection->prepare($query_student);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result_student = $stmt->get_result();

if ($result_student->num_rows === 0) {
    echo json_encode(["error" => "Student not found"]);
    exit;
}

$student_data = $result_student->fetch_assoc();
$student_id = $student_data['id'];
$class_id = $student_data['class_id'];


// Fetch today's schedule for the student
$query_schedule = "
    SELECT schedules.time, schedules.subject_id, subjects.subject_name AS subject_name
    FROM schedules
    JOIN subjects ON schedules.subject_id = subjects.id
    WHERE schedules.day = ? AND schedules.class_id = ?";
$stmt = $connection->prepare($query_schedule);
$stmt->bind_param("ss", $day_name, $class_id);
$stmt->execute();
$result_schedule = $stmt->get_result();

$schedule_data = [];
while ($row = $result_schedule->fetch_assoc()) {
    $subject_id = $row['subject_id'];

    // Fetch attendance records for each subject
    $query_attendance = "
        SELECT 
            SUM(CASE WHEN status IN ('present', 'late') THEN 1 ELSE 0 END) AS attended,
            COUNT(*) AS total
        FROM attendance
        WHERE student_id = ? AND subject_id = ?";
    $stmt_attendance = $connection->prepare($query_attendance);
    $stmt_attendance->bind_param("ss", $student_id, $subject_id);
    $stmt_attendance->execute();
    $result_attendance = $stmt_attendance->get_result()->fetch_assoc();

    $attended = $result_attendance['attended'] ?? 0;
    $total = $result_attendance['total'] ?? 0;
    $percentage = ($total > 0) ? round(($attended / $total) * 100, 2) : 0;

    // Determine status color
    $status_color = 'red';
    if ($percentage >= 75) {
        $status_color = 'green';
    } elseif ($percentage >= 50) {
        $status_color = 'rgb(0, 119, 255)';
    } elseif ($percentage >= 30) {
        $status_color = '#ffeb3b';
    }

    $schedule_data[] = [
        "time" => $row['time'],
        "subject_name" => $row['subject_name'],
        "attended" => $attended,
        "total" => $total,
        "percentage" => $percentage,
        "status_color" => $status_color
    ];
}

// Return data as JSON
echo json_encode($schedule_data);
?>