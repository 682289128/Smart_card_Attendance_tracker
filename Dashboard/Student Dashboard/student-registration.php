<?php
    include 'database.php';
    session_start();
     
    $user_name = isset($_GET['student_full_name']) ? $_GET['student_full_name'] : $_SESSION['student_full_name'];; // Default to session ID if not provided
    $email = isset($_GET['email']) ? $_GET['email'] : $_SESSION['email']; // Default to session ID if not provided

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student S-tracker</title>
    <link rel="icon" href="../../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/student-registration.css?v=1.0">
    <link rel="stylesheet" href="../../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
        /* Basic styling for the page and success message */
        .error{
            color: red;
            bottom:0px;
        }
        .error-message{
            color:red;
            font-size:18px;
        }
        .error-messages {
            position: absolute;
            z-index: 100;
            left:30%;
            top:61%;
            background-color:#fff;
            box-shadow:2px 2px 2px 2px #26282817;
            margin-top: 20px;
            padding:14px;
            transition: opacity 8s ease-in-out;
            animation: fadeInOut 15s forwards;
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
        <header>
            <h2>Register as Student</h2>
        </header>
<!-- Display Error Messages -->
<!-- Display Error Messages -->
<?php if (isset($_SESSION['error_messages']) && !empty($_SESSION['error_messages'])): ?>
            <div class="error-messages">
                <?php foreach ($_SESSION['error_messages'] as $message): ?>
                    <div class="error-message"><?php echo $message; ?></div>
                <?php endforeach; ?>
            </div>
            <?php unset($_SESSION['error_messages']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="success-message"><?php echo $_SESSION['success_message']; ?></div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <div class="container">
            <div class="header">
                <div class="times"></div>
            </div>
            
            <div class="card">
                <form id="studentRegistrationForm" action="student-registration-processing.php" method="POST" onsubmit="return validateForm(event)">
                    <div class="name">
                        <label for="Class-name">Full name</label>
                        <input type="text" name="full_name" id="full_name" value="<?php echo $user_name?>">
                        <span id="nameError" class="error"></span>
                    </div>
            
                   <div class="gender">
                     <label for="gender">Gender</label>
                    <div class="all">
                      <div class="male">
                       <input type="radio" name="gender" value="male" id="male" >
                        <label for="">Male</label>
                        </div>
                        <div class="male">
                          <input type="radio" name="gender" value="female" id="male" >
                          <label for="">Female</label>
                       </div>
                    </div>
                   </div>
            
                   <div class="number">
                    <div class="age">
                        <label for="age">Age</label>
                        <input type="number" name="age" placeholder="Enter age">
                        <span id="ageError" class="error"></span>
                    </div>
                    <div class="age">
                        <label for="Mobile Number">Mobile Number</label>
                        <input type="number" name="phone" class="mobile" value="+237" placeholder="enter mobile number">
                        <span id="phoneError" class="error"></span>
                    </div>
                   </div>
            
                   <div class="class-email">
                        <div class="name">
                            <label for="email">Email address</label>
                            <input type="email" name="email" id="email" value="<?php echo $_SESSION['email'];?>">
                            <span class="error"></span>                          
                        </div>
                        <div class="name ">
                            <label for="email">Class code</label>
                            <input class="code" type="text" name="formatted_id" id="email" placeholder="Enter class code" >        
                        </div>
                    </div>
            
                <div class="name">
                    <label for="Parent-contact">Parent/guidance contact</label>
                    <input type="number" name="parent_contact" value="+237 " id="parent_contact" placeholder="Enter parent contact" >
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
    <script>
    function validateForm(event) {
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
    
    // Phone number validation (digits only, 9 characters long)
    const phone = document.getElementById("phone").value.trim();
    const phonePattern = /^\d{9}$/;
    if (!phonePattern.test(phone)) {
        document.getElementById("phoneError").textContent = "Phone number must be exactly 9 digits.";
        valid = false;
    }

    // Age validation (must be between 10 and 60)
    const age = parseInt(document.getElementById("age").value, 10);
    if (isNaN(age) || age < 10 || age > 60) {
        document.getElementById("ageError").textContent = "Age must be a number between 10 and 60.";
        valid = false;
    }

    // If not valid, prevent form submission
    if (!valid) {
        event.preventDefault(); // Prevent form submission
    }

    return valid; // Prevent form submission if invalid
}

</script>
</body>
</html>