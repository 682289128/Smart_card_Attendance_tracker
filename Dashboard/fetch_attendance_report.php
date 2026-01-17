<?php
// Assuming the teacher is logged in, get the user ID
include 'database.php';
session_start();

$user_id = $_SESSION['teacher_id']; // Ensure this matches your authentication setup

// Check if the database connection is successful
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$current_time = date('H:i:s');

if($current_time >= '07:30:00' && $current_time < '10:00:00'){
// Query to fetch total students registered by the teacher
$query = "SELECT COUNT(*) AS total_students FROM students WHERE user_id = $user_id";
$result = $connection->query($query);

if (!$result) {
    die(json_encode(['error' => 'Failed to fetch total students']));
}
$total_students = $result->fetch_assoc()['total_students'];

// Query to fetch attendance counts (present, late, absent)
$query = "SELECT 
            SUM(CASE WHEN attendance.status = 'present' THEN 1 ELSE 0 END) AS present_count,
            SUM(CASE WHEN attendance.status = 'late' THEN 1 ELSE 0 END) AS late_count,
            SUM(CASE WHEN attendance.status = 'absent' THEN 1 ELSE 0 END) AS absent_count
          FROM attendance
          JOIN students ON attendance.student_id = students.id
          WHERE students.user_id = $user_id AND attendance.attendance_date = CURDATE()
          AND (attendance.attendance_time BETWEEN '07:30:00' AND '10:30:00') ";

$result = $connection->query($query);

if (!$result) {
    die(json_encode(['error' => 'Failed to fetch attendance data']));
}

$attendance = $result->fetch_assoc();
$present_count = $attendance['present_count'] ?? 0;
$late_count = $attendance['late_count'] ?? 0;
$absent_count = $attendance['absent_count'] ?? 0;

// Query to fetch detailed attendance for the table

$query = "SELECT 
            students.profile_picture, 
            students.full_name AS name,
            attendance.attendance_time, 
            attendance.status, 
            classes.class_name AS class_name, 
            subjects.subject_name AS course_name
          FROM attendance
          JOIN students ON attendance.student_id = students.id
          JOIN classes ON attendance.class_id = classes.id
          JOIN subjects ON attendance.subject_id = subjects.id
          WHERE attendance.attendance_date = CURDATE() 
          AND students.user_id = $user_id
          AND 
            (attendance.attendance_time BETWEEN '07:30:00' AND '10:00:00') 
            
          ";

$table_result = $connection->query($query);

$table_data = [];
if ($table_result) {
    while ($row = $table_result->fetch_assoc()) {
        $table_data[] = $row;
    }
}

// Return data as JSON
header('Content-Type: application/json');
echo json_encode([
    'present_count' => $present_count,
    'late_count' => $late_count,
    'absent_count' => $absent_count,
    'total_students' => $present_count + $late_count,
    'overoll_students' => $total_students,
    'table_data' => $table_data // Send table data for rendering
]);
}


//from 10am to 12am

