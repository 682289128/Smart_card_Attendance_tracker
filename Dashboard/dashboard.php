<?php
session_start();
// Include database connection
include('database.php');
include('phpqrcode-master/qrlib.php');

// Fetch the user's profile information
$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id']; // Current logged-in user ID
$spacePos = strpos($user_name, ' ');

  if ($spacePos !== false) {
    $firstName = substr($user_name, 0, $spacePos);
    $lastName = substr($user_name, $spacePos + 1);
  } else {
    $firstName = $user_name;
    $lastName = '';
  }

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/dashboard.css?v=1.0">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
</head>
<body>

 
    <main>
        <div class="logo">
            <img src="../Images/green logo.png" width="70px">
            <span class="span">Smart Attendance<br>System</span>
            <aside>
                <a href="./dashboard.php" class="active"><i class="fas fa-tachometer"></i><span>Get Started</span></a>
                <a href="./report.php" ><i class="fas fa-file-alt"></i><span>Dashboard</span></a>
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
            <h2>Home</h2>
        </header>
        <div class="content">
            <div class="right-container">
                <div class="welcome-image">
                    <span class="hello"><?php echo "Welcome $firstName"; ?></span>
                    <span class="text">Welcome to the student attendance tracker</span>
                </div>
                <div class="dashboard">
                    <div class="teacher">
                        <span class="teacher-text">Admin Dashboard</span>
                        <span id="span">Welcome to the Admin's Dashboard</span>
                    </div>
                    <div class="add-section">
                        <a href="./add-specialty.php" class="new violet">
                            <i class="fas fa-plus-square"></i><span>Add New specialties</span>
                        </a>
                        <a  onclick="select_class()" class="new green">
                            <i class="fa fa-user-plus"></i><span>Add New Student(s)</span>
                        </a>
                    </div>
                </div>
            </div>

            
            
            <div class="dark-background" id="class">

                <div class="select-class">
                  <div class="times"><i onclick="select_class()" class="fas fa-times"></i></div>
                  <div class="cap"><i class="fas fa-graduation-cap"></i>&nbsp;&nbsp;Add student</div>
                  
          
             <form action="add-student-two.php" method="GET">
                 <div class="courses">
                   <select name="class_id" id="class" required>
                   <option value="" disabled selected>Select a class/Specialty</option>
            <!-- Options populated dynamically from database -->
            <?php
            // Fetch classes from the database
            $result = $connection->query("SELECT id, class_name FROM classes WHERE user_id = $user_id");
            if ($result){
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['id'] . "'>" . $row['class_name'] . "</option>";
            }
        }else{
            echo "Error fetching classes:" .$connection->error;
        }
            ?>  
                </select>
                 </div>
             
                 <button type="submit" class="add-student-btn">Add student</button>
             </form>
          </div>
         
         </div>

          <div class="left-container">  
            <div class="tracker">
                <div class="head">
                    <span class="familiar">Get Familiar with the dashboard, here</span>
                    <span class="sub-familiar">Here are some ways to get started</span>
                </div>
                <div class="line">
                    <a onclick="select_course()" class="new report">
                        <i class="fas fa-file-alt"></i><span>Add Course(s)</span>
                    </a>
                    <a href="./edit_class.html" class="new settings">
                        <i class="fas fa-pen-to-square" ></i><span>Edit Classe(s) <br>and course(s)</span>
                    </a>
                </div>
                <div class="line">
                    <a href="./Export_Report.html" class="new help-support">
                        <i class="fas fa-file-export"></i><span>Export Attendance <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;report</span>
                    </a>
                    <a href="./smartCard_registration.php" class="new profile">
                        <i class="fas fa-id-card"></i><span>Register card</span>
                    </a>
                </div>
            </div>

                 <!--SELECT COURSE-->
            <div class="dark-background" id="course">

                <div class="select-class">
                  <div class="times"><i onclick="select_course()" class="fas fa-times"></i></div>
                  <div class="cap"><i class="fas fa-graduation-cap"></i>&nbsp;&nbsp;Add course</div>
          
             <form action="Add-course.php" method="GET">
                 <div class="courses">
                   <select name="class_id" id="class" required>
                   <option value="" disabled selected>Select a class/Specialty</option>
            <!-- Options populated dynamically from database -->
            <?php
            // Fetch classes from the database
            $result = $connection->query("SELECT id, class_name FROM classes WHERE user_id = $user_id");
            if ($result){
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['id'] . "'>" . $row['class_name'] . "</option>";
            }
        }else{
            echo "Error fetching classes:" .$connection->error;
        }
            ?>  
                </select>
                 </div>
             
                 <button type="submit" class="add-student-btn">Add Course</button>
             </form>
          </div>
         
         </div>

        



