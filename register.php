<?php
// Start the session
include 'database.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="./fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <title>validation page</title>
    <style>
        body{
            display:flex;
            align-items:center;
            justify-content:center;
            user-select:none;
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .container{
            width: 45%;
            height:85vh;
            box-shadow: 2px 2px 2px 2px rgba(0, 0, 0, 0.236);
            border-radius:16px;
        }
        .main{
            height:50%;
            width: 100%;
            flex-direction:column;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:16px;
            background-color:#269E42;
            border-top-right-radius:16px;
            border-top-left-radius:16px;
        }
        i{
            font-size:150px;
            color:#fff;
            border-radius:50%;
            box-shadow: 2px 2px 2px 2px rgba(0, 0, 0, 0.236);
        }
        span{
            font-size:42px;
            color:#fff;
            font-weight:600;
        }
        .down{
            height:50%;
            width: 100%;
            border-bottom-right-radius:16px;
            border-bottom-left-radius:16px;
            border-radius:24px;
            background-color:#fff;
            flex-direction:column;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        button{
            width: 100%;
            height:44px;
            color:#fff;
            font-size:20px;
            font-weight:600;
            border-radius:24px;
            border:none;
            cursor:pointer;
            background-image: linear-gradient(to left, #269E42, #01fb3bfb );
        }
        button:hover{
            background-image: linear-gradient(to left, #08de3abf, #1dff24db);
            background-color:  #01fb3bfb;
        }
        p{
            width:70%;
            font-size:30px;
            text-align:left;
            color: #269E42;
        }
        a{
            width: 45%;
            text-decoration:none;
            text-align:center;
            color:#fff;
        }

    </style>
</head>
<body>
    

<?php
// Step 2: Handling Connection to the database
 require __DIR__. "/database.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST"){

    redirect("registration.php", ["error" => "invalidrequest"]);
}
    else{ 

    // Get form data
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(isset($_POST['terms_and_conditions'])) {
        $terms_and_conditions = $_POST['terms_and_conditions'];
        $terms_and_conditions = 1;
        //echo 'Terms and Conditions accepted.';
    }else{
        $terms_and_conditions = 0;
       // echo 'Terms and conditions not accepted';
    }


    // Step 4: Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    //Hashed the confirm password
    

    $hashedconfirm_Password = password_hash($confirm_password, PASSWORD_DEFAULT);

    // Step 5: Insert user data into the Users table
    $query= "INSERT INTO Users (full_name, email, password, confirmed_password, terms_and_conditions) 
            VALUES ('$full_name', '$email', '$hashedPassword', '$hashedconfirm_Password', '$terms_and_conditions')";



    $result = mysqli_query($connection, $query);



//   

if($result ==true){
    $user = mysqli_insert_id($connection);
    $_SESSION['teacher_id'] = $user; // Unique session key for teachers
    $_SESSION['teacher_email'] = $email;
    $_SESSION['teacher_name'] = $full_name;
    // Redirect to the student dashboard
    $_SESSION['welcome'] = "<div class='welcome' id='welcome'>
    <span>Welcome to your dashbaord!</span>
</div>";
    echo "
    <div class='container'>
        <div class='main'>
            <i class='fas fa-check-circle'></i>
            <span>Success</span>
        </div>
        <div class='down'>
            <p>Congratulation Your Account has been successfully created</p>.
            <a href='./Dashboard/dashboard.php'><button>Continue</button></a>
        </div>
    </div>";
}
}
?>



</body>
</html>