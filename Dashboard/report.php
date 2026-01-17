<?php
include 'database.php';
session_start();

$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id'];; // Current logged-in user ID

// Get the profile picture from the database and display
$query = "SELECT profile_pic FROM users WHERE id = $user_id";
$result = $connection->query($query);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $profile_picture = $row['profile_pic']; 
} else {
    $profile_picture = 'path_to_default_image/default.jpg';
}
?>

<!-- HTML content continues as per your original structure -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png">
    <link rel="stylesheet" href="./css/report.css?v=1.1">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <script src="./dashboard.js"></script>
</head>
<body>


    <main>
        <div class="logo">
            <img src="../Images/green logo.png" width="70px">
            <span class="span">Smart Attendance<br>System</span>
            <aside>
                <a href="./dashboard.php" ><i class="fas fa-tachometer"></i><span>Get Started</span></a>
                <a href="./report.php" class="active"><i class="fas fa-file-alt"></i><span>Dashboard</span></a>
                <a href="./Attendance.php" ><i class="fas fa-clipboard"></i><span>Take Attendance</span></a>
                <a href="./student.php" ><i class="fas fa-users-cog"></i><span>All Students</span></a>
                <a href="./student_complaint.php" ><i class="fas fa-cogs"></i><span>Students complaints</span></a>
                <a href="./help-and-feedback.php" ><i class="fas fa-question-circle"></i><span>Help/Support</span></a>
            </aside>
        </div>
        <a id="logout-btn" class="logout"><i class="fas fa-sign-out-alt"></i>Log out</a>
    </main>

    <section>
        <header>
            <div class="dashboard-header">
                <div class="right-section-head">
                    <div class="left-section-head">Admin's Dashboard</div><span></span>
                    <div class="center-section-head"></div>
                </div>
                <i class="fas fa-bell notification-icon"></i>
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
     
    <div class="content">
        <div class="dashboard">
            <h2>Dashboard</h2>
            <p><a class="a" href="../Dashboard/dashboard.php">Home</a> / <a class="highlight" href="">Dashboard</a></p>
<!-- Attendance Selection Section -->
<form action="" id="filterForm">
    <div class="attendance-filters">
        <div class="filter">
            <label for="class">Select Class:</label>
            <select id="class" name="class">
                <option value="">Loading classes...</option>
            </select>
        </div>
        <div class="filter">
            <label for="subject">Select Subject:</label>
            <select id="subject" name="subject">
                <option value="">Select a class first</option>
            </select>
        </div>
        <div class="filter datefilter">
            <label for="date">Select Date:</label>
            <input type="date" id="date" name="date">
        </div>
        <button class="view-report-btn" type="button" id="view-report-btn">View Report</button>
    </div>
</form>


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

<!-- Dashboard Cards -->
<div class="cards">
    <div class="card">
        <div class="sub-card">
            <h3 id="total-students">0</h3>
            <i class="fas fa-users"></i>
        </div>
        <p id="total-students-text">No attendance yet (0%)</p>
        <div class="progress-container">
            <div id="total-students-progress" class="progress-bar"></div>
        </div>
    </div>
    <div class="card">
        <div class="sub-card">
            <h3 id="present-count">0</h3>
            <i class="fas fa-user-check"></i>
        </div>
        <p id="present-text">No attendance yet (0%)</p>
        <div class="progress-container">
            <div id="present-progress" class="progress-bar "></div>
        </div>
    </div>
    <div class="card">
        <div class="sub-card">
            <h3 id="late-count">0</h3>
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <p id="late-text">No attendance yet (0%)</p>
        <div class="progress-container">
            <div id="late-progress" class="progress-bar"></div>
        </div>    
    </div>
    <div class="card">
        <div class="sub-card">
            <h3 id="absent-count">0</h3>
            <i class="fas fa-user-times"></i>
        </div>
        <p id="absent-text">No attendance yet (0%)</p>
        <div class="progress-container">
            <div id="absent-progress" class="progress-bar"></div>
        </div>
    </div>
</div>

</div>


<div class="header">
        <p class="subheading">
            <span class="teacher">Admin's Dashboard</span>
            <span>Your centralized hub for tracking student attendance and performance.</span>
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

<div class="header-container">
    <!-- Left Section -->
    <div class="left-section">
      <h2>Today's Attendance</h2>
      <div class="time" id="current-time"></div>
    </div>

    <!-- Right Section -->
    <div class="right-section">
      <!-- Search Bar -->
<div class="search-bar">
  <input type="text" id="search-bar" placeholder="Search students..." autofocus>
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85Zm-5.442 1.09a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11Z"/>
  </svg>
