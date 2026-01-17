<?php
session_start();
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Initialize an array to store errors
    $errors = [];

    // Sanitize and validate input
    $name = trim($_POST['name']);
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $password = trim($_POST['password']);

    // Validate inputs
    if (!$name) {
        $errors[] = "Name is required.";
    }
    if (!$email) {
        $errors[] = "Invalid email address.";
    }
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    // Check if the email already exists
    if (empty($errors)) {
        $query = "SELECT id FROM student_accounts WHERE email = ?";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "This email is already registered.";
        }
    }

    // If there are errors, redirect back to the form
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('Location: student-register.php');
        exit;
    }

    // If validation passes, hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $spacePos = strpos($name, ' ');

  if ($spacePos !== false) {
    $firstName = substr($name, 0, $spacePos);
    $lastName = substr($name, $spacePos + 1);
  } else {
    $firstName = $name;
    $lastName = '';
  }

    // Insert the student into the database
    $query = "INSERT INTO student_accounts (name, email, password) VALUES (?, ?, ?)";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('sss', $name, $email, $hashed_password);

    if ($stmt->execute()) {
        // Store student ID and email in the session
        $_SESSION['student_id'] = $stmt->insert_id;
        $_SESSION['email'] = $email;
        $_SESSION['student_full_name'] = $name;

        $_SESSION['welcome_message'] = "Welcome! $firstName, Please enroll in a class to get started.";
        // Redirect to the student dashboard
        header('Location: student_dashboard.php');
        exit;
    } else {
        $_SESSION['errors'] = ["Unable to register. Please try again later."];
        header('Location: student-register.php');
        exit;
    }
}
