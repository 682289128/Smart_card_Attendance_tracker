<?php
session_start();
include 'database.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $user_id = $_SESSION['teacher_id'];

    // Update user information in the database
    $query = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('ssi', $name, $email, $user_id);
    
    if ($stmt->execute()) {
        echo "Profile updated successfully";
    } else {
        echo "Error updating profile: " . $stmt->error;
    }
}
?>
