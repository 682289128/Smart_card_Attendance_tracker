<?php

// Include the database connection file
include 'database.php'; // Adjust the path as necessary

// Start the session
session_start();

// Check if form is submitted for Classes
if (isset($_POST['submit_class'])) {
    // Sanitize input for classes
    $class_name = $conn->real_escape_string($_POST['class_name']);
    $description = $conn->real_escape_string($_POST['description']);
    $best_practices = $conn->real_escape_string($_POST['best_practices']);

    // Insert into classes table
    $sql = "INSERT INTO classes (class_name, description, best_practices)
            VALUES ('$class_name', '$description', '$best_practices')";
    
    if ($conn->query($sql) === TRUE) {
        echo "New class created successfully.<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

?>