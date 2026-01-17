<!--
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
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student-Report S-tracker</title>
    <link rel="icon" href="../../Images/green logo.png" type="image/png">
    <link rel="stylesheet" href="./css/scan_history.css?v=1.0">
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
                <a href="./student_dashboard.php"><i class="fas fa-tachometer"></i><span>Dashboard</span></a>

                <!-- Enrollment Link (Hidden if 'hide_enrollment_link' is set) -->

            <a href="./scan_history.php" class="active"><i class="fas fa-tachometer"></i><span>Scan History</span></a>
            <a href="card_management.php"><i class="fas fa-tachometer"></i><span>Card Management</span></a>
            <a href="complain.php"><i class="fas fa-tachometer"></i><span>Submit Complaints</span></a>

            </aside>
        </div>
        <a id="logout-btn" class="logout"><i class="fas fa-sign-out-alt"></i>Log out</a>
    </main>

    <section>
        <header class="main-header">
        <h2>Scanning History</h2>
                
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

<div class="Main">

<div class="search-filter">
    <input type="text" id="search-bar" class="search-bar" placeholder="Search by subject..." onkeyup="filterTable()">
    <div class="filter-container" id="filter-container">
        <button class="all-button" onclick="showAll()">All</button>
        <button class="filter-button" onclick="toggleCalendar()">Filter by Date</button>
    </div>
</div>
        <!-- Attendance Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="attendance-table">

                </tbody>
            </table>
        </div>
    </div>
    

    
<!-- Calendar Pop-up -->
<div class="calendar-container" id="calendar-container">
    <div class="calendar-header">
        <button class="left" onclick="navigateYear(-1)">&lt;</button>
        <span id="calendar-year">2025</span>
        <button class="right" onclick="navigateYear(1)">&gt;</button>
    </div>
    <div class="calendar-months" id="calendar-months"></div>
    <div class="calendar-days" id="calendar-days"></div>
    <div class="error-message" id="calendar-error-message"></div>
</div>

<!-- Overlay to close calendar when clicked outside -->
<div class="overlay" id="overlay" onclick="closeCalendar()"></div>
</section>



<div id="notification-box" class="notification">
    <div class="notification-header">
        <i class="fa-solid fa-triangle-exclamation"></i> <!-- Warning Icon -->
        <span class="notification-title">Missed Scans</span>
        <button id="close-notification" class="notification-close" onclick="closeNotification()"><i class="fas fa-times"></i></button>
    </div>
    <div class="notification-body">
        <p>You missed scanning for the following classes Today;</p>
        <ul id="notification-list">

        </ul>
    </div>
</div>

<!-- Modal -->
<div class="modal" id="viewModal">
    <div class="modal-content">
        <h3>Scan Details</h3>
        <p><strong>Teacher:</strong> <span id="modal-teacher"></span></p>
        <p><strong>Subject:</strong> <span id="modal-subject"></span></p>
        <p><strong>Date:</strong> <span id="modal-date"></span></p>
        <p><strong>Scan Time:</strong> <span id="modal-time"></span></p>
        <p><strong>Class End Time:</strong> <span id="modal-end"></span></p>
        <p><strong>Status:</strong> <span id="modal-status"></span></p>
        <button class="close-btn" onclick="closeModal()">Close</button>
    </div>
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


<div id="loading-container">
        <div class="loading-spinner">
            <span class="loading-text">loading</span>
        </div>
    </div>

<script>
    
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

let currentYear = new Date().getFullYear();
let selectedMonth = null;
let selectedDates = new Set(); // Store selected dates

// Show calendar and months
function toggleCalendar() {
    document.getElementById("calendar-container").style.display = "block";
    document.getElementById("overlay").style.display = "block";
    generateCalendar(currentYear);
}

// Close calendar when clicking outside
function closeCalendar() {
    document.getElementById("calendar-container").style.display = "none";
    document.getElementById("overlay").style.display = "none";
}

// Navigate years
function navigateYear(direction) {
    currentYear += direction;
    generateCalendar(currentYear);
}

