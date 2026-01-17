<?php
session_start();
include('database.php'); // Ensure DB connection is included

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit();
}

$teacherId = $_SESSION['teacher_id'];
$studentEmail = $_POST['student_email'];
$cardId = $_POST['card_id'];

// Ensure the Card ID is exactly 10 digits
if (!preg_match('/^\d{10}$/', $cardId)) {
    echo json_encode(['status' => 'error', 'message' => 'Card ID must be exactly 110 digits.']);
    exit();
}

// Check if the selected student already has a Card ID
$checkStudentStmt = $connection->prepare("SELECT student_card_id FROM students WHERE email = ? AND user_id = ?");
$checkStudentStmt->bind_param('si', $studentEmail, $teacherId);
$checkStudentStmt->execute();
$checkStudentStmt->store_result();
$checkStudentStmt->bind_result($existingCardId);
$checkStudentStmt->fetch();
$checkStudentStmt->close();

if (!empty($existingCardId)) {
    echo json_encode(['status' => 'error', 'message' => 'This student already has a registered Card ID.']);
    exit();
}

// **Check if the Card ID is already assigned to any student**  
$checkCardStmt = $connection->prepare("SELECT COUNT(*) FROM students WHERE student_card_id = ?");
$checkCardStmt->bind_param('s', $cardId);
$checkCardStmt->execute();
$checkCardStmt->bind_result($cardCount);
$checkCardStmt->fetch();
$checkCardStmt->close();


if ($cardCount > 0) {
    echo json_encode(['status' => 'error', 'message' => 'This Card ID is already assigned to another student.']);
    exit();
}

// If all checks pass, update the student's Card ID
$updateStmt = $connection->prepare("UPDATE students SET student_card_id = ? WHERE email = ? AND user_id = ?");
$updateStmt->bind_param('ssi', $cardId, $studentEmail, $teacherId);
$updateStmt->execute();

if ($updateStmt->affected_rows > 0) {
    echo json_encode(['status' => 'success', 'message' => 'Card ID successfully saved.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to save Card ID.']);
}
?>
