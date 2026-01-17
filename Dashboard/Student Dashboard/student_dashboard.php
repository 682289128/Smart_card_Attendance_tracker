<?php
// Ensure error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'database.php';
session_start();


$user_name = $_SESSION['student_full_name'];
$user_id = $_SESSION['student_id']; // Current logged-in user ID
$student_id = $user_id;

$currentTime = new DateTime('now', new DateTimeZone('Africa/Douala'));
$currentDate = $currentTime->format('Y-m-d');

$spacePos = strpos($user_name, ' ');

  if ($spacePos !== false) {
    $firstName = substr($user_name, 0, $spacePos);
    $lastName = substr($user_name, $spacePos + 1);
  } else {
    $firstName = $user_name;
    $lastName = '';
  }



// Fetch profile picture from the database
$query = "SELECT profile_picture FROM students WHERE student_accounts_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $profile_picture = '../uploads/' . $row['profile_picture'];
    
    // Check if the file exists
    if (!file_exists($profile_picture) || empty($row['profile_picture'])) {
        $profile_picture = 'path_to_default_image/default.jpg';
    }
} else {
    $profile_picture = 'path_to_default_image/default.jpg';
}

// Close statement 
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student-Report S-tracker</title>
    <link rel="icon" href="../../Images/green logo.png" type="image/png">
    <link rel="stylesheet" href="./css/student_dashboard.css?v=1.1">
    <link rel="stylesheet" href="../../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
        .h3{
            position: relative;
            right: 200px;
            font-size:24px;
            font-weight:normal;
        }
    </style>
</head>
<body>

 
    <main>
        <div class="logo">
            <img src="../../Images/green logo.png" width="80px">
            <span class="span">Smart Attendance<br>System</span>
            <aside>
                <a href="./student_dashboard.php" class="active"><i class="fas fa-tachometer"></i><span>Dashboard</span></a>

                <!-- Enrollment Link (Hidden if 'hide_enrollment_link' is set) -->
                <a href="./student-registration.php?user_name=<?php echo $_SESSION['student_full_name'];?>&email=<?php echo $_SESSION['email'];?>"
                    id="enrollment-link"
                style="<?php echo isset($_SESSION['hide_enrollment_link']) && $_SESSION['hide_enrollment_link'] ? 'display: none;' : ''; ?>">
                <i class="fas fa-user-plus"></i>
            </a>
            <a href="./scan_history.php" ><i class="fas fa-tachometer"></i><span>Scan History</span></a>
            <a href="card_management.php"><i class="fas fa-tachometer"></i><span>Card Management</span></a>
            <a href="complain.php"><i class="fas fa-tachometer"></i><span>Submit Complaints</span></a>

            </aside>
        </div>
        <a id="logout-btn" class="logout"><i class="fas fa-sign-out-alt"></i>Log out</a>
    </main>

    <section>
        <header class="main-header">
        <h2>Student Dashboard</h2>

            <div class="profile-section">
                <div class="profile-name">
                <div class="pictures image" style="background-image: url('<?php echo $profile_picture; ?>');">
                    <i class="fas fa-user" style="display: <?php echo file_exists($profile_picture) && !empty($row['profile_picture']) ? 'none' : 'block'; ?>;"></i>
                </div>                 
                <p><?php echo $user_name; ?><br> <a href="../studentProfile.php?student_id=<?php echo $_SESSION['student_id']; ?>">Edit profile</a></p>
                </div>
             </div>
        </header>
        <header class="test-header">

        </header>


        <?php   if(!isset($_SESSION['welcome'])){$_SESSION['welcome'] = "";}else{
            echo $_SESSION['welcome'];
        } ?>

            <span><?php echo $_SESSION['welcome']; ?>
        </div>
        <?php unset($_SESSION['welcome']); ?>
    <div class="card">
        <div class="chart">
            <h2 class="hello">Welcome, <?php echo $firstName; ?>! Your Presence matters! Let's make today count!</h2>
        </div>
        <div class="header">
    <p class="subheading">
        <span class="teacher">Student's Dashboard</span>
        <span>Your centralized hub for tracking Your attendance and performance.</span>
    </p>
    <div class="stats">
        <div class="stat-card">
            <h2 id="students-count">0</h2>
            <p>Students Enrolled</p>
        </div>
        <div class="stat-card">
            <h2 id="attendance-rate">0%</h2>
            <p>Attendance Rate</p>
        </div>
    </div>
