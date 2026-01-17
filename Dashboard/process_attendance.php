
<?php
session_start();
include('database.php');  // Include the database connection
// Get form inputs
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $class_id = isset($_POST['class_id']) ? intval($_POST['class_id']) : 0;
    $subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0;
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $attendance_date = isset($_POST['attendance_date']) ? $_POST['attendance_date'] : date('Y-m-d');
    $attendance_time = isset($_POST['attendance_time']) ? $_POST['attendance_time'] : date('H:i:s');
    
    // Check if email exists in the students table
    $email_query = $connection->query("SELECT id FROM students WHERE email = '$email'");
    if ($email_query->num_rows == 0) {
        // If email not found, redirect back with an error message
        $_SESSION['error'] = 'Email not found in student records. Please enter a valid email.';
        header("Location: attendance_form.php?classid = $class_id");
        exit;
    }

    $student_data = $email_query->fetch_assoc();
    $student_id = $student_data['id'];
    
    // Validate attendance within the class period
$current_time = strtotime($attendance_time);
$class_periods = [
    ['start' => strtotime('08:00:00'), 'end' => strtotime('10:00:00')],
    ['start' => strtotime('10:00:00'), 'end' => strtotime('12:00:00')],
    ['start' => strtotime('01:00:00'), 'end' => strtotime('06:00:00')]
];
$in_class_period = false;
foreach ($class_periods as $period) {
    if ($current_time >= $period['start'] && $current_time <= $period['end']) {
        $in_class_period = true;
        break;
    }
}

if (!$in_class_period) {
    // Prevent attendance submission outside class periods
    $_SESSION['error'] = 'Attendance can only be submitted during class periods.';
    header("Location: attendance_form.php?class_id=$class_id");
    exit;
}

// Check if the email has already been submitted for this class period
$existing_query = $connection->query("
    SELECT * 
    FROM pending_attendance 
    WHERE email = '$email' 
      AND class_id = $class_id  
      AND attendance_date = '$attendance_date'
");
if ($existing_query->num_rows > 0) {
    // Prevent duplicate attendance submission for the same period
    $_SESSION['error'] = 'Attendance has already been submitted for this class period.';
    header("Location: attendance_form.php?class_id=$class_id");
    exit;
}




    // Insert into pending_attendance table
    $insert_query = $connection->prepare("INSERT INTO pending_attendance (student_id, class_id, subject_id, user_id, email, attendance_date, attendance_time, status) 
                                          VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    $insert_query->bind_param("iiiisss",$student_id, $class_id, $subject_id, $user_id, $email, $attendance_date, $attendance_time);
    
    if ($insert_query->execute()) {
        $_SESSION['success'] = 'Attendance request submitted successfully. Waiting for validation.';
        header("Location: attendance_form.php?class_id=$class_id");
        
    } else {
        $_SESSION['error'] = 'Failed to submit attendance request. Please try again.';
        header("Location: attendance_form.php?class_id=$class_id");
        
    }
     
    }else{
        echo "Error: " .$connection->error;
    }
?>
