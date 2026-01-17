<?php
    
    include 'database.php';
    session_start();

    if (isset($_GET['class_id'])){
        $class_id = intval($_GET['class_id']);

        $stmt = $connection->prepare("SELECT class_name FROM classes WHERE id = ?");
        $stmt->bind_param("i", $class_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0){
            $class_data = $result->fetch_assoc();
            $class_name = $class_data['class_name'];
        }else{
            
        }
    }else{
           

    }
    $success = "";
if (isset($_SESSION['success_message'])){
    $success = $_SESSION['success_message'];

    unset($_SESSION['success_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/add-student.css?v=1.1">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
        /* Basic styling for the page and success message */
        .error {
            color: red;
            
            bottom:0px;
        }
        .success-message {
            position: absolute;
            z-index: 100;
            left:30%;
            top:50%;
            padding: 20px;
            background-color: #4caf50;
            box-shadow:1px 1px 1px 1px #01010146;
            color: #fff;
            font-size: 32px;
            border-radius: 4px;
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
        }    </style>
</head>
<body>

 
    

    <section>
        <header>
            <h2>Add Student(s)</h2>
        </header>

        <?php   if (!empty($success)):  ?>
        <?php echo "
    <div class='body-success-message'>
        <div class='success-message' id='success-message'>
        $success
    </div>
    </div>
"; ?>

        <?php endif; ?>
        <div class="container">
            <div class="header">
            <div class="times">
                <a onclick="goBack()"><button type="button"><i class="fas fa-times"></i></button></a>
            </div>
            <div class="head"><i class="fas fa-users"></i>&nbsp;&nbsp;<?php echo htmlspecialchars($class_name); ?> </div>
            </div>
            <div class="card">
                <form action="add_student_processing.php" method="POST" onsubmit="return validateForm()">
                    <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
                    <div class="name">
                        <label for="Class-name">Full name</label>
                        <input type="text" name="full_name" id="full_name" placeholder="Enter student full name" required>
                        <span id="nameError" class="error"></span>
                    </div>
            
                   <div class="gender">
                     <label for="gender">Gender</label>
                    <div class="all">
                      <div class="male">
                       <input type="radio" name="gender" value="male" id="male" required>
                        <label for="">Male</label>
                        </div>
                        <div class="male">
                          <input type="radio" name="gender" value="female" id="male" required>
                          <label for="">Female</label>
                       </div>
                    </div>
                   </div>
            
                   <div class="number">
                    <div class="age">
                        <label for="age">Age</label>
                        <input type="number" id="age" name="age"  placeholder="Enter age">
                        <span id="ageError" class="error"></span>
                    </div>
                    <div class="age">
                        <label for="Mobile Number">Mobile Number</label>
                        <input type="number" name="mobile_number" value="+237 " onfocus="this.setSelectionRange(this.value.length, this.value.length);" id="phone" class="mobile" placeholder="enter mobile number">
                        <span id="phoneError" class="error"></span>
                    </div>
                   </div>
            
                   <div class="name">
                    <label for="email">Email address</label>
                    <input type="email" name="email" id="email" placeholder="Enter email address" required>
                </div>
            
                <div class="name">
                    <label for="Parent-contact">Parent/guidance contact</label>
                    <input type="number" name="parent_contact" id="parent_contact" placeholder="Enter parent contact" required>
                    <span id="parentError" class="error"></span>
                </div>
            
                    <div class="btns">
                    <button type="submit" name="submit_student">Submit</button>
                    <button type="reset">Refresh</button>
                </div>
                
            </form>
               </div>

        
        </div>

    </section>
    
</body>
<script>
    function goBack() {
    window.history.back();
}

function validateForm() {
    let valid = true;

    // Clear previous errors
    document.getElementById("nameError").textContent = "";
    document.getElementById("phoneError").textContent = "";
    document.getElementById("ageError").textContent = "";
    document.getElementById("parentError").textContent = "";

    // Name validation (letters and spaces only)
    const name = document.getElementById("full_name").value.trim();
    const namePattern = /^[A-Za-z\s]+$/;
    if (!namePattern.test(name)) {
        document.getElementById("nameError").textContent = "Name can only contain letters and spaces.";
        valid = false;
    }

    const parent_contact = document.getElementById("parent_contact").value.trim();
    const parentphonePattern = /^\d{9}$/;
    if (!parentphonePattern.test(parent_contact)) {
        document.getElementById("parentError").textContent = "Phone number must be exactly 9 digits.";
        valid = false;
    }
    
    // Phone number validation (digits only, 10 characters long)
    const phone = document.getElementById("phone").value.trim();
    const phonePattern = /^\d{9}$/;
    if (!phonePattern.test(phone)) {
        document.getElementById("phoneError").textContent = "Phone number must be exactly 9 digits.";
        valid = false;
    }

    // Age validation (must be between 5 and 100)
    const age = parseInt(document.getElementById("age").value, 10);
    if (isNaN(age) || age < 10 || age > 60) {
        document.getElementById("ageError").textContent = "Age must be a number between 10 and 60.";
        valid = false;
    }

    return valid; // Prevent form submission if invalid
}


</script>
</html>