</div>
    </div>
</div>

<?php if (isset($_SESSION['welcome_message'])): ?>
        <div class="notifyBox">
            <div class="welcome_message"><?php echo $_SESSION['welcome_message']; ?></div>
            <i class="fas fa-arrow-right"></i>
            <?php unset($_SESSION['welcome_message']); ?>
        </div>
    <?php endif; ?>


<!--Upload image message-->

<?php if (isset($_SESSION['uploadPicture_message'])): ?>
        <div class="PictureNotifyBox">
            <div class="welcome_message"><?php echo $_SESSION['uploadPicture_message']; ?></div>
            <i class="fas fa-arrow-up"></i>
            <?php unset($_SESSION['uploadPicture_message']); ?>
    </div>
    <?php endif; ?>



<!-- Dashboard Cards -->
<div class="cards">
    <div class="card-box">
        <div class="sub-card">
            <h3 id="total-students">0</h3>
            <i class="fas fa-users"></i>
        </div>
        <p id="total-students-text">Total Attendance (0%)</p>
        <div class="progress-container">
            <div id="total-students-progress" class="progress-bar"></div>
        </div>
    </div>
    <div class="card-box">
        <div class="sub-card">
            <h3 id="present-count">0</h3>
            <i class="fas fa-user-check"></i>
        </div>
        <p id="present-text">Total Days On Time (0%)</p>
        <div class="progress-container">
            <div id="present-progress" class="progress-bar "></div>
        </div>
    </div>
    <div class="card-box">
        <div class="sub-card">
            <h3 id="late-count">0</h3>
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <p id="late-text">Total Days Late (0%)</p>
        <div class="progress-container">
            <div id="late-progress" class="progress-bar"></div>
        </div>    
    </div>
    <div class="card-box">
        <div class="sub-card">
            <h3 id="absent-count">0</h3>
            <i class="fas fa-user-times"></i>
        </div>
        <p id="absent-text">Total Days Absent (0%)</p>
        <div class="progress-container">
            <div id="absent-progress" class="progress-bar"></div>
        </div>
    </div>
</div>

</div>


<div class="header-container">
      <h2>Today's Statistics</h2>
      <div class="time" id="current-time"></div>
</div>

<?php if (isset($_SESSION['success_message'])): ?>
        <div class="notify">
          <i class="fas fa-check"></i>
            <div class="success-message"><?php echo $_SESSION['success_message']; ?></div>
            <?php unset($_SESSION['success_message']); ?>
    </div>
    <?php endif; ?>

<div class="attendance-table">
    <div class="date-portion">
        <div class="date"><?php echo $currentDate; ?></div>
        <p>Your courses for today!</p> <!-- Display Student Name -->
    </div>
    <table>
      <thead>
        <tr>
          <th>Time</th>
          <th>Courses Today</th>
          <th>Times Attended</th>
          <th>Status</th>
          <th>Percent</th>
        </tr>
      </thead>
      <tbody>
      
      </tbody>
    </table>
  </div>

  <div id="attendance_container" class="student_box">
    <p class="sub"><i class="fas fa-check"></i>&nbsp;&nbsp; Your Attendance for Today</p>
    <div class="table-section">
    <table>
      <thead>
        <tr>
          <th>no</th>
          <th>Time</th>
          <th>Course</th>
          <th>Class</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
           
      </tbody>
    </table>
  </div>
</div>
</section>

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

<div id="loading-container">
        <div class="loading-spinner">
            <span class="loading-text">loading</span>
        </div>
    </div>
<script src="./studentDashboard.js"></script>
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

        function updateTime() {
      const now = new Date();
      const timeElement = document.getElementById('current-time');
      const hours = String(now.getHours()).padStart(2, '0');
      const minutes = String(now.getMinutes()).padStart(2, '0');
      const seconds = String(now.getSeconds()).padStart(2, '0');
      timeElement.textContent = `${hours}:${minutes}:${seconds}`;
    }

    // Update time every second
    setInterval(updateTime, 1000);
    updateTime();


     
