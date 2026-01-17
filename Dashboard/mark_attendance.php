<?php
include 'database.php';
session_start();
$user_id = $_SESSION['teacher_id'];

$today = date('Y-m-d');
$currentTime = date('H:i:s');
$currentDay = date('l'); // Get current day (e.g., Monday)

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['card_id'])) {
    $cardID = trim($_POST['card_id']);

    // Step 1: Check if student has already marked attendance for this subject
$stmt = $connection->prepare("SELECT id FROM attendance 
                              WHERE student_id = (SELECT id FROM students WHERE student_card_id = ?) 
                              AND attendance_date = ? 
                              AND subject_id = (SELECT subject_id FROM schedules 
                                                WHERE class_id = (SELECT class_id FROM students WHERE student_card_id = ?) 
                                                AND day = ? 
                                                AND TIME_TO_SEC(TIMEDIFF(?, time)) 
                                                BETWEEN (-0.145 * duration * 60) AND (0.75 * duration * 60) 
                                                LIMIT 1)");
$stmt->bind_param("sssss", $cardID, $today, $cardID, $currentDay, $currentTime);


    $stmt->execute();
    $attendanceResult = $stmt->get_result();

    if ($attendanceResult->num_rows > 0) {
        echo "Error: You have already marked attendance for this class.";
        exit;
    }

    // Step 2: Fetch student details
    $stmt = $connection->prepare("SELECT id, class_id, full_name FROM students WHERE student_card_id = ?");
    $stmt->bind_param("s", $cardID);
    $stmt->execute();
    $studentResult = $stmt->get_result();

    if ($studentResult->num_rows === 0) {
        echo "Error: Student not found!";
        exit;
    }

    $student = $studentResult->fetch_assoc();
    $studentID = $student['id'];
    $classID = $student['class_id'];
    $studentName = $student['full_name'];

    $first_Name = explode(" ", $studentName)[0];

    // Fetch the subject for the current time window
$stmt = $connection->prepare("SELECT subject_id, time, duration FROM schedules 
                              WHERE class_id = ? AND day = ? 
                              AND TIME_TO_SEC(TIMEDIFF(?, time)) 
                              BETWEEN (-0.00001 * duration * 60) AND (1.0 * duration * 60) 
                              LIMIT 1");
$stmt->bind_param("iss", $classID, $currentDay, $currentTime);
$stmt->execute();
$scheduleResult = $stmt->get_result();

if ($scheduleResult->num_rows === 0) {
    echo "Error: No class scheduled at this time!";
    exit;
}

$schedule = $scheduleResult->fetch_assoc();
$subjectID = $schedule['subject_id'];
$classStartTime = $schedule['time'];
$classDuration = $schedule['duration']; // Fetch stored duration
$classEndTime = date('H:i:s', strtotime($classStartTime . " +{$classDuration} minutes"));

// Calculate time since class started
$timeSinceStart = strtotime($currentTime) - strtotime($classStartTime);

if ($timeSinceStart < 0) {
    echo "Error: You cannot scan before class starts!";
    exit;
} elseif ($timeSinceStart <= ($classDuration * 0.375 * 60)) { // First 37.5% of duration
    $status = "present";
} elseif ($timeSinceStart <= ($classDuration * 0.75 * 60)) { // Between 37.5% and 75%
    $status = "late";
} else { // Last 25% of duration
    echo "Error: The class is almost over. Please wait for the next class.";
    exit;
}

// Insert attendance record using dynamic duration
$stmt = $connection->prepare("INSERT INTO attendance (student_id, class_id, subject_id, attendance_time, final_scan, attendance_date, user_id, status) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iiisssss", $studentID, $classID, $subjectID, $currentTime, $classEndTime, $today, $user_id, $status);
$stmt->execute();

    echo "$first_Name, your attendance has been recorded as $status.";
}
?>
