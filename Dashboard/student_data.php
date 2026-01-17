<?php
session_start();
include('database.php');  

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $student_id = intval($_GET['id']);

    // Query to fetch the student details
    $query = "SELECT id, full_name, gender, age, mobile_number, email, parent_contact 
              FROM students 
              WHERE id = ?";
    
    if ($stmt = $connection->prepare($query)) {
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Check if the student exists
        if ($result->num_rows > 0) {
            $student = $result->fetch_assoc();
            echo json_encode($student); // Return the student data in JSON format
        } else {
            echo json_encode(["error" => "Student not found"]);
        }

        $stmt->close();
    } else {
        echo json_encode(["error" => "Failed to prepare query"]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'update') {
        $student_id = intval($_POST['student_id']);
        $full_name = $_POST['full_name'];
        $gender = $_POST['gender'];
        $age = intval($_POST['age']);
        $mobile_number = $_POST['mobile_number'];
        $email = $_POST['email'];
        $guardian_contact = $_POST['guardian_contact'];

        $query = "UPDATE students SET full_name = ?, gender = ?, age = ?, mobile_number = ?, email = ?, parent_contact = ? WHERE id = ?";
        if ($stmt = $connection->prepare($query)) {
            $stmt->bind_param("ssisssi", $full_name, $gender, $age, $mobile_number, $email, $guardian_contact, $student_id);
            $stmt->execute();

            // Check if the update was successful
            if ($stmt->affected_rows > 0) {
                echo "Student updated successfully.";
            } else {
                echo "No changes were made or invalid input.";
            }

            $stmt->close();
        } else {
            echo "Failed to prepare query: " . $connection->error; // Return query preparation error
        }
    } elseif ($action === 'delete') {
        // Delete a student
        $student_id = intval($_POST['student_id']);
        $query = "DELETE FROM students WHERE id = ?";
        if ($stmt = $connection->prepare($query)) {
            $stmt->bind_param("i", $student_id);
            $stmt->execute();
            echo ($stmt->affected_rows > 0) ? "Student deleted successfully." : "Failed to delete student.";
            $stmt->close();
        } else {
            echo "Failed to prepare query.";
        }
    }
} else {
    echo json_encode(["error" => "Invalid request"]);
}

$connection->close();
?>
