

<?php
include('database.php');
session_start();

$user_name = $_SESSION['student_full_name'];



$student_id = isset($_GET['student_id']) ? $_GET['student_id'] : $_SESSION['id']; // Default to session ID if not provided
$subjects = [];
if ($student_id) {
    $class_id = null; // Initialize the variable to store class_id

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
            students.class_id, 
            COUNT(CASE WHEN attendance.status IN ('Present', 'Late') THEN 1 END) AS days_present, -- Count Present and Late days
            COUNT(attendance.id) AS total_days, -- Count total attendance records
            classes.class_name 
        FROM students
            JOIN classes ON students.class_id = classes.id
            LEFT JOIN attendance ON attendance.student_id = students.id             
        WHERE students.student_accounts_id = $student_id
        GROUP BY 
            students.id, 
            classes.id";
            
    $result = $connection->query($query);
   
    

    if ($result && $result->num_rows > 0) {
        // Student is validated
        $student = $result->fetch_assoc();
        $no_name = $name = $student['full_name'];
        $profile_picture = $student['profile_picture'];
        $gender = $student['gender'];
        $phone_number = $student['mobile_number'];
        $attendance_percentage = $student['attendance_percentage'];
        $days_present = $student['days_present'];
        $total_days = $student['total_days'];
        $parent_contact = $student['parent_contact'];
        $email = $student['email'];
        $class_name = $student['class_name'];
        $topic = "Student Profile";
        $class_id = $student['class_id'];

        if($class_id) {
            $subject_query = "
                SELECT 
                    id, 
                    subject_name, 
                    description 
                FROM subjects 
                WHERE class_id = $class_id";
            $subject_result = $connection->query($subject_query);
        
            if ($subject_result && $subject_result->num_rows > 0) {
                while ($subject = $subject_result->fetch_assoc()) {
                    $subjects[] = $subject; // Store each subject in the subjects array
                }
            }
        }
    } else {
        // Check if the student is in the `pending_students` table
        $pending_query = "SELECT full_name, profile_picture, gender, email FROM pending_students WHERE student_accounts_id = $student_id";
        $pending_result = $connection->query($pending_query);

        if ($pending_result && $pending_result->num_rows > 0) {
            // Student is pending validation
            $pending_student = $pending_result->fetch_assoc();
            $no_name = $name = $pending_student['full_name'] ?: 'No Name';
            $profile_picture = $pending_student['profile_picture'] ?: 'path_to_default_image/default.jpg';
            $gender = $pending_student['gender'] ?: 'No Gender';
            $phone_number = 'No Contact';
            $attendance_percentage = 0;
            $days_present = 0;
            $total_days = 0;
            $parent_contact = 'No Parent Contact';
            $email = $pending_student['email'] ?: 'No Email';
            $class_name = 'No Class';
            $topic = "Waiting for validation...";
            $_SESSION['topic'] = $topic;
            
        } else {
            // No data found in either table
            $name = 'No Name';
            $no_name = 'student';
            $profile_picture = 'path_to_default_image/default.jpg';
            $gender = 'No Gender';
            $phone_number = 'No Contact';
            $attendance_percentage = 0;
            $days_present = 0;
            $total_days = 0;
            $parent_contact = 'No Parent Contact';
            $email = 'No Email';
            $class_name = 'No Class';
            $topic = "Enroll in a class";
            $_SESSION['topic'] = $topic;
        }
    }
} else {
    echo "No student selected.";
    exit;
}    

if( $days_present == 0 && $total_days == 0){
    $attendance_percentage = 0;
}else{
$attendance_percentage = ($days_present/$total_days)*100;

    $color = "";
 if($attendance_percentage >= 50 && $attendance_percentage < 75 ){
      $color = "blue";
 }elseif($attendance_percentage >= 65 && $attendance_percentage <= 100 ){
    $color = "green";
 }elseif($attendance_percentage >= 0 && $attendance_percentage <50){
    $color = "red";
 }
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
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);

    if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
        // Check if the student is validated or pending
        $check_query = "SELECT * FROM students WHERE student_accounts_id = $student_id";
        $check_result = $connection->query($check_query);

        if ($check_result && $check_result->num_rows > 0) {
            // Update profile picture in `students` table
            $sql = "UPDATE students SET profile_picture = '$target_file' WHERE student_accounts_id = $student_id";
        } else {
            // Update profile picture in `pending_students` table
            $sql = "UPDATE pending_students SET profile_picture = '$target_file' WHERE student_accounts_id = $student_id";
        }

        if ($connection->query($sql)) {
            $profile_picture_path = $target_file; // Update variable to show new image
            $SavedMessage = "Profile picture updated successfully.";
        } else {
            echo "Error updating database: " . $connection->error;
        }
    } else {
        echo "Error uploading file.";
    }
}