// Generate the calendar for a given year
function generateCalendar(year) {
    document.getElementById("calendar-year").textContent = year;

    const months = [
        "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"
    ];

    const monthsContainer = document.getElementById("calendar-months");
    monthsContainer.innerHTML = "";

    months.forEach((month, index) => {
        const monthButton = document.createElement("button");
        monthButton.textContent = month;
        monthButton.classList.add("month-button");

        if (selectedMonth === index) {
            monthButton.classList.add("selected-month");
        }

        monthButton.onclick = () => {
            selectedMonth = index;
            selectedDates.clear(); // Reset selected dates
            generateCalendar(year); // Re-render to highlight the selected month
            generateDays(year, index);
        };

        monthsContainer.appendChild(monthButton);
    });

    document.getElementById("calendar-days").innerHTML = "";
    document.getElementById("calendar-error-message").innerHTML = "";
}

// Generate days for the selected month
function generateDays(year, monthIndex) {
    const daysContainer = document.getElementById("calendar-days");
    daysContainer.innerHTML = "";

    const firstDayOfMonth = new Date(year, monthIndex, 1);
    const lastDayOfMonth = new Date(year, monthIndex + 1, 0);

    for (let i = 1; i <= lastDayOfMonth.getDate(); i++) {
        const dayButton = document.createElement("button");
        dayButton.textContent = i;

        const date = `${year}-${(monthIndex + 1).toString().padStart(2, '0')}-${i.toString().padStart(2, '0')}`;
        if (selectedDates.has(date)) {
            dayButton.classList.add("selected-day");
        }

        dayButton.onclick = () => toggleDateSelection(date, dayButton);
        daysContainer.appendChild(dayButton);
    }
}

// Toggle date selection (multiple selection)
function toggleDateSelection(date, button) {
    const tableBody = document.getElementById("attendance-table");

    if (selectedDates.has(date)) {
        selectedDates.delete(date);
        button.classList.remove("selected-day");
        removeRowsByDate(date);
    } else {
        if (selectedDates.size === 0) {
            tableBody.querySelectorAll("tr").forEach(row => row.style.display = "none");
        }

        selectedDates.add(date);
        button.classList.add("selected-day");
        showRowsByDate(date);
    }

    // ✅ Fix: Do NOT close the calendar when unselecting the last date
    if (selectedDates.size === 0) {
        showAll();
    }
}

// Show rows for a selected date
function showRowsByDate(date) {
    document.querySelectorAll("#attendance-table tr").forEach(row => {
        if (row.children[1].textContent === date) {
            row.style.display = "";
        }
    });
}

// Remove rows of a deselected date
function removeRowsByDate(date) {
    document.querySelectorAll("#attendance-table tr").forEach(row => {
        if (row.children[1].textContent === date) {
            row.style.display = "none";
        }
    });
}

// Show all records
function showAll() {
    document.querySelectorAll("#attendance-table tr").forEach(row => row.style.display = '');
}

// Filter table by subject
function filterTable() {
    const filter = document.getElementById("search-bar").value.toLowerCase();
    document.querySelectorAll("#attendance-table tr").forEach(row => {
        const subject = row.cells[0].textContent.toLowerCase();
        row.style.display = subject.includes(filter) ? '' : 'none';
    });
}

// Format date to (Mon, 17th, 2025)
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { weekday: "short", day: "numeric", year: "numeric" };
    let formattedDate = date.toLocaleDateString("en-US", options);

    // Add suffix (st, nd, rd, th)
    let day = date.getDate();
    let suffix = (day % 10 === 1 && day !== 11) ? "st" :
                 (day % 10 === 2 && day !== 12) ? "nd" :
                 (day % 10 === 3 && day !== 13) ? "rd" : "th";

    return formattedDate.replace(/\d+/, day + suffix);
}

