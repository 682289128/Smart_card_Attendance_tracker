<?php
include 'database.php'; // Include your database connection

// Start session if necessary (optional depending on your setup)
session_start();

// Check if the required POST data is set
if (isset($_POST['date'], $_POST['class_id'], $_POST['subject_id'])) {
    $date = $_POST['date'];
    $class_id = $_POST['class_id'];
    $subject_id = $_POST['subject_id'];

    // Initialize attendance statistics
    $total_students = 0;
    $total_present = 0;
    $total_absent = 0;
    $total_late = 0;

    // Fetch total students in the selected class
    $query = "SELECT COUNT(*) as total FROM students WHERE class_id = '$class_id'";
    $result = $connection->query($query);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $total_students = $row['total'];
    }

    // Fetch attendance statistics for the selected subject and date
    $query = "SELECT 
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_count
              FROM attendance 
              WHERE subject_id = '$subject_id' 
              AND attendance_date = '$date'";

    $result = $connection->query($query);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $total_present = $row['present_count'];
        $total_absent = $row['absent_count'];
        $total_late = $row['late_count'];
    }

    // Prepare the response data
    echo json_encode([
        "success" => true,
        "total_students" => $total_students,
        "total_present" => $total_present,
        "total_absent" => $total_absent,
        "total_late" => $total_late
    ]);
} else {
    // Return an error if required parameters are not set
    echo json_encode(["success" => false, "message" => "Invalid input"]);
}

// Close the database connection (optional)
$connection->close();
?>
