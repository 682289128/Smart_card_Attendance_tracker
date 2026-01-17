<?php
include 'database.php';
session_start();

// Initialize date and time for Cameroon
$currentTime = new DateTime('now', new DateTimeZone('Africa/Douala'));
$currentDate = $currentTime->format('Y-m-d');
$currentTimeString = $currentTime->format('H:i:s');

$time = $currentTime->format('H:i:s');
$none = "block";
$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id']; // Current logged-in user ID
$classes = $connection->query("SELECT id, class_name FROM classes WHERE user_id = $user_id");

// Get the profile picture from the database and display
$query = "SELECT profile_pic FROM users WHERE id = $user_id";
$result = $connection->query($query);
$profile_picture = ($result->num_rows > 0) ? $result->fetch_assoc()['profile_pic'] : 'path_to_default_image/default.jpg';

$students = [];
$subjects = [];
$class_id = '';
$subject_id = '';
$error_message = "";

// Define time intervals for attendance marking
$time_intervals = [
    ['start' => '08:00:00', 'end' => '10:00:00'],
    ['start' => '10:00:00', 'end' => '12:00:00'],
    ['start' => '12:00:00', 'end' => '12:59:00'],
    ['start' => '13:00:00', 'end' => '15:00:00'],
    ['start' => '15:00:00', 'end' => '17:00:00'],
    ['start' => '17:00:00', 'end' => '19:00:00'],
    ['start' => '19:00:00', 'end' => '21:00:00'],
    ['start' => '21:00:00', 'end' => '23:59:00']
];

// Determine if current time is within a valid attendance interval
function isWithinInterval($currentTime, $intervals) {
    foreach ($intervals as $interval) {
        if ($currentTime >= $interval['start'] && $currentTime < $interval['end']) {
            return $interval;
        }
    }
    return false;
}

$currentInterval = isWithinInterval($currentTimeString, $time_intervals);

// Handle attendance submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $none = "none";
    // Get class and subject from form submission
    $class_id = isset($_POST['class_id']) ? intval($_POST['class_id']) : 6;
    $subject_id = $_POST['subject_id'] ?? '';
    $attendance_date = $_POST['attendance_date'] ?? '';
    $attendance_time = $currentTime->format('H:i:s');

    // Check if attendance is within a valid interval
    if (!$currentInterval) {
        echo "<div class='DontMark' style='color:#fff;
        font-size:30px;
        font-weight:bold;
        background: #f96555de;
        padding:24px 20px;
        width:30%;
        position:absolute;
        left:33%;
        top:33%;
        font-family: Arial, sans-serif;
        box-shadow: 1px 1px 0px 0px rgba(0, 0, 0, 0.121);'>
        <i class='fas fa-bell' style='color:black;'></i>
        <p>Attendance can only be marked during class periods.</p>
        <button onclick='window.history.back()' style='cursor:pointer; width:30%;padding:10px;border-radius:4px;font-size:18px; font-weight:bold;border:none;background: #fFF;color:red;margin-left:33%;'>OK</button>
        </div>";
        exit;
    }

    // Fetch students for the selected class
    $student_result = $connection->query("SELECT id, full_name, gender, profile_picture FROM students WHERE class_id = $class_id");
    while ($student = $student_result->fetch_assoc()) {
        $students[$student['id']] = $student;
        
    }
    
    // Fetch subjects for the selected class
    $subject_result = $connection->query("SELECT id, subject_name FROM subjects WHERE class_id = $class_id");
    while ($subject = $subject_result->fetch_assoc()) {
        $subjects[] = $subject;
    }

    if (isset($_POST['students'])) {
        $messages = [];
        foreach ($_POST['students'] as $student_id => $status) {
            $interval_violated = false;

            // Check if the student has been marked within the current interval
            $stmt_check = $connection->prepare("SELECT attendance_time FROM attendance WHERE student_id = ? AND subject_id = ? AND class_id = ? AND attendance_date = ? ORDER BY attendance_time DESC LIMIT 1");
            $stmt_check->bind_param("iiis", $student_id, $subject_id, $class_id, $attendance_date);
            $stmt_check->execute();
            $stmt_check->bind_result($last_attendance_time);
            $stmt_check->fetch();
            $stmt_check->close();
            $_SESSION['student_id'] = $student_id;
            $student_name = $students[$student_id]['full_name'] ?? 'Student';
            // If the student has been marked within the current interval, display a warning
            if ($last_attendance_time >= $currentInterval['start'] && $last_attendance_time < $currentInterval['end']) {
                $timeLeft = strtotime($currentInterval['end']) - strtotime($currentTimeString);
                $minutesLeft = floor($timeLeft / 60);
                $messages[] = "Student has been marked. You can only mark again in {$minutesLeft} minutes.";
                $interval_violated = true;
            }

            // If no interval was violated, insert attendance
            if (!$interval_violated) {
                // Insert the attendance record
                $stmt = $connection->prepare("INSERT INTO attendance (user_id, student_id, subject_id, class_id, status, attendance_date, attendance_time) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("iiiisss",$user_id, $student_id, $subject_id, $class_id, $status, $attendance_date, $attendance_time);
                $stmt->execute();
                $stmt->close();
                $messages[] = "Attendance marked successfully!";

                     // Update days_present and attendance_percentage
            updateAttendanceStats($connection, $student_id, $attendance_date);    
        
            }

        }

        // Redirect to prevent form resubmission and display messages if any
        header("Location: Attendance.php?success=1&messages=" . urlencode(implode('; ', $messages)));
        exit;
    }
}

