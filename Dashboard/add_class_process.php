<?php
// Start the session
session_start();
// Include the database connection file
include 'database.php'; // Adjust the path as necessary



function redirect($url){
    header("Location: $url");
} 
$success_message = "";
// Check if form is submitted for Classes
if (isset($_POST['submit_class'])) {

    if (isset($_SESSION['teacher_id'])){
        $user_id = $_SESSION['teacher_id']; // Retrieve user ID from session
    // Sanitize input for classes
    $class_name = $connection->real_escape_string($_POST['class_name']);
    $description = $connection->real_escape_string($_POST['description']);
    
     

    // Insert into classes table
    $sql = "INSERT INTO classes (class_name, description, user_id)
            VALUES ('$class_name', '$description', '$user_id')";



    if ($connection->query($sql) === TRUE) {
        $success_message = "New class added successfully.<br>";
        redirect('./add-specialty.php');
        
    }else {
        echo "Error: " . $sql . "<br>" . $connection->error;
    }
    }else{
            echo "Error User Not Logged in or Session expired";
    }

    $_SESSION['success_message'] = $success_message;
}

?>