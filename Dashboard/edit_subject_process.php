

<?php
session_start();
// Include database connection
include('database.php');


$action = $_GET['action'] ?? null;

if ($action === 'getSubjectsByClass') {
    $classId = $_GET['classId'];
    $query = "SELECT id, subject_name, description FROM subjects WHERE class_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $classId);
    $stmt->execute();
    $result = $stmt->get_result();

    $subjects = [];
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($subjects);
    exit;
}

if ($action === 'updateSubject') {
    $data = json_decode(file_get_contents('php://input'), true);
    $subjectId = $data['subjectId'];
    $subjectName = $data['subjectName'];
    $subjectDescription = $data['subjectDescription'];

    $query = "UPDATE subjects SET subject_name = ?, description = ? WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('ssi', $subjectName, $subjectDescription, $subjectId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }
    exit;
}

if ($action === 'deleteSubject') {
    $subjectId = $_GET['subjectId'];

        // Delete all schedules associated with the subjects of the class
        $deleteSchedules = "DELETE FROM schedules WHERE subject_id = ?";
        $stmt1 = $connection->prepare($deleteSchedules);
        $stmt1->bind_param('i', $subjectId);
        $stmt1->execute();
         

    $query = "DELETE FROM subjects WHERE id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $subjectId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }
    exit;
}

$connection->close();
?>
