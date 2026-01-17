<?php
session_start();
include('database.php');

if (!isset($_SESSION['teacher_id'])) {
    die("Unauthorized access.");
}

$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id'];;

// Fetch class IDs registered by the teacher
$teacher_classes_query = "SELECT id FROM classes WHERE user_id = $user_id";
$teacher_classes_result = $connection->query($teacher_classes_query);

$class_ids = [];
while ($class = $teacher_classes_result->fetch_assoc()) {
    $class_ids[] = $class['id'];
}

$class_ids_string = implode(",", $class_ids);

// Fetch student requests
if (!empty($class_ids_string)) {
    $pending_students_query = "
        SELECT ps.id, ps.profile_picture, ps.full_name, c.class_name AS class_name, ps.gender, ps.date_created, ps.time_created
        FROM pending_students ps
        JOIN classes c ON ps.class_id = c.id
        WHERE ps.class_id IN ($class_ids_string)
        ORDER BY ps.date_created DESC, ps.time_created DESC
    ";
    $pending_students_result = $connection->query($pending_students_query);

    $output = '';
    if ($pending_students_result->num_rows > 0) {
        $index = 1;
        while ($student = $pending_students_result->fetch_assoc()) {
            $output .= "
                <tr>
                    <td>{$index}</td>
                    <td id='image'>
                        <div class='pic' style='background-image: url(\"{$student['profile_picture']}\");'></div>
                        <span>" . htmlspecialchars($student['full_name']) . "</span>
                    </td>
                    <td>" . htmlspecialchars($student['class_name']) . "</td>
                    <td>" . htmlspecialchars($student['gender']) . "</td>
                    <td>" . htmlspecialchars($student['date_created']) . "</td>
                    <td>" . htmlspecialchars($student['time_created']) . "</td>
                    <td id='row-status'>
    <button class='btn btn-approve' data-id='{$student['id']}' onclick='approveStudent(this)'>Accept</button>
    <button class='btn btn-reject' data-id='{$student['id']}' onclick='rejectStudent(this)'>Deny</button>
</td>

                </tr>
            ";
            $index++;
        }
    } else {
        $output .= "
            <tr>
                <td colspan='7' id='no-student'>
                    <i class='fa fa-user-slash'></i>
                    <p>No pending student requests.</p>
                </td>
            </tr>
        ";
    }

    echo $output;
}
?>