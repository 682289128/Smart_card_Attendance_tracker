<?php
session_start();
include('database.php');

if (!isset($_SESSION['teacher_id'])) {
    die("Unauthorized access.");
}

$user_id = $_SESSION['teacher_id'];

$action = $_POST['action'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    // Approve a single student
    if ($action === 'approve' && isset($_POST['student_id'])) {
        $student_id = (int) $_POST['student_id'];

        $query = "INSERT INTO students (full_name, gender, age, mobile_number, email, parent_contact, class_id, profile_picture, student_accounts_id, user_id)
                  SELECT full_name, gender, age, mobile_number, email, parent_contact, class_id, profile_picture, student_accounts_id, $user_id
                  FROM pending_students WHERE id = $student_id AND class_id IN (
                      SELECT id FROM classes WHERE user_id = $user_id
                  )";
        $connection->query($query);

        $connection->query("DELETE FROM pending_students WHERE id = $student_id");
        echo "Student Approved Successfully";
    }

    // Reject a single student
    elseif ($action === 'reject' && isset($_POST['student_id'])) {
        $student_id = (int) $_POST['student_id'];
        $connection->query("DELETE FROM pending_students WHERE id = $student_id AND class_id IN (
                            SELECT id FROM classes WHERE user_id = $user_id
                          )");
        echo "Student Rejected successfully";
    }

    // Approve all students
    elseif ($action === 'approve_all') {
        $query = "INSERT INTO students (full_name, gender, age, mobile_number, email, parent_contact, class_id, profile_picture, student_accounts_id, user_id)
                  SELECT full_name, gender, age, mobile_number, email, parent_contact, class_id, profile_picture, student_accounts_id, $user_id
                  FROM pending_students WHERE class_id IN (
                      SELECT id FROM classes WHERE user_id = $user_id
                  )";
        $connection->query($query);

        $connection->query("DELETE FROM pending_students WHERE class_id IN (
                            SELECT id FROM classes WHERE user_id = $user_id
                          )");
        echo "<tr>
                <td colspan='7' id='no-student'>
                    <i class='fa fa-user-slash'></i>
                    <p>No pending student requests.</p>
                </td>
              </tr>";
    }

    // Reject all students
    elseif ($action === 'reject_all') {
        $connection->query("DELETE FROM pending_students WHERE class_id IN (
                            SELECT id FROM classes WHERE user_id = $user_id
                          )");
        echo "<tr>
                <td colspan='7' id='no-student'>
                    <i class='fa fa-user-slash'></i>
                    <p>No pending student requests.</p>
                </td>
              </tr>";
    }
}
?>
