
<?php
session_start();
include('database.php');  // Include the database connection

$total_attendance = isset($_SESSION['total_attendance']['$student_id']) ? $_SESSION['total_attendance']['$student_id'] : 0;
// Fetch the user's profile picture path from the database
// Get selected class ID from the GET request
$selected_class_id = isset($_GET['class_id']) ? $_GET['class_id'] : null;
$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id'];; // Current logged-in user ID
// Check if the user is logged in and user ID is set in session\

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

$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id'];;
// Include your database connection file
include 'database.php';

// Query to get the user's profile picture path
$sql = "SELECT profile_pic FROM users WHERE id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    
    $row = $result->fetch_assoc();
    $profile_picture_path = $row['profile_pic'];
     
} else {
    $profile_picture_path = 'uploads/default-profile.jpg'; // Default image if not set
}

if (isset($_GET['class_id'])){
    $class_id = intval($_GET['class_id']);

    $stmt = $connection->prepare("SELECT class_name FROM classes WHERE id = ?");
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0){
        $class_data = $result->fetch_assoc();
        $class_name = $class_data['class_name'];
        $no_class = ""; 
        $fas = ""; 
    }else{
            
    }
}else{
    $class_name = "";
    $no_class = "Manage all students here";   
    $fas = "fas fa-chalkboard-teacher";
 
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/student.css?v=1.0">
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
        font-size:80px;
        color:#269E42;
    }
    p{
        font-size:24px;
        color:red;
    }
    
  }
.no_class{
    color:#363636;
    position: absolute;
    left:47%;
    top:47%;
    font-size:30px;
    gap:16px;
    flex-direction:column;
    display:flex;
    align-items:center;
    justify-content:center;
    .fas{
        font-size:90px;
        color:#269e42db;
    }
}
    .message{
        color:#269e42db;
    }

    </style>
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
                <a href="./student.php" class="active"><i class="fas fa-users-cog"></i><span>All Students</span></a>
                <a href="./student_complaint.php" ><i class="fas fa-cogs"></i><span>Students complaints</span></a>
                <a href="./help-and-feedback.php" ><i class="fas fa-question-circle"></i><span>Help/Support</span></a>
            </aside>
        </div>
        <a id="logout-btn" class="logout"><i class="fas fa-sign-out-alt"></i>Log out</a>
    </main>

    <section>
        <header>
            <h2>Students Management</h2>
            <div class="search-bar">
                <input type="text" name="" id="searchInput" placeholder="Search students by name..." onkeyup="filterStudents()" autofocus><i class="fa fa-search"></i>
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
            <a class="active-link" href="student.php">View Students</a>
            <a href="pending_student.php">validate Students</a>
        </div>

        <form action="student.php" method="GET">
            <div class="container">
                <div class="hero">
                
                    <div class="courses">
                        <label for="courses">Select Class</label>
                        <select name="class_id" id="class" onchange="this.form.submit()" required>
                        <option value="" disabled selected>Select a class/Specialty</option>
                        <!-- Options populated dynamically from database -->
            <?php
            // Fetch classes from the database
            $result = $connection->query("SELECT id, class_name FROM classes WHERE user_id = $user_id");
            if ($result){
            while ($row = $result->fetch_assoc()) {
                $selected  = ($row['id'] == $selected_class_id) ? 'selected' : '';
                echo "<option value='" . $row['id'] . "' $selected>" . $row['class_name'] . "</option>";
            }
        }else{
            echo "Error fetching classes:" .$connection->error;
        }
            ?>
               </select>
                    </div>
    
                    <div class="month">
                        <div class="select">
                        <label for="">Sort By</label>
                        <select name="" id="" class="sort-order">
                            <option value="Probability">Name</option>
                            <option value="Analysis">Date</option>
                        </select>
                    </div>
                </div>
                 </div>

     <div class="content">
        
            <div class="alphabetical">
            <div class="no_class">
                <i class="<?php echo $fas; ?>"></i>
                <span class="message"><?php echo $no_class; ?></span>
            </div>
             <p class="specialty"><?php echo htmlspecialchars($class_name); ?></p>
                    <!-- Add Student Button -->
                <a href=""><button class="button" type="submit" formaction="./add-student-two.php"><i class="fas fa-plus"></i> Add Student</button></a>
            </div>


            <div id="studentContainer" class="student-container">
                <!-- Display student information in boxes/frames -->

