<?php
include('database.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - S-tracker</title>
    <link rel="icon" href="./Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./CSS/registration.css?=1.0">
    <link rel="stylesheet" href="./fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="./fontawesome-free-6.5.2-web/css/fontawesome.min.css">
</head>

<body>
    <img src="./Images/green logo1.png" width="5%" alt="">
    <div class="main-container">
        <nav>
            <h2>Register as Admin</h2>
        </nav>

        <form action="register.php" method="POST" id="registerForm">
            <div class="section">
                <div class="entery">
                    <label for="full_name">Full Name</label>
                    <input type="text" name="full_name" id="full_name" placeholder="Enter your name" >
                </div>
                <span class="error_message" id="name_Error"></span>
            </div>

            <div class="section">
                <div class="entery">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" placeholder="Enter email address" >
                </div>
                <span class="error_message" id="email_Error"></span>
            </div>

            <div class="section">
                <div class="entery">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Create a password" >
                </div>
                <span class="error_message" id="passwordError"></span>
            </div>

            <div class="section">
                <div class="entery">
                    <label for="confirm_password">Confirm password</label>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="confirm password"
                        >
                </div>
                <span class="error_message" id="confirm_passwordError"></span>
            </div>

            <div class="btn">
                <button type="submit" id="login-button">
                    <span id="button-text">Login</span>
                    <span id="spinner" class="spinner"></span>
                </button>
                <div class="bottom">
                    <div class="agreement">
                        <input type="checkbox" name="terms_and_conditions" id="terms_and_conditions" value="1">
                        <span class="term-condition">Agreement with terms and conditions</span>
                    </div>
                    <a class="signup" href="./login.php">Already have an account</a>
                </div>
            </div>
        </form>
    </div>

    <div id="progress-bar-container" style="display: none;">
        <div id="progress-bar"></div>
    </div>

</body>

<script>
    // JavaScript function for form validation
    document.getElementById("registerForm").addEventListener("submit", function(event) {
        // Set all error messages to none initially
        document.querySelectorAll('.error_message').forEach(error => {
            error.style.display = 'none';
        });

        // Get form input values
        const name = document.getElementById("full_name").value;
        const email = document.getElementById("email").value;
        const password = document.getElementById("password").value;
        const confirmPassword = document.getElementById("confirm_password").value;

        // Initial validation checks
        let isValid = true;

        if (name == "" || email == "" || password == "" || confirmPassword == "") {
            document.getElementById('name_Error').textContent = 'Require Entry';
            document.getElementById('email_Error').textContent = 'Require Entry';
            document.getElementById('passwordError').textContent = 'Require Entry';
            document.getElementById('confirm_passwordError').textContent = 'Require Entry';
            isValid = false;
        }

        if (password.length < 8) {
            document.getElementById('passwordError').textContent = "Password must be at least 8 characters long";
            document.getElementById('passwordError').style.display = 'block';
            isValid = false;
        }

        if (password !== confirmPassword) {
            document.getElementById('confirm_passwordError').textContent = "Password does not match";
            document.getElementById('confirm_passwordError').style.display = 'block';
            isValid = false;
        }

        if (!isValid) {
            event.preventDefault(); // Prevent form submission if validation fails
            return;
        }

        // If validation passes, show the loading animation and prevent immediate form submission
        event.preventDefault();

        const buttonText = document.getElementById("button-text");
        const spinner = document.getElementById("spinner");
        buttonText.textContent = "Registering...";
        spinner.style.display = "inline-block"; // Show the spinner

        // Delay for 2 seconds before showing the progress bar
        setTimeout(function() {
            const progressBarContainer = document.getElementById("progress-bar-container");
            progressBarContainer.style.display = "block"; // Display the progress bar

            const progressBar = document.getElementById("progress-bar");
            progressBar.style.animation = "decreaseProgress 3.5s linear forwards"; // Adjust duration here

            // Keep the spinner spinning while the progress bar is decreasing
            spinner.style.animation = "spin 1s linear infinite";

            // After the progress bar completes, submit the form
            setTimeout(function() {
                document.getElementById("registerForm").submit(); // Submit the form after progress bar finishes
            }, 3500); // This matches the duration of the progress bar animation

        }, 3000); // 1-second delay before starting the progress bar animation
    });
</script>

</html>
