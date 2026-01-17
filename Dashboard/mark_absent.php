<?php
require 'database.php';
session_start();
header('Content-Type: application/json');
$teacher_id = $_SESSION['teacher_id'];
$current_day = date('l');
$current_time = date('H:i:s');

$response = [
    "absence_marking" => "",
    "countdown_message" => ""
];

// Fetch ongoing courses (start time within 5 mins before and 1h30m after current time)
$query = "SELECT class_id, subject_id, time, duration 
          FROM schedules 
          WHERE day = ? 
          AND TIME_TO_SEC(TIMEDIFF(?, time)) BETWEEN -300 AND 5400";
$stmt = $connection->prepare($query);
$stmt->bind_param("ss", $current_day, $current_time);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $class_id = $row['class_id'];
    $subject_id = $row['subject_id'];
    $class_start_time = $row['time'];
    $class_duration = $row['duration']; // Duration from database (in minutes)
    
    // Calculate class end time using duration
    $class_end_time = date('H:i:s', strtotime("$class_start_time + $class_duration minutes"));
    $final_scan_time = date('H:i:s', strtotime("$class_start_time + $class_duration minutes + 15 minutes"));
    $last_25_percent_start = date('H:i:s', strtotime("$class_start_time + " . (0.75 * $class_duration) . " minutes"));

    // Check if at least one student has scanned
    $check_attendance = "SELECT COUNT(*) as count FROM attendance WHERE class_id = ? AND subject_id = ? AND DATE(attendance_date) = CURDATE()";
    $stmt_check = $connection->prepare($check_attendance);
    $stmt_check->bind_param("ii", $class_id, $subject_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    $attendance_count = $result_check->fetch_assoc()['count'];

    if ($attendance_count > 0 && $current_time >= $class_end_time) {
        // Fetch students who have NOT scanned
        $student_query = "SELECT id FROM students WHERE class_id = ? AND id NOT IN 
                          (SELECT student_id FROM attendance WHERE class_id = ? AND subject_id = ? AND DATE(attendance_date) = CURDATE())";
        $stmt_students = $connection->prepare($student_query);
        $stmt_students->bind_param("iii", $class_id, $class_id, $subject_id);
        $stmt_students->execute();
        $students = $stmt_students->get_result();

        while ($student = $students->fetch_assoc()) {
            $student_id = $student['id'];

            // Mark absent
            $insert_absent = "INSERT INTO attendance (student_id, class_id, subject_id, attendance_time, final_scan, status, user_id, attendance_date) 
                              VALUES (?, ?, ?, ?, ?, 'absent', ?, CURDATE())";
            $stmt_insert = $connection->prepare($insert_absent);
            $stmt_insert->bind_param("iiissi", $student_id, $class_id, $subject_id, $class_start_time, $class_end_time, $teacher_id);
            $stmt_insert->execute();
            $response["absence_marking"] .= "❌ Marked absent: Student ID $student_id (Did not scan)<br>";
        }
    }

    // Show countdown message when 25% of class time is left
    if ($current_time >= $class_start_time && $current_time <= $class_end_time) {
        $time_left = strtotime($class_end_time) - strtotime($current_time);
        $minutes_left = floor($time_left / 60);
        $response["countdown_message"] = "⏳ <br> Time left: <strong>$minutes_left minutes</strong>";
    }
}

echo json_encode($response);
exit;
?>