<?php
if ($selected_class_id) {
    // Query to get students in the selected class
    $query = "
        SELECT 
            s.*, 
            SUM(CASE WHEN a.status IN ('present', 'late') THEN 1 ELSE 0 END) AS days_present,
            COUNT(a.id) AS total_attendance,
            (SUM(CASE WHEN a.status IN ('present', 'late') THEN 1 ELSE 0 END) / COUNT(a.id)) * 100 AS attendance_percentage
        FROM 
            students s
        LEFT JOIN 
            attendance a ON s.id = a.student_id
        WHERE 
            s.class_id = $selected_class_id 
        GROUP BY 
            s.id
        ORDER BY 
            s.full_name ASC
    ";
    $result = mysqli_query($connection, $query);

    $prev_letter = '';
    while ($student = mysqli_fetch_assoc($result)) {
        $current_letter = strtoupper($student['full_name'][0]);
        if ($current_letter !== $prev_letter) {
            echo '<h2 class="current_letter">' . $current_letter . '</h2>';
            $prev_letter = $current_letter;
        }

        // Calculate the background color based on attendance percentage
        $percentage = $student['attendance_percentage'] ?? 0;
        $color = 'green'; // Default color
        if ($percentage < 50) {
            $color = 'red';
        } elseif ($percentage >= 50 && $percentage < 75) {
            $color = 'blue';
        }

        
        // Existing HTML structure for each student box
        ?>
        <div class="student_box" data-name="<?php echo strtolower($student['full_name']); ?>">
           <a href="./student-profile.php?student_id=<?php echo $student['id']; ?>" class="student-box">
    <div class="box">
        <div class="image" style=" background-image: url('<?php echo $student['profile_picture']; ?>')">
            <img class="img" src="../Images/male-student-icon-png_251938 1.png" width="100%" style="display: <?php echo ($student['profile_picture']) ? 'none' : 'block'; ?>;" alt="">
        </div>
        <span class="name"><?php echo $student['full_name']; ?></span>
        <span class="gender"><?php echo $student['gender']; ?></span>
        <div class="attend">
            <div class="formal-name">
                <span><?php echo $student['days_present']; ?> Day(s) present out of <?php echo $student['total_attendance']; ?></span>
            </div>
            <label for="attendance">Attendance</label>
            <div class="progression-bar">
                <div class="progression-container">
                    <div class="progress" style="background-color: <?php echo $color; ?>; width: <?php echo $percentage; ?>%;"></div>
                </div>
                <div class="percentage"><?php echo number_format($percentage, 0); ?>%</div>
            </div>
        </div>    
    </div>
</a>
                <!-- Three Dots Icon -->
                <i onclick="event.stopPropagation(); toggleOptions(this)" class="fas fa-ellipsis-v dots-icon"></i>
                <!-- Options Modal -->
                <div class="options-modal" style="display: none;">
                    <div class="option" onclick="editStudent(<?php echo $student['id']; ?>)">✏️ Edit</div>
                    <div class="option" onclick="deleteStudent(<?php echo $student['id']; ?>)">🗑️ Delete</div>
                </div>
       </div>

       <!-- Edit Modal -->
<div id="edit-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <h3>Edit Student Information</h3>
        <form id="edit-student-form">
            <input class="edit_input" type="hidden" name="student_id" id="edit-student-id">
            <label>Full Name:</label>
            <input class="edit_input" type="text" name="full_name" id="edit-full-name">
            <label>Gender:</label>
            <select class="edit_input" name="gender" id="edit-gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
            <label>Age:</label>
            <input class="edit_input" type="number" name="age" id="edit-age">
            <label>Mobile Number:</label>
            <input class="edit_input" type="text" name="mobile_number" id="edit-mobile-number">
            <label>Email Address:</label>
            <input class="edit_input" type="email" name="email" id="edit-email">
            <label>Parent/Guardian Contact:</label>
            <input class="edit_input" type="text" name="guardian_contact" id="edit-guardian-contact">
            <div class="save_CloseBtn">
                <button onclick="closeEditModal()" class="close">Close</button>
                <button type="submit" class="save">Save Changes</button>
            </div>
        </form>
    </div>
</div>

        <?php 
    }
}
?>

         
        </div>

      </div>
      <div id="no-student">
        <i class="fas fa-user-slash"></i>
        <p>No student Matches</p>
    </div>
     </div>
     </form>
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
    <!-- JavaScript to filter students based on search input -->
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