// Function to update attendance stats
function updateAttendanceStats($connection, $student_id, $attendance_date) {
    // Calculate days_present
    $stmt_present = $connection->prepare("SELECT COUNT(DISTINCT attendance_date) FROM attendance WHERE student_id = ? AND (status = 'present' OR status = 'late')");
    $stmt_present->bind_param("i", $student_id);
    $stmt_present->execute();
    $stmt_present->bind_result($days_present);
    $stmt_present->fetch();
    $stmt_present->close();

    // Update days_present in the students table
    $stmt_update_days = $connection->prepare("UPDATE students SET days_present = ? WHERE id = ?");
    $stmt_update_days->bind_param("ii", $days_present, $student_id);
    $stmt_update_days->execute();
    $stmt_update_days->close();

    // Calculate attendance_percentage
    $stmt_total = $connection->prepare("SELECT COUNT(*) FROM attendance WHERE student_id = ?");
    $stmt_total->bind_param("i", $student_id);
    $stmt_total->execute();
    $stmt_total->bind_result($total_attendance);
    $stmt_total->fetch();
    $stmt_total->close();
   
    $_SESSION['total_attendance'][$student_id] = $total_attendance;
     
    if ($total_attendance > 0) {
        $attendance_percentage = ($days_present / $total_attendance) * 100;

        // Update attendance_percentage in the students table
        $stmt_update_percentage = $connection->prepare("UPDATE students SET attendance_percentage = ? WHERE id = ?");
        $stmt_update_percentage->bind_param("di", $attendance_percentage, $student_id);
        $stmt_update_percentage->execute();
        $stmt_update_percentage->close();
    }
}



