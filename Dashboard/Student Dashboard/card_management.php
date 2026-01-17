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
    <title>Student Complaint page</title>
    <link rel="icon" href="../../Images/green logo.png" type="image/png">
    <link rel="stylesheet" href="./css/card_management.css?v=1.0">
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

            <a href="./scan_history.php"><i class="fas fa-tachometer"></i><span>Scan History</span></a>
            <a href="" class="active"><i class="fas fa-tachometer"></i><span>Card Management</span></a>
            <a href="complain.php"><i class="fas fa-tachometer"></i><span>Submit Complaints</span></a>


            </aside>
        </div>
        <a href="" class="logout"><i class="fas fa-sign-out-alt"></i>Log out</a>
    </main>

    <section>
        <header class="main-header">
        <h2>Smart Card Management</h2>
                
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
    <div class="container">

     <div class="Card-image">
        <!-- Smart Card Image Section -->
        <div class="card-image-section">
            <h3>Smart Card</h3>
        </div>

        <!-- Card Details Section -->
        <div class="card">
            <span class="head">Your Card Details</span class="head">
            <div class="card-details">
                <p>
                    <strong>Card ID</strong> 
                    <span id="cardID">SC-123456</span>
                </p>
                <p>
                    <strong>Registration Date</strong> 
                    <span id="regDate">March 1, 2025</span>
                </p>
                <p title="Currently active">
                    <strong>Status</strong> 
                    <span id="cardStatus" class="badge active-2">Active</span>
                </p>
            </div>
        </div>
    </div>

        <!-- Request Replacement Section -->
        <div class="request-section">
            <span class="sub-title">Card Usage Statistics</span>
            <div class="request-btn">
                <button id="requestBtn" class="btn">Request New Card</button><br>
                <span class="request-status" id="requestStatus">No pending requests</span>
            </div>
        </div>

        <div class="sub-container">
        <div class="card-section">
            <div class="card-usage">
                <table class="usage-table">
                    <thead>
                        <tr>
                            <th>Subjects</th>
                            <th>Total scans</th>
                            <th>Present</th>
                            <th>Late</th>
                            <th>Absent</th>
                        </tr>
                    </thead>
                    <tbody id="usageData">
                        <!-- Data will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>

            <div class="card-activity">
                <span class="log-title">Card Activity Log</span class="log-title">
                <div class="activity-list" id="activityData">
                    <!-- Activity data will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>

      
    <!-- Confirmation Modal -->
    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <p class="sub">Confirm Request</p>
            <p>Are you sure you want to request a new card? Your current card will be deactivated.</p>
            <div class="modal-buttons">
                <button class="btn cancel-btn" onclick="closeModal()">Cancel</button>
                <button class="btn danger-btn" id="confirmRequest">Yes, Request</button>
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





document.addEventListener("DOMContentLoaded", function () {
    let requestBtn = document.getElementById("requestBtn");
    let requestStatus = document.getElementById("requestStatus");
    let confirmRequestBtn = document.getElementById("confirmRequest");
    let modal = document.getElementById("confirmModal");

    let requestInProgress = false; // Prevents multiple requests

    requestBtn.addEventListener("click", function () {
        if (!requestInProgress) {
            modal.style.display = "flex";
        }
    });

    confirmRequestBtn.addEventListener("click", function () {
        requestInProgress = true;
        requestBtn.disabled = true;
        requestBtn.style.opacity = "0.6";
        requestStatus.innerHTML = '<span style="color: orange;">Request Pending...</span>';
        closeModal();
    });
});

function closeModal() {
    document.getElementById("confirmModal").style.display = "none";
}





document.addEventListener("DOMContentLoaded", function () {
    // Sample Data
    const usageData = [

    ];

    const activityData = [

    ];

    // Populating Card Usage Statistics
    const usageTable = document.getElementById("usageData");
    usageData.forEach(item => {
        const row = document.createElement("tr");
        row.innerHTML = `
            <td class="first-column">${item.subject}</td>
            <td>${item.total_scan}</td>
            <td>${item.present}</td>
            <td>${item.late}</td>
            <td>${item.absent}</td>
        `;
        usageTable.appendChild(row);
    });

    // Populating Card Activity Log
    const activityList = document.getElementById("activityData");
    activityData.forEach(item => {
        const activityItem = document.createElement("div");
        activityItem.classList.add("activity-item");
        activityItem.innerHTML = `
            <span>${item.action}</span>
            <span class="activity-time">${item.time}</span>
        `;
        activityList.appendChild(activityItem);
    });
});


</script>
<script src="./card_management.js"></script>
</body>
</html>