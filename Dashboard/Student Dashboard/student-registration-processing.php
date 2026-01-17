<?php
// Include the database connection file
include 'database.php'; // Adjust the path as necessary

// Start the session
session_start();
$student_account_id = $_SESSION['student_id'];

function redirect($url) {
    header("Location: $url");
    exit;
}

// Initialize an array to hold error messages
$error_messages = [];
$success_message = "";

// Check if form is submitted for Classes
if (isset($_POST['submit_student'])) {

    // Check if the logged-in email matches the email entered in the form
    if ($_SESSION['email'] !== $_POST['email']) {
        $error_messages[] = "The email entered does not match your logged-in email.";
    }

    // Check if the logged-in username matches the username entered in the form
    if ($_SESSION['student_full_name'] !== $_POST['full_name']) {
        $error_messages[] = "The username entered does not match your logged-in username.";
    }

    // Check if CLASS ID is provided
    if (!isset($_POST['formatted_id'])) {
        $error_messages[] = "Error: CLASS ID not provided.";
    }

    // Sanitize input
    $formatted_id = $connection->real_escape_string($_POST['formatted_id']);
    $full_name = $connection->real_escape_string($_POST['full_name']);
    $gender = $connection->real_escape_string($_POST['gender']);
    $age = intval($_POST['age']);
    $mobile_number = $connection->real_escape_string($_POST['phone']);
    $email = $connection->real_escape_string($_POST['email']);
    $parent_contact = $connection->real_escape_string($_POST['parent_contact']);

    // Check if the class_id exists in the classes table
    $check_class_sql = "SELECT id FROM classes WHERE formatted_id = '$formatted_id'";
    $result_class = $connection->query($check_class_sql);
    if (!$result_class || $result_class->num_rows === 0) {
        $error_messages[] = "The class code provided does not exist.";
    }
    $row = $result_class->fetch_assoc();
    $class_id = $row['id'];

    // Check if the student already exists in the students table
    $check_students_sql = "SELECT id FROM students WHERE email = '$email'";
    $result_students = $connection->query($check_students_sql);
    if ($result_students && $result_students->num_rows > 0) {
        $error_messages[] = "You are already registered as a student.";
    }

    // Check if the student already exists in the pending_students table
    $check_pending_sql = "SELECT id FROM pending_students WHERE email = '$email'";
    $result_pending = $connection->query($check_pending_sql);
    if ($result_pending && $result_pending->num_rows > 0) {
        $error_messages[] = "Your registration is still pending approval.";
    }

    // If there are errors, store them in session and redirect
    if (!empty($error_messages)) {
        $_SESSION['error_messages'] = $error_messages;
        redirect('student-registration.php');
    }

    // Insert into pending_students table if no errors
    $sql = "INSERT INTO pending_students (full_name, gender, age, mobile_number, email, parent_contact, class_id, student_accounts_id)
            VALUES ('$full_name', '$gender', $age, '$mobile_number', '$email', '$parent_contact', $class_id, $student_account_id)";

    if ($connection->query($sql) === TRUE) {
        // Update student_accounts to mark as enrolled
        $update_sql = "UPDATE student_accounts SET has_enrolled = 1 WHERE id = ?";
        $stmt = $connection->prepare($update_sql);
        $stmt->bind_param("i", $student_account_id);
        $stmt->execute();

        // Set session variable to hide the link
        $_SESSION['hide_enrollment_link'] = true;

        // Redirect to dashboard with success message
        $_SESSION['success_message'] = "Your enrollment request has been submitted successfully.";
        $_SESSION['uploadPicture_message'] = "Kindly Upload Your Profile picture.";
        redirect('student_dashboard.php?success=1');
    } else {
        $_SESSION['error_message'] = "Error: " . $connection->error;
        redirect('student-registration.php');
    }

    $connection->close();
}
?>