document.addEventListener("DOMContentLoaded", function () {

    function fetchData() {
    // Create an AJAX request to fetch both total students and attendance data
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "fetch_statistics.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    // Define what happens on successful data submission
    xhr.onload = function () {
        if (xhr.status === 200) {
            try {
                const data = JSON.parse(xhr.responseText);
                
                if (data.error) {
                    console.error(data.error);  // Handle error from the PHP side (e.g., "Student not found")
                } else {
                    // Update the total students and attendance rate in the first section
                    document.getElementById("students-count").textContent = data.total_students;
                    document.getElementById("attendance-rate").textContent = data.attendance_rate + "%";

                    // Update student-specific attendance data
                    document.getElementById("total-students").textContent = data.total_attendance;
                    document.getElementById("present-count").textContent = data.on_time;
                    document.getElementById("late-count").textContent = data.late;
                    document.getElementById("absent-count").textContent = data.absent;

                    // Update text for each attendance status with percentage
                    document.getElementById("present-text").textContent = `Total Days On Time (${data.on_time_percentage}%)`;
                    document.getElementById("late-text").textContent = `Total Days Late (${data.late_percentage}%)`;
                    document.getElementById("absent-text").textContent = `Total Days Absent (${data.absent_percentage}%)`;
                    document.getElementById("total-students-text").textContent = `Total Attendance (${data.total_percentage}%)`;

                    // Update progress bars with respective colors
                    updateProgressBar("present-progress", data.on_time_percentage);
                    updateProgressBar("late-progress", data.late_percentage);
                    updateProgressBar("absent-progress", data.absent_percentage);
                    updateProgressBar("total-students-progress", data.total_percentage);
                }
            } catch (e) {
                console.error("Error parsing JSON:", e);
            }
        } else {
            console.error("Request failed with status:", xhr.status);
        }
    };

    // Send the request
    xhr.send();
}

    // Function to update progress bar width and color based on percentage
    function updateProgressBar(id, percentage) {
        const bar = document.getElementById(id);
        bar.style.width = percentage + "%";

        // Set background color based on percentage
        if (percentage <= 35) {
            bar.style.backgroundColor = "red";
        } else if (percentage <= 50) {
            bar.style.backgroundColor = "#ffeb3b";
        } else if (percentage <= 75) {
            bar.style.backgroundColor = "blue";
        } else {
            bar.style.backgroundColor = "green";
        }
    }
    fetchData();
    setInterval(fetchData, 100);
});






document.addEventListener("DOMContentLoaded", function () {
    function fetchAttendance() {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "fetch_student_statistics.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onload = function () {
            if (xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);

                    if (data.error) {
                        console.error(data.error);
                    } else {
                        const tbody = document.querySelector("#attendance_container table tbody");
                        tbody.innerHTML = ""; // Clear existing rows

                        
                        data.forEach((row, index) => {
                            const presentClass = row.status === "present" ? "highlight-green" : "";
                            const lateClass = row.status === "late" ? "highlight-orange" : "";
                            const absentClass = row.status === "absent" ? "highlight-red" : "";

                            const tr = document.createElement("tr");
                            tr.innerHTML = `
                                <td>${index + 1}</td>
                                <td>${row.time}</td>
                                <td>${row.subject_name}</td>
                                <td>${row.class_name}</td>
                                <td>
                                    <div class="status">
                                        <label class="present ${presentClass}">
                                            <input type="radio" name="status${index + 1}" value="Present" disabled ${row.status === 'present' ? 'checked' : ''}>
                                            <span class="P">P</span>
                                        </label>
                                        <label class="late ${lateClass}">
                                            <input type="radio" name="status${index + 1}" value="Late" disabled ${row.status === 'late' ? 'checked' : ''}>
                                            <span class="L">L</span>
                                        </label>
                                        <label class="absent ${absentClass}">
                                            <input type="radio" name="status${index + 1}" value="Absent" disabled ${row.status === 'absent' ? 'checked' : ''}>
                                            <span class="A">A</span>
                                        </label>
                                    </div>
                                </td>
                            `;
                            tbody.appendChild(tr);
                        });
                    }
                } catch (e) {
                    console.error("Error parsing JSON:", e);
                }
            } else {
                console.error("Request failed with status:", xhr.status);
            }
        };

        const today = new Date().toISOString().split("T")[0]; // Get today's date in YYYY-MM-DD format
        xhr.send(`date=${today}`);
    }

    // Fetch attendance data every 10 seconds
    fetchAttendance();
    setInterval(fetchAttendance, 100);
});


</script>
</body>
</html>