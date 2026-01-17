<?php

// Include the database connection file
include 'database.php'; // Adjust the path as necessary

// Start the session
session_start();

// Initialize success message variables
$success_message_course = "";

// Check if form is submitted for adding a subject and its schedule
if (isset($_POST['submit_subject'])) {
    $user_id = $_SESSION['teacher_id']; // Retrieve user ID from session

    if (isset($_POST['class_id'])) {
        $class_id = intval($_POST['class_id']);
    } else {
        die("Error: CLASS ID not provided.");
    }

    // Sanitize input for subjects
    $class_subject = $connection->real_escape_string($_POST['class_subject']);
    $description = $connection->real_escape_string($_POST['description']);

    // Insert into the `subjects` table
    $sql_subject = "INSERT INTO subjects (subject_name, description, user_id, class_id)
                    VALUES ('$class_subject', '$description', '$user_id', '$class_id')";

    if ($connection->query($sql_subject) === TRUE) {
        // Get the inserted subject ID
        $subject_id = $connection->insert_id;

        // Check if days and times are provided
        if (!empty($_POST['days']) && !empty($_POST['times']) && !empty($_POST['durations'])) {
            $days = $_POST['days'];
            $times = $_POST['times'];
            $durations = $_POST['durations'];
        
            if (count($days) === count($times) && count($times) === count($durations)) {
                $stmt_schedule = $connection->prepare("INSERT INTO schedules (subject_id, day, time, duration, class_id) VALUES (?, ?, ?, ?, ?)");
        
                if ($stmt_schedule) {
                    foreach ($days as $index => $day) {
                        $time = $times[$index];
                        $duration = intval($durations[$index]);

                        // Convert time to seconds
                        $start_time = strtotime($time);
                        $end_time = $start_time + ($duration * 60); // Convert minutes to seconds

                        // Check for overlapping schedules in the same class and day
                        $check_query = "SELECT * FROM schedules WHERE day = ? AND class_id = ? 
                                        AND (
                                            (TIME_TO_SEC(time) BETWEEN ? AND ?) OR 
                                            ((TIME_TO_SEC(time) + (duration * 60)) BETWEEN ? AND ?) OR
                                            (? BETWEEN TIME_TO_SEC(time) AND (TIME_TO_SEC(time) + (duration * 60)))
                                        )";
                        $stmt_check = $connection->prepare($check_query);
                        $stmt_check->bind_param('siiiiii', $day, $class_id, $start_time, $end_time, $start_time, $end_time, $start_time);
                        $stmt_check->execute();
                        $result = $stmt_check->get_result();

                        if ($result->num_rows > 0) {
                            echo "Error: Another course is already scheduled at this time on $day.";
                            $stmt_check->close();
                            exit();
                        }
                        $stmt_check->close();

                        // If no conflict, insert into schedule
                        $stmt_schedule->bind_param('issii', $subject_id, $day, $time, $duration, $class_id);
                        $stmt_schedule->execute();
                    }
                    $stmt_schedule->close();
                } else {
                    echo "Error: Unable to prepare the schedule statement.";
                }
            } else {
                echo "Error: Mismatched days, times, and durations.";
            }
        }

        // Set a success message and redirect
        $_SESSION['success_message_course'] = "New subject and schedule added successfully.";
        header('Location: ./Add-course.php?class_id=' . $class_id);
        exit();
    } else {
        echo "Error: " . $sql_subject . "<br>" . $connection->error;
    }
}

?>
