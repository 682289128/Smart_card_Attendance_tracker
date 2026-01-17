
<?php
session_start(); // Start the session
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
unset($_SESSION['errors']); // Clear errors after displaying them
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="icon" href="../../Images/green logo1.png" type="image/png" >
    <link rel="stylesheet" href="./css/student-register.css?v=1.1">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
</head>
<body>
    <img src="../../Images/green logo1.png" alt="" width="6%">
                    <!-- Display errors -->
                    <?php if (!empty($errors)): ?>
                    <div class="error-box">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li style="color: red;"><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
    <div class="body">
    <div class="registration-container">
        <div class="form-box">
            <h2 class="h2" style="color:rgb(0, 119, 255); font-size:30px;">Register as a Student</h2>
            <form action="register-process.php" method="POST" id="registerForm">
                <div class="input-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" >
                </div>
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" >
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" >
                </div>
                <div class="btn">
                <button type="submit" id="login-button">
                    <span id="button-text">Register</span>
                    <span id="spinner" class="spinner"></span>
                </button>
                </div>
                <p class="redirect-text">
                    Already registered? <a href="./login.php">Log in</a>
                </p>
            </form>
        </div>
    </div>
    </div>
    <div id="progress-bar-container" style="display: none;">
        <div id="progress-bar"></div>
    </div>
</body>
<script>

document.getElementById("registerForm").addEventListener("submit", function(event) {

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