function filterStudents() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const studentBoxes = document.querySelectorAll('.student_box');
    const headers = document.querySelectorAll('.current_letter');
    const studentContainer = document.getElementById("studentContainer");
    const no_student = document.getElementById("no-student"); 
    

    if (searchInput === '') {
        location.reload();
        return;
    }

    headers.forEach(function(header){
        header.style.display = "none";
    });
    let anyVisible = false;
    studentBoxes.forEach(function(box) {
        
        const studentName = box.getAttribute('data-name');
        if(!isNaN(searchInput)){
            box.style.display = "none";
            studentContainer.style.height = "50vh";
        }else if (studentName.startsWith(searchInput)) {
            box.style.display = "inline-block"; // Show the matching student box
            anyVisible = true;
        } else {
            box.style.display = "none"; // Hide the non-matching student box
            studentContainer.style.height = "50vh";

        }

    });
    no_student.style.display = anyVisible ? "none" : "block";

}


document.addEventListener("click", function (e) {
            document.querySelectorAll(".options-modal").forEach(modal => (modal.style.display = "none"));
        });

        function toggleOptions(icon) {
            const modal = icon.nextElementSibling;
            document.querySelectorAll(".options-modal").forEach(m => (m.style.display = "none"));
            modal.style.display = modal.style.display === "block" ? "none" : "block";
        }



        
    function editStudent(studentId) {
    event.stopPropagation();
    fetch(`./student_data.php?id=${studentId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(student => {
            if (student.error) {
                alert(`Error: ${student.error}`);
                return;
            }

            document.getElementById("edit-student-id").value = student.id;
            document.getElementById("edit-full-name").value = student.full_name;
            document.getElementById("edit-gender").value = student.gender;
            document.getElementById("edit-age").value = student.age;
            document.getElementById("edit-mobile-number").value = student.mobile_number;
            document.getElementById("edit-email").value = student.email;
            document.getElementById("edit-guardian-contact").value = student.parent_contact;
            document.getElementById("edit-modal").style.display = "block";
        })
        .catch(error => console.error('Error fetching student data:', error));
}

function closeEditModal() {
    document.getElementById("edit-modal").style.display = "none";
}

document.getElementById("edit-student-form").addEventListener("submit", function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.append('action', 'update');

    fetch("student_data.php", {
        method: "POST",
        body: formData
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.text();
        })
        .then(message => {
            if (message.toLowerCase().includes("error")) {
                alert(`Error: ${message}`);
            } else {
                alert(message);
                location.reload();
            }
        })
        .catch(error => console.error('Error updating student data:', error));
});


        function deleteStudent(studentId) {
            event.stopPropagation();
            if (confirm("Are you sure you want to delete this student?")) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('student_id', studentId);

                fetch("student_data.php", {
                    method: "POST",
                    body: formData
                })
                    .then(response => response.text())
                    .then(message => {
                        alert(message);
                        location.reload();
                    });
            }
        }
</script>
</body>
</html>