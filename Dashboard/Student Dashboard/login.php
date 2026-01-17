<?php 
   
   session_start();

   $error_message = "";
   $error_message_desc = "";
   if (isset($_SESSION['error']) && isset($_SESSION['error_desc'])) {
    $error_message = $_SESSION['error'];
    $error_message_desc = $_SESSION['error_desc'];

    unset($_SESSION['error']);
    unset($_SESSION['error_desc']);
   }
?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student login - S-tracker</title>
    <link rel="icon" href="../../Images/green logo1.png" type="image/png" >
    <link rel="stylesheet" href="./CSS/login.css?v=1.0">
    <link rel="stylesheet" href="../../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
        .error_container{
          width: 100%;
          height:115vh;
          overflow:hidden;
          display:flex;
          align-items:center;
          justify-content:center;
          background-color: rgba(0, 0, 0, 0.87);
          position: absolute;
        }
      .error{
        width: 40%;
        height:70vh;
        flex-direction:column;
        display:flex;
        align-items:center;
        justify-content:center;
        background-color:#fff;
        border-radius:12px;
        .error_desc{
          width: 80%;
          margin-top:-2%;
          text-align:center;
            font-size:20px;
            color:#000;
        }
        .error_message{
          width: 80%;
          text-align:center;
          font-weight:600;
          font-size:32px;
          color:#269E42;
        }
        .fa-exclamation-triangle{
          font-size:150px;
          color:red;
        }
        .ok-btn{
          width: 25%;
          height:48px;
          border-radius:24px;
          color:#fff;
          font-size:20px;
          font-weight:600;
          border:none;
            cursor:pointer;
            background-image: linear-gradient(to left, #269E42, #01fb3bfb );
        }
        .ok-btn:hover{
            background-image: linear-gradient(to left, #08de3abf, #1dff24db);
            background-color:  #01fb3bfb;
        }

      }
    </style>
</head>
<body>
    
      <nav>
      <img src="../../Images/green logo1.png" alt="" width="6%">
        <h2>Welcome Login to Continue</h2>
      </nav>
        <h3>Login</h3>
        <?php
         if (!empty($error_message) && !empty($error_message_desc)):?>
        
        <div class="error_container" id="error">
         <div class="error">
          <i class="fas fa-exclamation-triangle"></i>
          <?php echo "<p class='error_message'>$error_message</p>"; ?>
          <?php echo "<p class='error_desc'>$error_message_desc</p>"; ?>
          <button class="ok-btn" onclick="error_box()">OK</button>
         </div>
         </div>
         <?php endif ?>
        
      <div class="main-container">
        <form action="user_login.php" method="POST">
            <div class="entery">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" placeholder="Enter email address">
            </div>

            <div class="sub-container">    
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter password"> 
                    <a href="./forgot-password.html">Forgot Password?</a>  
            </div>
            
            <button type="submit" >Login</button>
            <div class="m-line">
               <div class="line"></div><span>or sign up with</span><div class="line"></div>
            </div>
            <div class="google">
            <button class="button" type="button"><img src="./Images/kisspng-google-logo-5b02bbe1d5c6e0.2384399715269058258756-removebg-preview.png" width="25px" alt="">Sign up with google</button>
            <span>Don't have an account? <a href="./student-register.html">sign up</a></span>
        </div>
        </form>
      </div>

</body>
<script>
   function error_box(){
        var open_nav = document.getElementById("error");
        
            open_nav.style.width = "0%";
    
    }
</script>
</html>