
<?php
session_start();
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_account_id = $_SESSION['student_id'];  // Student's session ID
    $category = trim($_POST['category']);
    $details = trim($_POST['details']);
    $status = "Pending";
    $evidence_path = NULL;

    // Fetch student details
    $stmt = $connection->prepare("SELECT id, full_name, class_id FROM students WHERE student_accounts_id = ?");
    $stmt->bind_param("i", $student_account_id);
    $stmt->execute();
    $stmt->bind_result($student_id, $full_name, $class_id);
    $stmt->fetch();
    $stmt->close();

    // Fetch class name
    $stmt = $connection->prepare("SELECT class_name FROM classes WHERE id = ?");
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $stmt->bind_result($class_name);
    $stmt->fetch();
    $stmt->close();

    // Handle file upload (if provided)
    if (!empty($_FILES['evidence']['name'])) {
        $target_dir = "../uploads/";
        $file_name = basename($_FILES["evidence"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name; 

        if (move_uploaded_file($_FILES["evidence"]["tmp_name"], $target_file)) {
            $evidence_path = $target_file;
        }
    }

    // Insert complaint into database
    $stmt = $connection->prepare("INSERT INTO complaints (student_id, full_name, class_id, class_name, category, details, evidence, status) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $student_id, $full_name, $class_id, $class_name, $category, $details, $evidence_path, $status);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Complaint submitted successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error submitting complaint."]);
    }

    $stmt->close();
    $connection->close();
}
?>