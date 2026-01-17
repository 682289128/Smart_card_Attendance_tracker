

<?php
include('database.php');
session_start();


$user_name = $_SESSION['full_name'];
$user_id = $_SESSION['id']; // Current logged-in user ID
 echo $user_id;
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$student_id = isset($_GET['student_id']) ? $_GET['student_id'] : $_SESSION['id']; // Default to session ID if not provided

if ($student_id) {
    // Check if the student is in the `students` table
    $query = "
        SELECT 
            students.full_name, 
            students.profile_picture, 
            students.gender, 
            students.mobile_number, 
            students.email,
            students.attendance_percentage,
            students.parent_contact,
            students.days_present, 
            classes.class_name 
        FROM students
        JOIN classes ON students.class_id = classes.id
        WHERE students.student_accounts_id = $student_id";
    $result = $connection->query($query);

    if ($result && $result->num_rows > 0) {
        // Student is validated
        $student = $result->fetch_assoc();
        $name = $student['full_name'];
        $profile_picture = $student['profile_picture'];
        $gender = $student['gender'];
        $phone_number = $student['mobile_number'];
        $attendance_percentage = $student['attendance_percentage'];
        $days_present = $student['days_present'];
        $parent_contact = $student['parent_contact'];
        $email = $student['email'];
        $class_name = $student['class_name'];
    } else {
        // Check if the student is in the `pending_students` table
        $pending_query = "SELECT full_name, profile_picture, gender, email FROM pending_students WHERE student_accounts_id = $student_id";
        $pending_result = $connection->query($pending_query);

        if ($pending_result && $pending_result->num_rows > 0) {
            // Student is pending validation
            $pending_student = $pending_result->fetch_assoc();
            $name = $pending_student['full_name'] ?: 'No Name';
            $profile_picture = $pending_student['profile_picture'] ?: 'path_to_default_image/default.jpg';
            $gender = $pending_student['gender'] ?: 'No Gender';
            $phone_number = 'No Contact';
            $attendance_percentage = 0;
            $days_present = 0;
            $parent_contact = 'No Parent Contact';
            $email = $pending_student['email'] ?: 'No Email';
            $class_name = 'No Class';
        } else {
            // No data found in either table
            $name = 'No Name';
            $profile_picture = 'path_to_default_image/default.jpg';
            $gender = 'No Gender';
            $phone_number = 'No Contact';
            $attendance_percentage = 0;
            $days_present = 0;
            $parent_contact = 'No Parent Contact';
            $email = 'No Email';
            $class_name = 'No Class';
        }
    }
} else {
    echo "No student selected.";
    exit;
}    




    $color = "";
 if($attendance_percentage >= 50 && $attendance_percentage < 75 ){
      $color = "blue";
 }elseif($attendance_percentage >= 65 && $attendance_percentage <= 100 ){
    $color = "green";
 }elseif($attendance_percentage >= 0 && $attendance_percentage <50){
    $color = "red";
 }

// Fetch the student's profile picture from the database
$profile_picture_path = '';
$SavedMessage = '';
if ($student_id) {
    $student_query = "SELECT profile_picture FROM students WHERE student_accounts_id = $student_id";
    $student_result = $connection->query($student_query);
    
    if ($student_result->num_rows > 0) {
        $student_data = $student_result->fetch_assoc();
        $profile_picture_path = $student_data['profile_picture'];
    }
}
                      
// Handle image upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_picture'])) {
    $target_dir = "/uploads/";
    $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);

    if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
        if ($validation_status === "Pending") {
            // Save profile picture in pending_students table
            $sql = "UPDATE pending_students SET profile_picture = '$target_file' WHERE id = $student_id";
        } else {
            // Save profile picture in students table
            $sql = "UPDATE students SET profile_picture = '$target_file' WHERE student_accounts_id = $student_id";
        }

        if ($connection->query($sql)) {
            $profile_picture_path = $target_file;
            $SavedMessage = "Profile picture updated successfully.";
        } else {
            echo "Error updating database: " . $connection->error;
        }
    } else {
        echo "Error uploading file.";
    }
}


// Get the profile picture from the database and display
$query = "SELECT profile_pic FROM users WHERE id = $user_id";
$result = $connection->query($query);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $profile_picture = $row['profile_pic']; 
} else {
    $profile_picture = 'path_to_default_image/default.jpg';
}

// Close database connection
$connection->close();

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name; ?>'s Profile S-tracker</title>
    <link rel="icon" href="../../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="../studentProfile.css?v=1.0">
    <link rel="stylesheet" href="../../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
         
    </style>
