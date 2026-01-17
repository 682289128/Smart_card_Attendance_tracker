<?php
// Include the database connection file
include ('database.php'); // Adjust the path as necessary

// Start the session
session_start();

// Initialize error messages
$error = "";
$error_desc = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ensure email and password are set
    if (isset($_POST['email']) && isset($_POST['password'])) {
        // Escape input values to prevent SQL injection
        $email = mysqli_real_escape_string($connection, $_POST['email']);
        $password = mysqli_real_escape_string($connection, $_POST['password']);

        // Query to check if the user exists in the teachers table
        $teacherQuery = "SELECT * FROM users WHERE email = '$email' AND user_type = 'teacher'";
        $teacherResult = mysqli_query($connection, $teacherQuery);

        // Query to check if the user exists in the students table
        $studentQuery = "SELECT * FROM student_accounts WHERE email = '$email' AND user_type = 'student'";
        $studentResult = mysqli_query($connection, $studentQuery);

        // Check if the email belongs to a teacher
        if (mysqli_num_rows($teacherResult) > 0) {
            // Teacher found
            $user = mysqli_fetch_assoc($teacherResult);

            // Verify the password
            if ($user && password_verify($password, $user['password'])) {
                // Set session variables for teacher
                $_SESSION['teacher_id'] = $user['id']; // Unique session key for teachers
                $_SESSION['teacher_email'] = $user['email'];
                $_SESSION['teacher_name'] = $user['full_name'];

                // Redirect to the teacher dashboard
                $_SESSION['welcome'] = "<div class='welcome' id='welcome'>
                <span>Welcome back to your dashbaord</span>
            </div>";
                header("Location: http://localhost/Desktop%20View/Dashboard/dashboard.php");
                exit();
            } else {
                $error = "Invalid password. Try again.";
                $error_desc = "Please ensure your password is correct and try again. If you have forgotten your password, click the 'Forgot password' option to reset it.";
            }
        } 
        // Check if the email belongs to a student
        elseif (mysqli_num_rows($studentResult) > 0) {
            // Student found
            $student = mysqli_fetch_assoc($studentResult);

            // Verify the password
            if ($student && password_verify($password, $student['password'])) {
                // Set session variables for student
                $_SESSION['student_id'] = $student['id'];
                $_SESSION['email'] = $student['email'];
                $_SESSION['student_full_name'] = $student['name'];

                if($student['has_enrolled'] == 1){
                    $_SESSION['hide_enrollment_link'] = true;
                }else{
                    $_SESSION['hide_enrollment_link'] = false;
                }

                // Redirect to the student dashboard
                $_SESSION['welcome'] = "<div class='welcome' id='welcome'>
            <span>Welcome back to your dashbaord</span>
        </div>";
                header("Location: http://localhost/Desktop%20View/Dashboard/Student Dashboard/student_dashboard.php");
                exit();
            } else {
                $error = "Invalid password. Try again.";
                $error_desc = "Please ensure your password is correct and try again. If you have forgotten your password, click the 'Forgot password' option to reset it.";
            }
        } else {
            // Neither teacher nor student found
            $error = "Email not found.";
            $error_desc = "Ensure the email address you entered is correct. If you don’t have an account, sign up to get started.";
        }
    } else {
        $error = "Email and Password are required.";
        $error_desc = "Please enter your email address and password to log in.";
    }

    // Store the error messages in the session for display on the login page
    $_SESSION['error'] = $error;
    $_SESSION['error_desc'] = $error_desc;

    // Redirect back to the login page
    header("Location: login.php");
    exit();
}

// Close the database connection
mysqli_close($connection);
?>
