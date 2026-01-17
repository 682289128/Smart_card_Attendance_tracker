<?php
       
       session_start();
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
    <title>Add Specialty S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/add-specialty.css?v=1.0">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
        /* Basic styling for the page and success message */
        
        .success-message {
            position: absolute;
            left:45%;
            top:50%;
            padding: 20px;
            background-color: #fff;
            box-shadow:1px 1px 1px 1px #01010146;
            color: #4caf50;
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
        }
    </style>

</head>
<body>

 
   

    <section>

    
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
        <header>
            <h2>Add Specialty</h2>
        </header>
            <div class="header">
            <div class="times">
                <a onclick="goBack()"><button type="button"><i class="fas fa-times"></i></button></a>
            </div>
            <div class="head"><i class="fas fa-book-open"></i>&nbsp;&nbsp;Add New Specialty/Class</div>
            </div>
            <div class="card">
                <form action="add_class_process.php" method="POST">
                <div class="name">
                    <label for="course-name">Specialty/class name</label>
                    <input type="text" name="class_name" id="class_name" placeholder="Enter Specialty/class name" required>
                </div>
        
                <div class="desc">
                    <label for="course-description">Class Delegate</label>
                    <textarea name="description" id="description" class="description" placeholder="Class delegate's name class(Optional)"></textarea>
                </div>
                <div class="btns">
                <button  type="submit" name="submit_class">Save</button>
                <button type="reset">Refresh</button>
            </div>
            </form>
               </div>

        
        </div>

    </section>
    
</body>
<script>
            // JavaScript function to go back to the previous page
            function goBack() {
            window.history.back();
        }
        // Optional: Automatically hide the message after 3 seconds (if animation is not enough)
        setTimeout(function() {
            var messageDiv = document.getElementById('success-message');
            messageDiv.style.opacity = '0';  // This will make the message fade out
        }, 3000);  // 3000ms = 3 seconds
    </script>
</html>