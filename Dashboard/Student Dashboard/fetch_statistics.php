
<?php
include 'database.php';
session_start();


$student_id = $_SESSION['student_id']; // Current logged-in user ID


// Check if student ID is stored in the session
if (!isset($_SESSION['student_id'])) {
    echo json_encode(["error" => "No student ID found in session"]);
    exit;
}

$student_id = $_SESSION['student_id'];

// Fetch the class ID of the student
$query = "SELECT class_id, id FROM students WHERE student_accounts_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $class_id = $row['class_id'];
    $student = $row['id'];

    // Fetch total students in the class
    $query_total_students = "SELECT COUNT(*) as total_students FROM students WHERE class_id = ?";
    $stmt = $connection->prepare($query_total_students);
    $stmt->bind_param("s", $class_id);
    $stmt->execute();
    $result_total_students = $stmt->get_result();
    $total_students = $result_total_students->fetch_assoc()['total_students'];

    // Fetch attendance statistics for the student
    $query_attendance = "
        SELECT 
            SUM(CASE WHEN status IN ('present', 'late') THEN 1 ELSE 0 END) AS attended,
            COUNT(*) AS total_students
        FROM attendance
        WHERE student_id = ?";
    $stmt = $connection->prepare($query_attendance);
    $stmt->bind_param("s", $student);
    $stmt->execute();
    $result_attendance = $stmt->get_result();
    $attendance_data = $result_attendance->fetch_assoc();

    $attended = $attendance_data['attended'];
    $total = $attendance_data['total_students'];
    $attendance_rate = ($total > 0) ? round(($attended / $total) * 100, 2) : 0;

    
     // Fetch detailed attendance statistics
     $query_attendance = "
     SELECT 
         SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) AS on_time,
         SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) AS late,
         SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) AS absent,
         COUNT(*) AS total
     FROM attendance
     WHERE student_id = ?";
 $stmt = $connection->prepare($query_attendance);
 $stmt->bind_param("s", $student);
 $stmt->execute();
 $result_attendance = $stmt->get_result();
 $attendance_data = $result_attendance->fetch_assoc();

 $on_time = $attendance_data['on_time'];
 $late = $attendance_data['late'];
 $absent = $attendance_data['absent'];
 $total_attendance = $on_time + $late;
 $total = $attendance_data['total'];

 // Calculate percentages
 $on_time_percentage = ($total_attendance > 0) ? round(($on_time / $total) * 100, 2) : 0;
 $late_percentage = ($total_attendance > 0) ? round(($late / $total) * 100, 2) : 0;
 $absent_percentage = ($total_attendance > 0) ? round(($absent / $total) * 100, 2) : 0;
 $total_percentage = round(($total_attendance/$total)*100, 1);

    // Return data as JSON
    echo json_encode([
        "total_students" => $total_students,
        "attendance_rate" => $attendance_rate,
        "on_time" => $on_time,
        "on_time_percentage" => $on_time_percentage,
        "late" => $late,
        "late_percentage" => $late_percentage,
        "absent" => $absent,
        "absent_percentage" => $absent_percentage,
        "total_attendance" => $total_attendance,
        "total_percentage" => $total_percentage
    ]);
} else {
    echo json_encode(["error" => "Student not found"]);
}

?>