if($current_time >= '10:00:00' && $current_time < '12:59:00'){
    // Query to fetch total students registered by the teacher
    $query = "SELECT COUNT(*) AS total_students FROM students WHERE user_id = $user_id";
    $result = $connection->query($query);
    
    if (!$result) {
        die(json_encode(['error' => 'Failed to fetch total students']));
    }
    $total_students = $result->fetch_assoc()['total_students'];
    
    // Query to fetch attendance counts (present, late, absent)
    $query = "SELECT 
                SUM(CASE WHEN attendance.status = 'present' THEN 1 ELSE 0 END) AS present_count,
                SUM(CASE WHEN attendance.status = 'late' THEN 1 ELSE 0 END) AS late_count,
                SUM(CASE WHEN attendance.status = 'absent' THEN 1 ELSE 0 END) AS absent_count
              FROM attendance
              JOIN students ON attendance.student_id = students.id
              WHERE students.user_id = $user_id AND attendance.attendance_date = CURDATE()
              AND (attendance.attendance_time BETWEEN '10:00:00' AND '12:59:00') ";
    
    $result = $connection->query($query);
    
    if (!$result) {
        die(json_encode(['error' => 'Failed to fetch attendance data']));
    }
    
    $attendance = $result->fetch_assoc();
    $present_count = $attendance['present_count'] ?? 0;
    $late_count = $attendance['late_count'] ?? 0;
    $absent_count = $attendance['absent_count'] ?? 0;
    
    // Query to fetch detailed attendance for the table
    
    $query = "SELECT 
                students.profile_picture, 
                students.full_name AS name,
                attendance.attendance_time, 
                attendance.status, 
                classes.class_name AS class_name, 
                subjects.subject_name AS course_name
              FROM attendance
              JOIN students ON attendance.student_id = students.id
              JOIN classes ON attendance.class_id = classes.id
              JOIN subjects ON attendance.subject_id = subjects.id
              WHERE attendance.attendance_date = CURDATE() 
              AND students.user_id = $user_id
              AND 
                (attendance.attendance_time BETWEEN '10:00:00' AND '12:59:00') 
                
              ";
    
    $table_result = $connection->query($query);
    
    $table_data = [];
    if ($table_result) {
        while ($row = $table_result->fetch_assoc()) {
            $table_data[] = $row;
        }
    }
    
    // Return data as JSON
    header('Content-Type: application/json');
    echo json_encode([
        'present_count' => $present_count,
        'late_count' => $late_count,
        'absent_count' => $absent_count,
        'total_students' => $present_count + $late_count,
        'overoll_students' => $total_students,
        'table_data' => $table_data // Send table data for rendering
    ]);
    }


    //from 1pm to 3pm
    if($current_time >= '13:00:00' && $current_time < '22:59:00'){
        // Query to fetch total students registered by the teacher
        $query = "SELECT COUNT(*) AS total_students FROM students WHERE user_id = $user_id";
        $result = $connection->query($query);
        
        if (!$result) {
            die(json_encode(['error' => 'Failed to fetch total students']));
        }
        $total_students = $result->fetch_assoc()['total_students'];
        
        // Query to fetch attendance counts (present, late, absent)
        $query = "SELECT 
                    SUM(CASE WHEN attendance.status = 'present' THEN 1 ELSE 0 END) AS present_count,
                    SUM(CASE WHEN attendance.status = 'late' THEN 1 ELSE 0 END) AS late_count,
                    SUM(CASE WHEN attendance.status = 'absent' THEN 1 ELSE 0 END) AS absent_count
                  FROM attendance
                  JOIN students ON attendance.student_id = students.id
                  WHERE students.user_id = $user_id AND attendance.attendance_date = CURDATE()
                  AND (attendance.attendance_time BETWEEN '13:00:00' AND '22:59:00') ";
        
        $result = $connection->query($query);
        
        if (!$result) {
            die(json_encode(['error' => 'Failed to fetch attendance data']));
        }
        
        $attendance = $result->fetch_assoc();
        $present_count = $attendance['present_count'] ?? 0;
        $late_count = $attendance['late_count'] ?? 0;
        $absent_count = $attendance['absent_count'] ?? 0;
        
        // Query to fetch detailed attendance for the table
        
        $query = "SELECT 
                    students.profile_picture, 
                    students.full_name AS name,
                    attendance.attendance_time, 
                    attendance.status, 
                    classes.class_name AS class_name, 
                    subjects.subject_name AS course_name
                  FROM attendance
                  JOIN students ON attendance.student_id = students.id
                  JOIN classes ON attendance.class_id = classes.id
                  JOIN subjects ON attendance.subject_id = subjects.id
                  WHERE attendance.attendance_date = CURDATE() 
                  AND students.user_id = $user_id
                  AND 
                    (attendance.attendance_time BETWEEN '13:00:00' AND '22:59:00') 
                    
                  ";
        
        $table_result = $connection->query($query);
        
        $table_data = [];
        if ($table_result) {
            while ($row = $table_result->fetch_assoc()) {
                $table_data[] = $row;
            }
        }
        
        // Return data as JSON
        header('Content-Type: application/json');
        echo json_encode([
            'present_count' => $present_count,
            'late_count' => $late_count,
            'absent_count' => $absent_count,
            'total_students' => $present_count + $late_count,
            'overoll_students' => $total_students,
            'table_data' => $table_data // Send table data for rendering
        ]);
        }

// Close the database connection
$connection->close();
?>