// Get the profile picture from the database and display
$query = "SELECT profile_picture FROM students WHERE student_accounts_id = $student_id";
$result = $connection->query($query);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $profile_picture = $row['profile_picture']; 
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
    <title><?php echo $no_name; ?>'s Profile S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/studentProfile.css?v=1.0">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
         
    </style>
</head>
<body>

 
    
    <section>
        <header>
            
            <div class="sub-head">    
                <h1><?php echo $topic;?></h1>
                <a class="closeBtn" onclick="goBack()">
                    <button class="close" type="button">
                    <i class="fas fa-arrow-left">
                </button></i></a>
            </div>
        </header>
    
        
        <div class="container">
 
        <div class="sub-container">
            <div class="image-section">
                <form action="studentProfile.php?student_id=<?php echo $student_id; ?>" method="POST" enctype="multipart/form-data">
                  <div class="profile-picture" id="profilePictureDiv" style="background-image: url('<?php echo $profile_picture_path; ?>'); ">
                    <img id="Icon" src="../Images/male-student-icon-png_251938 1.png" width="100%" style="display: <?Php echo ($profile_picture_path) ? 'none' : 'block'; ?>;" alt="<?php echo $name; ?>'s Profile picture">
                    <div class="add-image" id="uploadBtn">
                        <i class="fas fa-plus"></i>
                        <input type="file" name="profile_picture" id="fileInput" accept="image/*" required>
                    </div>
                </div>
                <button id="submit" type="submit" class="submit">Save</button>
                </form>
                
                <div class="note">
                    <span class="name"><?php echo $name; ?></span>
                    <div class="genders">
                        <span class="description"><?php echo $class_name; ?></span>&nbsp;&nbsp;
                        <span class="desc">- &nbsp;&nbsp;<?php echo $gender; ?></span>
                    </div>
                    
                </div>



                <div class="Attend">
                  <label for="" class="participation">Attendance</label>
                  <div class="progression-bar">
                    <div class="progression-container">
                        <div class="progress blue" style="background-color: <?php echo $color; ?>; width: <?php echo $attendance_percentage;?>%;"></div>
 /                   </div>
                    <div class="percentage" ><?php echo number_format($attendance_percentage,); ?>%</div>
                </div>
                <span class="days"><?php echo $days_present; ?> Day(s) Present out of <?php echo $total_days; ?></span>
            </div>

            <div class="card-board">
                     
                <div class="gender" onclick="phone_number()">                  
                        <i class="fas fa-phone"></i>
                        <span class="middle">Contact Student</span>
                        <span class="number" ><?php echo $phone_number; ?></span>            
                </div>
    
                <div class="gender">
                    <i class="fas fa-envelope"></i>
                    <span class="middle">Send an Email</span>
                    <a class="a" href="<?php echo $email; ?>"><?php echo $email; ?></a>                         
                </div>

;                <div class="gender" onclick="phone_number()">
                        <i class="fas fa-contact-card"></i>
                        <span class="middle">Contact Parent/guidance</span>
                        <span class="number" ><?php echo $parent_contact; ?></span>
                </div>
              
        </div>
        </div>
    </div>

    <div class="main">
    <h2>Your Courses</h2>
    <div class="sub-main">
    <?php if (count($subjects) > 0): ?>
            <table class="subject-table">
                <thead>
                    <tr>
                        <th>Subject ID</th>
                        <th>Subject Name</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($subject['id']); ?></td>
                            <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($subject['description']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No subjects found for this class.</p>
        <?php endif; ?>
    </div>
</div>




</div>

              
    
    </section>
</body>
<script>
function goBack() {
            window.history.back();
        }
const uploadBtn = document.getElementById('uploadBtn');
    const fileInput = document.getElementById('fileInput');
    const profilePictureDiv = document.getElementById('profilePictureDiv');
    const UserIcon = document.getElementById('Icon');
    const submit = document.getElementById('submit');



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
                submit.style.display = "block";
               
            };
            reader.readAsDataURL(file); // Convert the file into a data URL

        }
    });


   function phone_number(){
       alert("Kindly dial this phone number in your mobile phone to call");
   }
 
</script> 
</html>