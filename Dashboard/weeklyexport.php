

<?php
session_start();
include 'database.php';

// Check if teacher_id is set in session
if (!isset($_SESSION['teacher_id'])) {
    echo json_encode(["error" => "Unauthorized access"]);
    exit;
}

$teacher_id = $_SESSION['teacher_id'];
$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : 0;
$weekStart = isset($_GET['week_start']) ? $_GET['week_start'] : '';
$weekEnd = isset($_GET['week_end']) ? $_GET['week_end'] : '';

$response = ['classes' => [], 'students' => [], 'subjects' => [], 'attendance' => []];

// Fetch classes assigned to the teacher
$sql_classes = "SELECT id, class_name FROM classes WHERE user_id = ?";
$stmt = $connection->prepare($sql_classes);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result_classes = $stmt->get_result();

while ($row = $result_classes->fetch_assoc()) {
    $response['classes'][] = $row;
}

if ($class_id && $weekStart && $weekEnd) {
    // Fetch students
    $sql_students = "SELECT id, full_name FROM students WHERE class_id = ?";
    $stmt = $connection->prepare($sql_students);
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $result_students = $stmt->get_result();

    while ($row = $result_students->fetch_assoc()) {
        $response['students'][] = [
            'id' => $row['id'],
            'full_name' => $row['full_name'],
            'attendance' => [],
            'weekly_rate' => 0
        ];
    }

    // Fetch subjects for each weekday
    $sql_subjects = "SELECT s.id AS subject_id, s.subject_name, sch.day 
                     FROM schedules sch
                     JOIN subjects s ON sch.subject_id = s.id
                     WHERE sch.class_id = ?";
    $stmt = $connection->prepare($sql_subjects);
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $result_subjects = $stmt->get_result();

    while ($row = $result_subjects->fetch_assoc()) {
        $response['subjects'][$row['day']][] = $row;
    }

    // Fetch attendance for the selected week
    $sql_attendance = "SELECT a.student_id, a.subject_id, sch.day, a.status 
                       FROM attendance a
                       JOIN schedules sch ON a.subject_id = sch.subject_id AND a.class_id = sch.class_id
                       WHERE a.class_id = ? 
                       AND a.attendance_date BETWEEN ? AND ?";
    $stmt = $connection->prepare($sql_attendance);
    $stmt->bind_param("iss", $class_id, $weekStart, $weekEnd);
    $stmt->execute();
    $result_attendance = $stmt->get_result();

    $attendance_counts = [];

    while ($row = $result_attendance->fetch_assoc()) {
        $student_id = $row['student_id'];
        $day = $row['day'];
        $subject_id = $row['subject_id'];
        $status = $row['status'];

        // Ensure valid student index exists before accessing it
        foreach ($response['students'] as &$student) {
            if ($student['id'] == $student_id) {
                $student['attendance'][$day][$subject_id] = $status;
                if (!isset($attendance_counts[$student_id])) {
                    $attendance_counts[$student_id] = ['present' => 0, 'late' => 0, 'absent' => 0, 'total' => 0];
                }

                // Count statuses for the student
                if ($status === 'present' || $status === 'late') {
                    $attendance_counts[$student_id]['present']++;
                } elseif ($status === 'absent') {
                    $attendance_counts[$student_id]['absent']++;
                }

                // Only count subjects that have a recorded status
                $attendance_counts[$student_id]['total']++;
            }
        }
    }

    // Calculate weekly attendance rate for each student
    foreach ($response['students'] as &$student) {
        $student_id = $student['id'];
        if (isset($attendance_counts[$student_id]) && $attendance_counts[$student_id]['total'] > 0) {
            $presentLate = $attendance_counts[$student_id]['present'];
            $totalStatus = $attendance_counts[$student_id]['total'];
            $student['weekly_rate'] = ($presentLate / $totalStatus) * 100;
        } else {
            $student['weekly_rate'] = 0;
        }
    }
}

echo json_encode($response);
?>