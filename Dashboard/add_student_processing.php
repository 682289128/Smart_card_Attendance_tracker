<?php

// Include the database connection file
include 'database.php'; // Adjust the path as necessary

// Start the session
session_start();
$user_id = $_SESSION['teacher_id'];
function redirect($url){
    header("Location: $url");
} 
$success_message = "";
// Check if form is submitted for Classes
if (isset($_POST['submit_student'])) {

    if (isset($_POST['class_id'])){
        $class_id = intval($_POST['class_id']);
    }else{
        die("Error: CLASS ID not provided.");
    }
    // Sanitize input for classes
    $class_id = intval($_POST['class_id']);
    $full_name = $connection->real_escape_string($_POST['full_name']);
    $gender = $connection->real_escape_string($_POST['gender']);
    $age = intval($_POST['age']);
    $mobile_number = $connection->real_escape_string($_POST['mobile_number']);
    $email = $connection->real_escape_string($_POST['email']);
    $parent_contact = $connection->real_escape_string($_POST['parent_contact']);
    

    // Insert into students table
    $sql = "INSERT INTO students (full_name, gender, age, mobile_number, email, parent_contact, class_id, user_id)
            VALUES ('$full_name', '$gender', $age, '$mobile_number', '$email', '$parent_contact', '$class_id', '$user_id')";


    if ($connection->query($sql) === TRUE) {
        redirect('add-student-two.php?class_id=' .$class_id."&success=1");
        $success_message = "New student added successfully.<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $connection->error;
    }

    $_SESSION['success_message'] = $success_message;

    $connection->close();
}

?>