
<?php
session_start();
// Include database connection
include('database.php');

$action = $_GET['action'];

if($action === "getClasses") {
    $user_id = $_SESSION['teacher_id']; // Assuming user ID is stored in session
    $query = "SELECT id, formatted_id, class_name, description FROM classes WHERE user_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $classes = [];
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row;
    }

    echo json_encode($classes);

} elseif($action === "updateClass") {
    $data = json_decode(file_get_contents("php://input"), true);
    $classId = $data['id'];
    $className = $data['name'];
    $classDescription = $data['description'];

    $query = "UPDATE classes SET class_name = ?, description = ? WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('ssi', $className, $classDescription, $classId);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }

}elseif ($action === "deleteClass") {
    $classId = $_GET['id'];

    // Enable error reporting for debugging
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    // Start a transaction
    $connection->begin_transaction();

    try {
        // Delete all schedules associated with the subjects of the class
        $deleteSchedules = "DELETE FROM schedules WHERE subject_id IN (SELECT id FROM subjects WHERE class_id = ?)";
        $stmt1 = $connection->prepare($deleteSchedules);
        $stmt1->bind_param('i', $classId);
        if (!$stmt1->execute()) {
            throw new Exception("Failed to delete schedules: " . $stmt1->error);
        }

        // Delete all students associated with the class
        $deleteStudents = "DELETE FROM students WHERE class_id = ?";
        $stmt2 = $connection->prepare($deleteStudents);
        $stmt2->bind_param('i', $classId);
        if (!$stmt2->execute()) {
            throw new Exception("Failed to delete students: " . $stmt2->error);
        }

        // Delete all subjects associated with the class
        $deleteSubjects = "DELETE FROM subjects WHERE class_id = ?";
        $stmt3 = $connection->prepare($deleteSubjects);
        $stmt3->bind_param('i', $classId);
        if (!$stmt3->execute()) {
            throw new Exception("Failed to delete subjects: " . $stmt3->error);
        }

        // Finally, delete the class itself
        $deleteClass = "DELETE FROM classes WHERE id = ?";
        $stmt4 = $connection->prepare($deleteClass);
        $stmt4->bind_param('i', $classId);
        if (!$stmt4->execute()) {
            throw new Exception("Failed to delete class: " . $stmt4->error);
        }

        // Commit the transaction
        $connection->commit();
        echo "success";
    } catch (Exception $e) {
        // Roll back the transaction on error and output the error
        $connection->rollback();
        echo "error: " . $e->getMessage();
    }

    exit;
}


?>
