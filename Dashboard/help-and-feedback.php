<?php
session_start();
include('database.php');  // Include the database connection

// Fetch the user's profile picture path from the database

$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id']; // Current logged-in user ID
// Check if the user is logged in and user ID is set in session\

$query = "SELECT profile_pic FROM users WHERE id = $user_id";
$result = $connection->query($query);

if($result->num_rows > 0){
    $row =$result->fetch_assoc();
    $profile_picture = $row['profile_pic']; 
}else{
    $profile_picture = 'path_to_default_image/default.jpg';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & support S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/help-and-feedback.css?v=1.1">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
</head>
<body>

 
    <main>
        <div class="logo">
            <img src="../Images/green logo.png" width="70px">
            <span class="span">Smart Attendance<br>System</span>
            <aside>
                <a href="./dashboard.php" ><i class="fas fa-tachometer"></i><span>Get Started</span></a>
                <a href="./report.php" ><i class="fas fa-file-alt"></i><span>Dashboard</span></a>
                <a href="./Attendance.php" ><i class="fas fa-clipboard"></i><span>Take Attendance</span></a>
                <a href="./student.php"><i class="fas fa-users-cog"></i><span>All Students</span></a>
                <a href="./student_complaint.php"><i class="fas fa-cogs"></i><span>Students complaints</span></a>
                <a href="./help-and-feedback.php" class="active"><i class="fas fa-question-circle"></i><span>Help/Support</span></a>
            </aside>
        </div>
        <a id="logout-btn" class="logout"><i class="fas fa-sign-out-alt"></i>Log out</a>
    </main>

    <section>
        <header class="header">
            <h2>Help and Feedback</h2>
            <div class="profile-section">
                <div class="profile-name">
                <div class="pictures image" style=" background-image: url('<?php echo $profile_picture; ?>') " >
                    <i class="fas fa-user" style="display: <?Php echo $profile_picture ? 'none' : 'block'; ?>;" ></i>
                </div>                 
                <p><?php echo $user_name; ?><br> <a href="./profile.php">Edit profile</a></p>
                </div>
             </div>
        </header>
        <header class="sub-header">

        </header>
    
        
        <div class="container">
            <div class="middle">
                <img src="../Images/green logo1.png" width="8%" alt="">
                <span class="s-tracker">S-tracker version 1.0.0.0</span>
                <span class="copyright">Copyright <i class="fa fa-copyright"></i> 2024 - Designed by S-tracker</span>
              </div>

  <!-- Help and Support Page -->
<div class="support-container">

    <div class="links">
        <a href="./get-help.html" class="btn primary-btn">Get Help</a>
        <a href="./feedback.html" class="btn secondary-btn">Give Feedback</a>
        <a href="./rate us.html" class="btn rate-btn">Rate Us</a>
    </div>

    <div class="non-responsive-elements">
        <div class="element">1. Smart Card Overview: Learn how smart cards enhance attendance tracking.</div>
        <div class="element">2. Card Scanning Process: How the card scanning works in real-time.</div>
        <div class="element">3. Attendance Logging: Details of how attendance is logged with smart cards.</div>
        <div class="element">4. Card Status Update: How the card status changes (Active, Inactive, etc.).</div>
        <div class="element">5. Card Request Procedure: Step-by-step guide for requesting a new card.</div>
        <div class="element">6. Absence Reporting: How attendance data is reported for absence or lateness.</div>
        <div class="element">7. FAQ: Frequently asked questions about smart card attendance systems.</div>
        <div class="element">8. Admin Controls: Overview of admin controls for managing student attendance.</div>
        <div class="element">9. Privacy & Security: Ensuring the privacy and security of attendance data.</div>
        <div class="element">10. Troubleshooting: Common issues and solutions related to the smart card system.</div>
    </div>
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
</body>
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
</script>
</html>