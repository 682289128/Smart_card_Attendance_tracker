<?php
// Include your database connection file
include 'database.php';
session_start();

// Check if the user is logged in and user ID is set in session
if (!isset($_SESSION['teacher_id'])) {
    die("Unauthorized access. Please log in.");
}
 
$user_id = $_SESSION['teacher_id'];

// Fetch user details from the database
$query = "SELECT full_name, email FROM users WHERE id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$user_name = $user['full_name'];
$email = $user['email'];


// Fetch all classes registered by the teacher
$sql = "SELECT class_name FROM classes WHERE user_id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$classes = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row['class_name'];
    }
} else {
    $classes[] = "No classes registered yet."; // Default message if no classes found
}

// Fetch all students for the given teacher's user_id
$query = "SELECT id, full_name, profile_picture FROM students WHERE user_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$students = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$connection->close();
?>

<!DOCTYPE html>
<html lang="en"></html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/profile.css?v=1.1">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
.student-card .background-image {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background-size: cover;
    background-position: center;
}
    #responseMessage{
        position: absolute;
        top:55%;
        padding:12px;
        font-size:16px;
        background-color: #048723;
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
    </style>
</head>
<body>
    <section>
    
        <div class="main-container">
            <div class="sub container">
                <!-- Animated Header -->
                <div class="header">My Profile</div>
                
                <!-- Back Button -->
                <div class="back-button" onclick="goBack()"><i class="fas fa-arrow-left"></i> Back</div>
            
                <form class="form" method="POST" enctype="multipart/form-data" id="profileForm">
                <div class="profile-picture" id="profilePictureDiv">
                 <img id="Icon" src="../Images/male-student-icon-png_251938 1.png" width="100%" alt="Profile picture">
                    <div class="add-image" id="uploadBtn">
                    <i class="fas fa-plus"></i>
                <input type="file" name="profile_picture" id="fileInput" accept="image/*" required>
            </div>
        </div>
        <button type="submit" class="submit" id="saveButton" style="display:none;">Save</button>
        <p id="responseMessage" style="display:none;"></p>
    </form>

            
                <!-- User Details -->
                <p class="name"><?php echo $user_name; ?></p>
                <p class="email"><?php echo $email; ?></p>
                <button type="button" class="edit-btn" id="editProfileBtn">Edit profile</button>
            </div>
            
<!-- Modal -->
<div class="custom-modal" id="customModal">
    <div class="custom-modal-content">
        <span class="close-btn" id="closeModal">&times;</span>
        <h3>Edit Profile</h3>
        <form class="Form-modal" id="editProfileForm">
            <label for="modalName">Name</label>
            <input type="text" id="modalName" value="<?php echo $user_name; ?>" />
        
            <label for="modalEmail">Email</label>
            <input type="email" id="modalEmail" value="<?php echo $email; ?>" />
        
            <button type="submit" class="modal-save-btn">Save Changes</button>
        </form>
    </div>
</div>
            <div class="container content">
                <!-- Header Section -->
            
                <!-- User Activity Section -->
                <section class="activity-section">
                    <h2>All classes</h2>
                    <ul class="activity-list">
    <?php foreach ($classes as $class): ?>
        <li><?php echo htmlspecialchars($class); ?></li>
    <?php endforeach; ?>
</ul>

                </section>
        
                <!-- Students Registered Section -->
                <section class="students-section">
                    <h2>Students Registered</h2>
                    <div class="slider-container">
    <button id="left-arrow" class="arrow-btn">&lt;</button>
    <div class="students-slider" id="students-slider">
        <?php foreach ($students as $student): ?>
            <div class="student-card" onclick="goToProfile(<?php echo $student['id']; ?>)">
                <div class="background-image" style="background-image: url('<?php echo $student['profile_picture']; ?>');"></div>
                <p><?php echo htmlspecialchars($student['full_name']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <button id="right-arrow" class="arrow-btn">&gt;</button>
</div>
                </section>
            </div>
        </div>
    </section>

</body>
<script>

    
function goToProfile(studentId) {
    // Redirect to the student profile page with the student ID
    window.location.href = `student-profile.php?student_id=${studentId}`;
}
   
   const uploadBtn = document.getElementById('uploadBtn');
const fileInput = document.getElementById('fileInput');
const profilePictureDiv = document.getElementById('profilePictureDiv');
const UserIcon = document.getElementById('Icon');
const saveButton = document.getElementById('saveButton');
const responseMessage = document.getElementById('responseMessage');

// Fetch existing profile picture on page load
window.addEventListener('load', async function () {
    try {
        const response = await fetch('upload.php');
        const result = await response.json();

        if (result.profile_picture_path) {
            profilePictureDiv.style.backgroundImage = `url(${result.profile_picture_path})`;
            UserIcon.style.display = "none";
        }
    } catch (error) {
        console.error("Error fetching profile picture:", error);
    }
});

// Trigger file input when the upload button is clicked
uploadBtn.addEventListener('click', function () {
    fileInput.click();
});

// Preview the uploaded image
fileInput.addEventListener('change', function (event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            profilePictureDiv.style.backgroundImage = `url(${e.target.result})`;
            UserIcon.style.display = "none";
            saveButton.style.display = "inline-block";
        };
        reader.readAsDataURL(file);
    }
});

// Handle form submission
document.getElementById('profileForm').addEventListener('submit', async function (event) {
    event.preventDefault(); // Prevent default form submission

    const formData = new FormData(this);

    try {
        const response = await fetch('upload.php', {
            method: 'POST',
            body: formData,
        });

        const result = await response.json();

        responseMessage.textContent = result.message;
        responseMessage.style.display = "block";
        responseMessage.style.color = result.success ? "#fff" : "red";

        if (result.success) {
            saveButton.style.display = "none";
        }
    } catch (error) {
        responseMessage.textContent = "An error occurred. Please try again.";
        responseMessage.style.display = "block";
        responseMessage.style.color = "red";
    }
});

const editProfileBtn = document.getElementById('editProfileBtn');
const customModal = document.getElementById('customModal');
const closeModal = document.getElementById('closeModal');
const editProfileForm = document.getElementById('editProfileForm');

// Open Modal
editProfileBtn.addEventListener('click', function() {
    customModal.style.display = "block";
});

// Close Modal
closeModal.addEventListener('click', function() {
    customModal.style.display = "none";
});

// Close Modal on Outside Click
window.addEventListener('click', function(event) {
    if (event.target === customModal) {
        customModal.style.display = "none";
    }
});

// Handle form submission
editProfileForm.addEventListener('submit', function(event) {
    event.preventDefault();

    const modalName = document.getElementById('modalName').value;
    const modalEmail = document.getElementById('modalEmail').value;

    // Send the updated information to the server via an AJAX request or a normal form submission
    fetch('update_profile.php', {
        method: 'POST',
        body: new URLSearchParams({
            name: modalName,
            email: modalEmail
        })
    })
    .then(response => response.text())
    .then(data => {
        console.log(data); // Handle success/failure
        customModal.style.display = "none"; // Close modal on success
        location.reload();
        alert("Information updated Successfully");
    })
    .catch(error => console.error(error));
});
    

function goBack() {
            window.history.back();
        }
    
const slider = document.getElementById("students-slider");
const leftArrow = document.getElementById("left-arrow");
const rightArrow = document.getElementById("right-arrow");

// Scroll Left
leftArrow.addEventListener("click", () => {
    slider.scrollBy({ left: -150, behavior: "smooth" });
});

// Scroll Right
rightArrow.addEventListener("click", () => {
    slider.scrollBy({ left: 150, behavior: "smooth" });
});


</script>

</html>