</head>
<body>

 
    
    <section>
        <header>
            <div class="topic">
              <div class="h2">  
                <img src="../../Images/green logo.png" width="100px" alt="s-tracker Logo">
                <h2><?php echo $name; /**/ ?>'s Profile Page</h2>
            </div>
                <div class="profile-section" >
                    <div class="profile-name" >
                    <div class="pictures image" style=" background-image: url('<?php echo $profile_picture; ?>') " >
                    <i class="fas fa-user" style="display: <?Php echo $profile_picture ? 'none' : 'block'; ?>;" ></i>
                         </div>
                    <p><?php echo $user_name; ?><br> <a href="./profile.php">Edit profile</a></p>
                    </div>
                </div>
            </div>
            <div class="sub-head">    
                <h1>Student Profile</h1>
                <a class="closeBtn" href="student_dashboard.php"><button class="close" type="button">
                    <i class="fas fa-arrow-right">
                </button></i><span class="backHome">Go back</span></a>
            </div>
        </header>
    
        
        <div class="container">
 
        <div class="sub-container">
            <div class="image-section">
                <form action="profile.php?student_id=<?php echo $student_id; ?>" method="POST" enctype="multipart/form-data">
                  <div class="profile-picture" id="profilePictureDiv" style="background-image: url('<?php echo $profile_picture_path; ?>'); ">
                    <img id="Icon" src="../Images/male-student-icon-png_251938 1.png" width="100%" style="display: <?Php echo ($profile_picture_path) ? 'none' : 'block'; ?>;" alt="<?php echo $name; ?>'s Profile picture">
                    <div class="add-image" id="uploadBtn">
                        <i class="fas fa-plus"></i>
                        <input type="file" name="profile_picture" id="fileInput" accept="image/*" required>
                    </div>
                </div>
                <button type="submit" class="submit">Save changes</button>
                </form>
                
                <div class="note">
                <span class="name"><?php echo $name ?: "No Name"; ?></span>
                    <div class="genders">
                    <span class="description"><?php echo $class_name ?: "No Class"; ?></span>&nbsp;&nbsp;
                    <span class="desc">- &nbsp;&nbsp;<?php echo $gender ?: "No Gender"; ?></span>
                    </div>
                    
                </div>



                <div class="Attend">
                  <label for="" class="participation">Attendance</label>
                  <div class="progression-bar">
                    <div class="progression-container">
                        <div class="progress blue" style="background-color: <?php echo $color; ?>; width: <?php echo $attendance_percentage;?>%;"></div>
 /                   </div>
                    <div class="percentage" ><?php echo $attendance_percentage; ?>%</div>
                </div>
                <span class="days"><?php echo $days_present; ?> Day(s) Present out of</span>
            </div>

            <div class="card-board">
                     
                <div class="gender" onclick="phone_number()">                  
                        <i class="fas fa-phone"></i>
                        <span class="middle">Contact Student</span>
                        <span class="number"><?php echo $phone_number ?: "No Mobile Number"; ?></span>            
                </div>
    
                <div class="gender">
                    <i class="fas fa-envelope"></i>
                    <span class="middle">Send an Email</span>
                    <a class="a" href="mailto:<?php echo $email; ?>"><?php echo $email ?: "No Email"; ?></a>                         
                </div>

;                <div class="gender" onclick="phone_number()">
                        <i class="fas fa-contact-card"></i>
                        <span class="middle">Contact Parent/guidance</span>
                        <span class="number" ><?php echo $parent_contact ?: "No Mobile Number"; ?></span>
                </div>
              
        </div>
        </div>
    </div>

    <div class="main">
    <h2>Courses Offered by <?php echo $name; ?></h2>
    <div class="sub-main">
    </div>
</div>


                
            </div>

              
    
    </section>
</body>
<script>

const uploadBtn = document.getElementById('uploadBtn');
    const fileInput = document.getElementById('fileInput');
    const profilePictureDiv = document.getElementById('profilePictureDiv');
    const UserIcon = document.getElementById('Icon');



    uploadBtn.addEventListener('click', function() {
        fileInput.click(); // Trigger file input when button is clicked
    });

    fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                profilePictureDiv.style.backgroundImage = `url(${e.target.result})`; // Set the background image of the div
                UserIcon.style.display = "none";
               
            };
            reader.readAsDataURL(file); // Convert the file into a data URL

        }
    });


   function phone_number(){
       alert("Kindly dial this phone number in your mobile phone to call");
   }
 
</script> 
</html>