// Handle success message on redirect
$message = '';
if (isset($_GET['success']) && $_GET['success'] == 1) {
    if (isset($_GET['messages'])) {
        $messages = explode('; ', urldecode($_GET['messages']));
        foreach ($messages as $message) {
            echo "<div class='body-success-message'>
                    <div class='success' id='success-message'>
                    <i class='fas fa-check'></i>
                        {$message}
                    </div>
                </div>";

                echo "<script>
                setTimeout(function() {
                    document.getElementById('success').style.display = 'none';
                }, 4000);
            
                // Remove 'success' parameter from URL after showing the message
                if (window.history.replaceState) {
                    const url = new URL(window.location);
                    url.searchParams.delete('messages');
                    window.history.replaceState({}, document.title, url);
                }
              </script>";
                
        }
    } else {
        echo "<div class='body-success-message'>
                <div class='message' id='success-message'>
                   {$message}
                </div>
            </div>";

            // JavaScript to automatically remove the success message after a few seconds
    echo "<script>
    setTimeout(function() {
        document.getElementById('success-message').style.display = 'none';
    }, 4000);

    // Remove 'success' parameter from URL after showing the message
    if (window.history.replaceState) {
        const url = new URL(window.location);
        url.searchParams.delete('success');
        window.history.replaceState({}, document.title, url);
    }
  </script>";
    }

    if (!empty($error_message)){
        echo "<div class='body-success-message'>
        <div class='message' id='success-message'>
           {$error_message}
        </div>
    </div>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png">
    <link rel="stylesheet" href="./css/Attendance.css?v=1.0">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
    /* Basic styling for the page and success message */
    .error {
            color: red;
            bottom:0px;
        }
        .fa-check{
            font-size:32px;
        }
        .success{
            position: absolute;
            z-index: 100;
            left:25%;
            top:60%;
            padding:16px;
            background-color: #269E42;
            box-shadow:1px 1px 1px 1px #01010146;
            color: #fff;
            font-size: 32px;
            border-radius: 4px;
            opacity: 1;
            transition: opacity 15s ease-in-out;
            animation: fadeInOut 10s forwards;           
        }
        .message {
            position: absolute;
            z-index: 100;
            left:30%;
            top:60%;
            padding: 12px;
            display:none;
            background-color: #fff;
            box-shadow:1px 1px 1px 1px #01010146;
            color: #4caf50;
            font-size: 24px;
            border-radius: 4px;
            opacity: 1;
            transition: opacity 8s ease-in-out;
            animation: fadeInOut 4s forwards;
        }

        /* Animation for fading in and out */
        @keyframes fadeInOut {
            0% { opacity: 0; }
            10% { opacity: 1; }
            80% { opacity: 1; }
            100% { opacity: 0; }
        }
        .Initial-message{
            position: absolute;
            top:40%;
            left:47%;
            flex-direction:column;
            display:flex;
            justify-content:center;
            align-items:center;
            img{
                margin-left: 32px;
            }
            p{
                background-color:;
                font-size:30px;
                color:#08bd32;
                width: fit-content;
            }
        }

    </style>
</head>
<body>
    <main>
        <div class="logo">
            <img src="../Images/green logo.png" width="70px">
            <span class="span">Smart Attendance<br>System</span>
            <aside>
                <a href="./dashboard.php"><i class="fas fa-tachometer"></i><span>Get Started</span></a>
                <a href="./report.php"><i class="fas fa-file-alt"></i><span>Dashboard</span></a>
                <a href="./Attendance.php" class="active"><i class="fas fa-clipboard"></i><span>Take Attendance</span></a>
                <a href="./student.php"><i class="fas fa-users-cog"></i><span>All Students</span></a>
                <a href="./student_complaint.php"><i class="fas fa-cogs"></i><span>Students complaints</span></a>
                <a href="./help-and-feedback.php"><i class="fas fa-question-circle"></i><span>Help/Support</span></a>
            </aside>
        </div>
        <a id="logout-btn" class="logout"><i class="fas fa-sign-out-alt"></i>Log out</a>
    </main>

    <section>
        <header>
            <h2>Attendance Management</h2>
            <div class="search-bar">
                <input type="text" name="" id="" placeholder="Search here..."><i class="fa fa-search"></i>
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
            <a class="active-link" href="Attendance.php">Manual Tracking</a>
            <a href="validate_attendance.php" class="smart-btn-link"><button class="smart-btn"><i class="fas fa-id-card"></i>Smart Card</button></a>
        </div>
        
        <div class="Initial-message" style="display:<?php echo $none; ?>;">
            <img src="../Images/check.png" width="55%">
            <p>Mark attendance here</p>
        </div>
    
        
        <div class="container">
            <form method="POST" action="Attendance.php" id="class_form">
                <div class="hero">
                    <div class="courses">
                        <label for="class_id">Select Specialty</label>
                        <select id="class_id" name="class_id" onchange="onClassChange()">
                            <option value="">-- Select Class --</option>
                            <?php while ($class = $classes->fetch_assoc()): ?>
                                <option value="<?php echo $class['id']; ?>" <?php if ($class_id == $class['id']) echo 'selected'; ?>>
                                    <?php echo $class['class_name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Only show the subject and student selection if a class is selected -->
                    <?php if ($class_id): ?>
                        <!-- Subject Selection Dropdown -->
                        <div class="courses">
                            <label for="subject_id">Select Subject</label>
                            <select id="subject_id" name="subject_id" required>
                                <option value="" disabled>-- Select Subject --</option>
                                <?php foreach ($subjects as $subject): ?> <!-- Changed variable name -->
                                    <option value="<?php echo $subject['id']; ?>" <?php if ($subject_id == $subject['id']) echo 'selected'; ?>>
                                        <?php echo $subject['subject_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Date and Time Selection -->
                        <div class="month">
                            <div class="select">
                                <label for="attendance_date">Select Date</label>
                                <input type="date" id="attendance_date" name="attendance_date" value="<?php echo $currentDate; ?>" required>
                            </div>
                        </div>
                        <div class="Time">
                            <div class="select">
                                <label for="attendance_time">Select Time</label>
                                <input type="time" id="attendance_time" name="attendance_time" value="<?php echo $time;?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="content">
                        <div class="statistics">
                            <div class="mark-attendance">
                            <i class="fas fa-check"></i>&nbsp;&nbsp;Take Attendance Here
                            </div>
                        
                            <button type="button" class="toggle-btn" onclick="openNav()">☰</button>
                            <div id="MyNav" class="overlay">
                            <button type="button" class="closebtn" onclick="CloseNav()"><i class="fas fa-times"></i></button>
                            <div class="overlay-content">
                            <h3>Actions</h3>
                                <button class="action-btn" onclick="markAll('present')">Mark All Present</button>
                                <button class="action-btn" onclick="markAll('absent')">Mark All Absent</button>
                                <button class="action-btn" onclick="markAll('late')">Mark All Late</button>                             </div>
                            </div>   
                        </div>
                        
                        
                        <!-- Student Display -->
                        <div class="main-box">
                            <p class="Alphabetical-order"></p>
                            <div class="sub-content">
                                <?php foreach ($students as $student): ?>
                                    <div class="box">
                                    <div class="image" style=" background-image: url('<?php echo $student['profile_picture']; ?>') " >
                                            <img class="img" src="../Images/male-student-icon-png_251938 1.png" width="100%" style="display: <?Php echo ($student['profile_picture']) ? 'none' : 'block'; ?>;" alt="">
                                    </div>
                                        <span><?php echo $student['full_name']; ?> - <span class="gender"><?php echo $student['gender']; ?></span></span>
                                        <div class="form">
                                            <div class="attendance-option">
                                                <label for="" class="option">
                                                    <input type="radio" name="students[<?php echo $student['id']; ?>]" value="present" >
                                                    <span class="circle p">P</span>
                                                </label>
                                                <label for="" class="option">
                                                    <input type="radio" name="students[<?php echo $student['id']; ?>]" value="absent" >
                                                    <span class="circle A">A</span>
                                                </label>
                                                <label for="" class="option">
                                                    <input type="radio" name="students[<?php echo $student['id']; ?>]" value="late" >
                                                    <span class="circle L">L</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="btns">
                            <button type="submit" class="save-btn" value="Submit Attendance">Save</button>
                            <button type="reset" class="refresh-btn">Refresh</button>
                        </div>
                        
                    </div>
                    <?php endif; ?>
                </form>
            </div>


            <!-- Logout Confirmation Card -->
<div id="logout-container" class="logout-container">
    <div id="logout-card" class="logout-card">
        <div class="logout-content">
            <h3>Are you sure you want to log out?</h3>
            <div class="logout-actions">
                <a href="#"><button id="confirm-logout" class="confirm-btn">Yes, Logout</button></a>
                <button id="cancel-logout" class="cancel-btn">Cancel</button>
            </div>
        </div>
    </div>
</div>
    </section>
    <div id="loading-container">
        <div class="loading-spinner">
            <span class="loading-text">loading</span>
        </div>
    </div>
    <script>
        
document.addEventListener("DOMContentLoaded", function () {
    const logoutBtn = document.getElementById("logout-btn");
    const logoutCard = document.getElementById("logout-container");
    const confirmLogout = document.getElementById("confirm-logout");
    const cancelLogout = document.getElementById("cancel-logout");

    // Show the logout confirmation card
    logoutBtn.addEventListener("click", function (event) {
        event.preventDefault(); // Prevent the default link behavior
        logoutCard.style.display = "block";
    });

    // Cancel logout
    cancelLogout.addEventListener("click", function () {
        logoutCard.style.display = "none";
    });

    // Confirm logout and redirect to PHP logout script
    confirmLogout.addEventListener("click", function () {
        window.location.href = "logout.php"; // Redirect to PHP script
    });
});



        document.addEventListener("DOMContentLoaded", function () {
    const loadingContainer = document.getElementById("loading-container");

    // Delay for links before navigating
    document.querySelectorAll("a").forEach(link => {
        if (link.href) {
            link.addEventListener("click", function (event) {
                event.preventDefault();
                loadingContainer.style.display = "flex";
                setTimeout(() => {
                    window.location.href = link.href;
                }, 1500);
            });
        }
    });

    // Delay for form submissions
    document.querySelectorAll("form").forEach(form => {
        form.addEventListener("submit", function () {
            loadingContainer.style.display = "flex";
        });
    });

    // Hide loading screen when the page fully loads
    window.addEventListener("load", function () {
        loadingContainer.style.display = "none";
    });
});


//Dropdown for menus
function goBack() {
            window.history.back();
        }

function openNav(){
    document.getElementById('MyNav').style.width = "20%";
}
function CloseNav(){
    document.getElementById('MyNav').style.width = "0%";
}

        // Simple JS to auto-submit the form when class is selected
        function onClassChange() {
            document.getElementById("class_form").submit();
        }
    
        function markAll(status) {
    const classId = document.querySelector('[name="class_id"]').value;
    const subjectId = document.querySelector('[name="subject_id"]').value;
    const attendanceDate = document.querySelector('[name="attendance_date"]').value;

    if (!classId || !subjectId || !attendanceDate) {
        alert('Please fill in the Class, Subject, and Date fields before marking attendance.');
        return;
    }

    // AJAX request
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "process_all_attendance.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            alert(xhr.responseText);
            
        }
    };
    xhr.send(`status=${status}&class_id=${classId}&subject_id=${subjectId}&attendance_date=${attendanceDate}`);
}

 
    </script>
</body>
</html>
