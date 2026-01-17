
<?php
session_start();
include('database.php');  // Include the database connection

$total_attendance = isset($_SESSION['total_attendance']['$student_id']) ? $_SESSION['total_attendance']['$student_id'] : 0;
// Fetch the user's profile picture path from the database
// Get selected class ID from the GET request
$selected_class_id = isset($_GET['class_id']) ? $_GET['class_id'] : null;
$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id']; // Current logged-in user ID
// Check if the user is logged in and user ID is set in session\
echo $selected_class_id;
$count_query = "
        SELECT COUNT(*) AS total_pending
        FROM pending_students ps
        JOIN classes c ON ps.class_id = c.id
        WHERE c.user_id = $user_id
";
$count_result = $connection->query($count_query);
$count_row = $count_result->fetch_assoc();
$total_pending_students = $count_row['total_pending'] ?? 0;


$query = "SELECT profile_pic FROM users WHERE id = $user_id";
$result = $connection->query($query);

if($result->num_rows > 0){
    $row =$result->fetch_assoc();
    $profile_picture = $row['profile_pic']; 
}else{
    $profile_picture = 'path_to_default_image/default.jpg';
}

if (!isset($_SESSION['teacher_id'])) {
    die("Unauthorized access. Please log in.");
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending students S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/pending_student.css?v=1.2">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>

  #no-student{
    width: 100%;
    height:auto;
    font-size:24px;
    position:relative;
    bottom:360px;
    text-align:center;
    flex-direction:column;
    display:flex;
    align-items:center;
    justify-content:center;
    display:none;
    .fa-user-slash{
        font-size:200px;
        color:#269E42;
    }
    p{
        font-size:48px;
        color:red;
    }
    
  }
    </style>
</head>
<body>

 
    <main>
        <div class="logo">
            <img src="../Images/green logo.png" width="70px">
            <aside>
                <a href="./dashboard.php" ><i class="fas fa-tachometer"></i><span>Get Started</span></a>
                <a href="./report.php" ><i class="fas fa-file-alt"></i><span>Dashboard</span></a>
                <a href="./Attendance.php" ><i class="fas fa-clipboard"></i><span>Take Attendance</span></a>
                <a href="./student.php" class="active"><i class="fas fa-users-cog"></i><span>All Students</span></a>
                <a href="./setting.php" ><i class="fas fa-cogs"></i><span>Setting</span></a>
                <a href="./help-and-feedback.php" ><i class="fas fa-question-circle"></i><span>Help/Support</span></a>
            </aside>
        </div>
        <a href="" class="logout"><i class="fas fa-sign-out-alt"></i>Log out</a>
    </main>

    <section>
        <header>
            <h2>Students management</h2>
            <div class="search-bar">
                <input type="text" name="" id="searchInput" placeholder="Search students by name..." onkeyup="filterStudents()"><i class="fa fa-search"></i>
            </div>
            <div class="profile-section">
                <div class="profile-name">
                <div class="pictures image" style=" background-image: url('<?php echo $profile_picture; ?>') " >
                    <i class="fas fa-user" style="display: <?Php echo $profile_picture ? 'none' : 'block'; ?>;" ></i>
                </div>                 
                <p><?php echo $user_name; ?><br> <a href="./profile.php">Edit profile</a></p>
                </div>
             </div>
        </header>
        
        <div class="attendance_links">
            <a  href="student.php">View Students</a>
            <a class="active-link" href="pending_student.php">Validate Students</a>
        </div>

        <div class="container">
    <form method="POST" action="pending_student.php" id="class_form">
        <div class="content">
            <div class="statistics">
                <span class="number-requested"><?php echo $total_pending_students; ?></span>&nbsp;&nbsp;Permission Request
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Profile Picture & Name</th>
                        <th>Class/Specialty</th>
                        <th>Gender</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th id="status">Permission</th>
                    </tr>
                </thead>
                <tbody id="attendanceTable">
                    <?php if (isset($pending_students_result) && $pending_students_result->num_rows > 0): ?>
                        <?php $index = 1; ?>
                        <?php while ($student = $pending_students_result->fetch_assoc()): ?>
                            <tr data-id="<?php echo $student['id']; ?>">
                                <td><?php echo $index++; ?></td>
                                <td id="image">
                                    <div class="pic" style="background-image: url('<?php echo $student['profile_picture']; ?>');"></div>
                                    <span><?php echo htmlspecialchars($student['full_name']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($student['class_name']); ?></td>
                                <td><?php echo htmlspecialchars($student['gender']); ?></td>
                                <td><?php echo htmlspecialchars($student['date_created']); ?></td>
                                <td><?php echo htmlspecialchars($student['time_created']); ?></td>
                                <td id="row-status">
                                    <button type="button" class="btn btn-approve" onclick="approveStudent(<?php echo $student['id']; ?>)">Accept</button>
                                    <button type="button" class="btn btn-reject" onclick="rejectStudent(<?php echo $student['id']; ?>)">Deny</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" id="no-student">
                                <i class="fa fa-user-slash"></i>
                                <p>No pending student requests.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div class="btns">
                <button type="button" class="save-btn" onclick="acceptAll()">Accept all</button>
                <button type="button" class="refresh-btn" onclick="rejectAll()">Reject all</button>
            </div>
        </div>
    </form>
</div>

    </section>
    <!-- JavaScript to filter students based on search input -->
<script>

function fetchPendingStudents() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "fetch_pending_students.php", true);
    xhr.onload = function () {
        if (this.status === 200) {
            document.getElementById("attendanceTable").innerHTML = this.responseText;
        }
    };
    xhr.send();
}


// Fetch pending students every 10 seconds
setInterval(fetchPendingStudents, 10);


function approveStudent(button) {
    const studentId = button.getAttribute("data-id");

    // Send AJAX request to approve student
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "update_pending_student.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        if (this.status === 200) {
            alert(this.responseText); // Optional: Show success message
            button.closest("tr").remove(); // Remove the row from the table
        }
    };
    xhr.send("action=approve&student_id=" + studentId);
}

function rejectStudent(button) {
    const studentId = button.getAttribute("data-id");

    // Send AJAX request to reject student
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "update_pending_student.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        if (this.status === 200) {
            alert(this.responseText); // Optional: Show success message
            button.closest("tr").remove(); // Remove the row from the table
        }
    };
    xhr.send("action=reject&student_id=" + studentId);
}

function acceptAll() {
    event.preventDefault();
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "update_pending_student.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        if (this.status === 200) {
            document.getElementById("attendanceTable").innerHTML = this.responseText;
        }
    };
    xhr.send("action=approve_all");
}

function rejectAll() {
    event.preventDefault();
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "update_pending_student.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        if (this.status === 200) {
            document.getElementById("attendanceTable").innerHTML = this.responseText;
        }
    };
    xhr.send("action=reject_all");
} 
</script>
</body>
</html>