<!--Select class to generate QR code -->
 <div class="dark-background" id="qrCodeModal">

        <div class="select-class">
            <div class="times"><i onclick="openQRCodeModal()" class="fas fa-times"></i></div>
            <div class="cap"><i class="fas fa-qrcode"></i>&nbsp;&nbsp;Generate QRCode</div>
                

            <form action="" method="GET">
            <div class="courses">
            <select name="class_id" id="class" required>
                <option value="" disabled selected>Select a class/Specialty</option>
        <!-- Options populated dynamically from database -->
        <?php
    // Fetch classes from the database
        $result = $connection->query("SELECT id, class_name FROM classes WHERE user_id = $user_id");
        if ($result){
        while ($row = $result->fetch_assoc()) {
        echo "<option value='" . $row['id'] . "'>" . $row['class_name'] . "</option>";
        }
        }else{
        echo "Error fetching classes:" .$connection->error;
        }
        ?>  
        </select>
     </div>

     <button type="submit" class="add-student-btn" onclick="generateQRCode()">Generate</button>
</form>
</div>
</div>


            <div class="about-section">
                <a href="../Dashboard/get-help.html" class="foot">
                    <div class="end" >
                        <span class="us">Help/support</span>
                        <span class="blog">Check our blog for help</span>
                    </div>
                    <i class="fas fa-arrow-right"></i>
                   </a>
            </div>
        </div>

    </div>




<?php   if(!isset($_SESSION['welcome'])){$_SESSION['welcome'] = "";}else{
            echo $_SESSION['welcome'];
        } ?>

            <span><?php echo $_SESSION['welcome']; ?>
        </div>
        <?php unset($_SESSION['welcome']); ?>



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
    const welcomeImage = document.querySelector(".welcome-image");
    const helloElement = document.querySelector(".hello");
    const textElement = document.querySelector(".text");

    // List of images


    // Text variations
    const helloTexts = [
        "Welcome, " + "<?php echo $firstName; ?>!",
        "Hello, student!",
        "Hey there!",
        "Good to see you!",
        "Welcome aboard!"
    ];

    const mainTexts = [
        "Welcome to the student attendance tracker",
        "Track your attendance effortlessly",
        "Stay updated with your class records",
        "Monitor your performance in real-time",
        "Your academic journey starts here!"
    ];

    let imageIndex = 0;
    let helloIndex = 0;
    let textIndex = 0;

    function updateBackground() {
        welcomeImage.style.backgroundImage = `url(${images[imageIndex]})`;
        imageIndex = (imageIndex + 1) % images.length;
    }

    function updateHello() {
        helloElement.textContent = helloTexts[helloIndex];
        helloIndex = (helloIndex + 1) % helloTexts.length;
    }

    function updateText() {
        textElement.textContent = mainTexts[textIndex];
        textIndex = (textIndex + 1) % mainTexts.length;
    }

    setInterval(updateBackground, 5000);
    setInterval(updateHello, 5000);
    setInterval(updateText, 5000);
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



    function select_class(){
        var open_nav = document.getElementById("class");
        if(open_nav.style.width == '100%'){
            open_nav.style.width = "0%";
        }else
            {
            open_nav.style.width = "100%";
        }
    }

    function select_course(){
        var open_nav = document.getElementById("course");
        if(open_nav.style.width == '100%'){
            open_nav.style.width = "0%";
        }else
            {
            open_nav.style.width = "100%";
        }
    }

    function openQRCodeModal(){
        var open_nav = document.getElementById("qrCodeModal");
        if(open_nav.style.width == '100%'){
            open_nav.style.width = "0%";
        }else
            {
            open_nav.style.width = "100%";
        }
    }
        // Function to generate QR Code by submitting class ID
        function generateQRCode() {
        const classId = document.getElementById('class_id').value;
        window.location.href = `dashboard.php?class_id=${classId}`;
    }

 
    
</script>
</html>