// Modal
function openModal(teacher, subject, date, time, end, status) {
    document.getElementById("modal-teacher").textContent = teacher;
    document.getElementById("modal-subject").textContent = subject;
    document.getElementById("modal-date").textContent = formatDate(date);
    document.getElementById("modal-time").textContent = time;
    document.getElementById("modal-end").textContent = end;
    document.getElementById("modal-status").textContent = status;
    document.getElementById("viewModal").style.display = "block";
}

function closeModal() {
    document.getElementById("viewModal").style.display = "none";
}

// Initialize calendar
generateCalendar(currentYear);

document.addEventListener("DOMContentLoaded", function () {
    fetchAttendanceRecords();
    setInterval(fetchData, 100);
});





// Format date to (Mon, 17th, 2025)
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { weekday: "short", day: "numeric", month: "long", year: "numeric" };

    let formattedDate = date.toLocaleDateString("en-US", options);
    let day = date.getDate();
    let suffix = getDaySuffix(day);

    return formattedDate.replace(/\d+/, day + suffix);
}

// Add suffix to date (1st, 2nd, 3rd, etc.)
function getDaySuffix(day) {
    if (day >= 11 && day <= 13) return "th";
    switch (day % 10) {
        case 1: return "st";
        case 2: return "nd";
        case 3: return "rd";
        default: return "th";
    }
}

function fetchAttendanceRecords() {
    fetch('fetch_scan_history.php')
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.error(data.error);
                return;
            }

            const tableBody = document.getElementById("attendance-table");
            tableBody.innerHTML = "";

            data.forEach(record => {
                const row = document.createElement("tr");

                row.innerHTML = `
                    <td>${record.subject_name}</td>
                    <td>${record.attendance_date}</td>
                    <td class="status-${record.status.toLowerCase()}">${record.status}</td>
                    <td>
                        <button class="viewBtn" onclick="openModal('${record.teacher_name}', '${record.subject_name}', '${record.attendance_date}', '${record.attendance_time}', '${record.final_scan}', '${record.status}')">
                            View
                        </button>
                    </td>
                `;

                tableBody.appendChild(row);
            });
        })
        .catch(error => console.error("Error fetching attendance:", error));

}





let fetchInterval;

document.addEventListener("DOMContentLoaded", function () {
    fetchMissedScans(); // Initial fetch
    fetchInterval = setInterval(fetchMissedScans, 5000); // Fetch every 5 seconds

    document.getElementById("close-notification").addEventListener("click", function (){
        hideNotification();
        stopFetching();   
    });
});

function fetchMissedScans() {
    fetch("./fetch_missed_scans.php")
        .then(response => {
            if (!response.ok) {
                throw new Error("Failed to fetch data");
            }
            return response.json();
        })
        .then(missedScans => {
            if (Array.isArray(missedScans) && missedScans.length > 0) {
                displayNotification(missedScans);
            } else {
                hideNotification(); // Hide notification when no missed scans
            }
        })
        .catch(error => console.error("Error fetching missed scans:", error));
}

function displayNotification(missedScans) {
    const notificationBox = document.getElementById("notification-box");
    const notificationList = document.getElementById("notification-list");

    notificationList.innerHTML = ""; // Clear previous notifications

    missedScans.forEach(scan => {
        const listItem = document.createElement("li");
        listItem.textContent = `${scan.subject} - ${formatDate(scan.date)}`;
        notificationList.appendChild(listItem);
    });

    notificationBox.classList.remove("hidden"); // Show the notification
}

function hideNotification() {
    const notificationBox = document.getElementById("notification-box");
    if (!notificationBox.classList.contains("hidden")) {
        notificationBox.style.animation = "fadeOut 0.5s ease-in-out";
        setTimeout(() => {
            notificationBox.classList.add("hidden");
            notificationBox.style.animation = ""; // Reset animation
        }, 500);
    }
}

function stopFetching(){
    clearInterval(fetchInterval);
}

function formatDate(date) {
    const options = { year: "numeric", month: "long", day: "numeric" };
    return new Date(date).toLocaleDateString("en-US", options);
}

</script>
</body>
</html>