</div>

<!-- Sort Dropdown -->
<div class="sort-dropdown">
  <select id="sort-dropdown">
    <option value="time">Sort by Time</option>
    <option value="name">Sort by Name</option>
  </select>
</div>
</div>
</div>

    <!--TABLE and date section-->
<div class="container">
    <!-- Table Section -->
  <!-- Table Section -->
  <div class="table-section">
    <table>
      <thead>
        <tr>
          <th>no</th>
          <th>Profile & Name</th>
          <th>Time</th>
          <th>Course</th>
          <th>Class</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
      <!--Javascript Dynamically Load students-->
      </tbody>
    </table>
  </div>


    <div class="calendar-section">
        <div class="calendar">
          <div class="calendar-header">
            <button id="prev-month">&lt;</button>
            <h3 id="month-year"></h3>
            <button id="next-month">&gt;</button>
          </div>
          <div class="days">
            <span>Sun</span>
            <span>Mon</span>
            <span>Tue</span>
            <span>Wed</span>
            <span>Thu</span>
            <span>Fri</span>
            <span>Sat</span>
          </div>
          <div class="dates" id="dates"></div>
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


    const calendar = {
      currentDate: new Date(),
      generateCalendar: function () {
        const monthYear = document.getElementById("month-year");
        const dates = document.getElementById("dates");
        const firstDay = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), 1);
        const lastDay = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() + 1, 0);
        
        // Update header
        const options = { month: "long", year: "numeric" };
        monthYear.textContent = this.currentDate.toLocaleDateString(undefined, options);
  
        // Clear previous dates
        dates.innerHTML = "";
  
        // Add empty cells for days before the first day of the month
        for (let i = 0; i < firstDay.getDay(); i++) {
          dates.innerHTML += `<span class="inactive"></span>`;
        }
  
        // Add all days of the month
        for (let i = 1; i <= lastDay.getDate(); i++) {
          const today = new Date();
          const isToday =
            i === today.getDate() &&
            this.currentDate.getMonth() === today.getMonth() &&
            this.currentDate.getFullYear() === today.getFullYear();
  
          dates.innerHTML += `<span class="${isToday ? "active" : ""}">${i}</span>`;
        }
      },
      prevMonth: function () {
        this.currentDate.setMonth(this.currentDate.getMonth() - 1);
        this.generateCalendar();
      },
      nextMonth: function () {
        this.currentDate.setMonth(this.currentDate.getMonth() + 1);
        this.generateCalendar();
      },
    };
  
    // Initialize Calendar
    calendar.generateCalendar();
  
    // Add event listeners for navigation buttons
    document.getElementById("prev-month").addEventListener("click", () => calendar.prevMonth());
    document.getElementById("next-month").addEventListener("click", () => calendar.nextMonth());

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
    fetchClasses();
    fetchDashboardStats();
});

function fetchClasses() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "dashboard_process.php", true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            const data = JSON.parse(xhr.responseText);
            const classDropdown = document.getElementById("class");
            classDropdown.innerHTML = ""; // Clear existing options

            // Populate classes
            data.classes.forEach(cls => {
                const option = document.createElement("option");
                option.value = cls.id;
                option.textContent = cls.name;
                classDropdown.appendChild(option);
            });

            // Automatically fetch subjects for the first class
            if (data.classes.length > 0) {
                fetchSubjects(data.classes[0].id);
            }
        } else {
            console.error("Failed to fetch classes");
        }
    };
    xhr.send();
}

function fetchSubjects(classId) {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", `dashboard_process.php?class_id=${classId}`, true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            const data = JSON.parse(xhr.responseText);
            const subjectDropdown = document.getElementById("subject");
            subjectDropdown.innerHTML = ""; // Clear existing options

            // Populate subjects
            data.subjects.forEach(subject => {
                const option = document.createElement("option");
                option.value = subject.id;
                option.textContent = subject.name;
                subjectDropdown.appendChild(option);
            });
        } else {
            console.error("Failed to fetch subjects");
        }
    };
    xhr.send();
}

document.getElementById("class").addEventListener("change", function () {
    const classId = this.value;
    if (classId) {
        fetchSubjects(classId);
    }
});

function fetchDashboardStats() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "dashboard_process.php?fetch_stats=true", true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            const data = JSON.parse(xhr.responseText);
            document.getElementById("students-count").textContent = data.studentsCount;
            document.getElementById("attendance-rate").textContent = data.attendanceRate + "%";
        } else {
            console.error("Failed to fetch dashboard stats");
        }
    };
    xhr.send();
}

  </script>
  <script src="./fetch_report_onclick.js"></script>
</body>
</html>