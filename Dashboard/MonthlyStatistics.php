
<?php
session_start();
include "database.php"; // Ensure database connection

if (!isset($_SESSION['teacher_id'])) {
    echo json_encode(["error" => "User not logged in"]);
    exit;
}

$teacher_id = $_SESSION['teacher_id'];

// If it's a GET request, return the list of classes
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $sql = "SELECT id, class_name FROM classes WHERE user_id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $teacher_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $classes = [];
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row;
    }

    echo json_encode($classes);
    exit;
}

// If it's a POST request, fetch student attendance statistics
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $class_id = $_POST['class_id'];
    $month = $_POST['month'];

    $students = [];
    $sql = "SELECT id, full_name, profile_picture FROM students WHERE class_id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $student_id = $row['id'];

        // Count attendance statuses
        $present = getAttendanceCount($student_id, $class_id, $month, 'present', $connection);
        $late = getAttendanceCount($student_id, $class_id, $month, 'late', $connection);
        $absent = getAttendanceCount($student_id, $class_id, $month, 'absent', $connection);

        // Calculate attendance rate
        $total_attendance = $present + $late + $absent;
        $attendance_rate = ($total_attendance > 0) ? (($present + $late) / $total_attendance) * 100 : 0;

        $students[] = [
            "id" => $student_id,
            "full_name" => $row['full_name'],
            "profile_picture" => $row['profile_picture'] ?: "../Images/default-profile.jpg",
            "present" => $present,
            "late" => $late,
            "absent" => $absent,
            "attendance_rate" => $attendance_rate
        ];
    }

    // Rank students by attendance rate
    usort($students, function ($a, $b) {
        return $b['attendance_rate'] <=> $a['attendance_rate'];
    });

    foreach ($students as $index => &$student) {
        $student["rank"] = ($index + 1) . getRankSuffix($index + 1);
    }

    echo json_encode($students);
    exit;
}

// Function to get attendance count
function getAttendanceCount($student_id, $class_id, $month, $status, $connection) {
    $sql = "SELECT COUNT(*) as count FROM attendance 
            WHERE student_id = ? AND class_id = ? AND status = ? 
            AND DATE_FORMAT(Attendance_date, '%Y-%m') = ?";
    
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("iiss", $student_id, $class_id, $status, $month);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    
    return $result['count'] ?? 0;
}

// Function to get rank suffix (1st, 2nd, 3rd, etc.)
function getRankSuffix($rank) {
    if ($rank % 10 == 1 && $rank % 100 != 11) return "st";
    if ($rank % 10 == 2 && $rank % 100 != 12) return "nd";
    if ($rank % 10 == 3 && $rank % 100 != 13) return "rd";
    return "th";
}
?>