<?php
session_start();
include('database.php');  // Include the database connection


// Fetch the user's profile picture path from the database

$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id'];; // Current logged-in user ID

// Get class_id from the URL
$class_id = isset($_GET['class_id']) ? $_GET['class_id'] : null;
if($class_id){
    echo $class_id;
    
}


if($user_id){
    echo $user_id;   
}

$class_query = $connection->query("SELECT class_name FROM classes WHERE user_id = $user_id AND id = $class_id");
$class_data = $class_query->fetch_assoc();
$class_name = $class_data ?$class_data['class_name'] : 'Class not found';


// Query to fetch subjects based on class_id and user_id directly from the subjects table
$subjects_query = $connection->query("SELECT id, subject_name FROM subjects WHERE class_id = $class_id AND user_id = $user_id");

//Get the current date and time
$current_date = date('Y-m-d');
$current_time = date('H:i:s');



?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Form - S-tracker</title>
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
    body{
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: rgba(0, 0, 0, 0.83)
}
.body{
    font-family: Arial, sans-serif;
    width:430px;
    height: 100vh;
    background-color: #F4F4F4;
    text-align: center;
}
.fa-arrow-left{
    font-size: 24px;
    color:black;
}
.nav-image{
    width: 100%;
    flex-direction: column;
    display: flex;
    align-items: flex-start;
    justify-content: space-evenly;
    margin-bottom: 20px;
}
    .span{
    font-size: 20px;
    font-weight: bold;
    color: #007BFF;
}
.nav-bar{
    
    width: 52%;
    height: 100px;
    margin-left: 8%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: rgb(40, 40, 40);  
}
.container {
    flex-direction: column;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    position: relative;
    background-color: #ffffff;
    width: 90%;
    border-radius: 4px;
    margin-left: 5%;
    height: 45vh;
}
.icons{
    position: absolute;
    right: 5%;
    transform:translateY(45%);
    font-size: 20px;
    color: rgb(128, 128, 128);
}
.fa-arrow-left{
    width: 24px;
}
.logo {
    width: 200px;
    height: auto;  
}
.professional-info-form {
    width: 100%;
    height: 100%;
    justify-content: center;
    gap:25px;
    display: flex;
    flex-direction: column;
}
#subject{
    width: 95%;
    height: 39px;
    outline: none;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size:16px;
    margin-left: 2.5%;
    margin-bottom:1%;
    color:#0009;
}
label {
    text-align: left;
    font-weight: 300;
    font-size: 17px;
    margin-bottom: 10px;
    display: block;
}
.form-group{
    width: 95%;
    margin-left: 2.5%;
    text-align: right;
}
input {
    width: 100%;
    height: 39px;
    outline: none;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size:16px;
}
.register-btn {
    background-image: linear-gradient(to left, #10441C, #269E42);
    color: white;
    border: none;
    padding: 12px;
    border-radius: 5px;
    width: 95%;
    margin-left: 2.5%;
    cursor: pointer;
    font-size: 16px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}
.register-btn {
    background-image: linear-gradient(to left, #10441C, #269E42);
    color: white;
    border: none;
    padding: 12px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}
.login-btn{
    background: linear-gradient(to left, #10441C, #269E42);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: transparent;
}
.btn-section{
    width: 100%;
    height:25%;
    flex-direction:column;
    display:flex;
    justify-content:space-between;
    gap:16px;
}
.label{
    margin: 0;
    font-size: 16px;
}
.terms input {
    margin-right: 10px;
}
.signup{
    width: 95%;
    margin-left: 2.5%;
    color: green;
    font-size: 16px;
    text-align: center;
    margin-top: 0%;
}
.new{
    text-decoration: none;
    color: #007BFF;
    font-weight: 545;
}
.error, .success{
    position:absolute;
    z-index:10;
    width:80%;
    padding:8px;
    margin-left:10%;
    font-size:20px;
    opacity: 1;
    transition: opacity 8s ease-in-out;
    animation: fadeInOut 8s forwards;
}
.error{
    background-color:#fff;
    color: red;
    bottom:-8%;
}
.success{
    background-color:green;
    color: #fff;
    bottom:-8%;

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
    <div class="body">
      <div class="nav-image">
         <div class="nav-bar">
            <a href="./login.html"><i class="fa fa-arrow-left"></i></a>
            <img src="../Images/green logo1.png" width="90px">
         </div>
       </div>
        <h2><?php echo htmlspecialchars($class_name); ?></h2>
       <span class="span">Enter your Email for attendance</span><br><br>
       <div class="container">
        <form class="professional-info-form" method="POST" action="process_attendance.php">

             <!-- Subject Dropdown populated from the subjects table -->
                <select id="subject" name="subject_id" required>
                    <option value="">Select a Subject</option>
                    <?php
                    // Check if any subjects are available for this class and user
                    if ($subjects_query->num_rows > 0) {
                        while ($subject = $subjects_query->fetch_assoc()) {
                            echo "<option value='" . $subject['id'] . "'>" . $subject['subject_name'] . "</option>";
                        }
                    } else {
                        echo "<option>No subjects available for this class</option>";
                    }
                    ?>
                </select>
    <?php  
        if (isset($_SESSION['error'])){
            ?>
    <p class="error"><?php echo  htmlspecialchars($_SESSION['error']); ?></p>
    <?php  unset($_SESSION['error']);
}?>
    <?php
    if (isset($_SESSION['success'])){?>
    <p class="success"><?php echo htmlspecialchars($_SESSION['success']); ?></p>
   <?php unset($_SESSION['success']);
}?>

            <div class="form-group">
                <!-- Hidden Inputs for Class ID and User ID -->
                <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

                <!--Hidden time and date set to default -->
                <input type="hidden" name="attendance_date" value="<?php echo $current_date; ?>">
                <input type="hidden" name="attendance_time" value="<?php echo $current_time; ?>">

                <label for="Email">Email Address</label>
                <input type="email" id="Email" name="email" placeholder="Enter email address" required>
                <i class="icons fa fa-envelope"></i>
            </div>
        <div class="btn-section">
            <button type="submit" class="register-btn">I'm Present</button>
            <p class="signup">Every class attended brings you closer</p>
        </div>
        </form>
    </div>

</body>
</html>
