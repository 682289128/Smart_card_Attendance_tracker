<?php
    
    include 'database.php';
    session_start();

    if (isset($_GET['class_id'])){
        $class_id = intval($_GET['class_id']);
        $_SESSION['class_id'] = $class_id;
        $stmt = $connection->prepare("SELECT class_name FROM classes WHERE id = ?");
        $stmt->bind_param("i", $class_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0){
            $class_data = $result->fetch_assoc();
            $class_name = $class_data['class_name'];
        }else{
            
        header('Location: ./dashboard.php');
        exit();
        }
    }else{
           
        header('Location: ./dashboard.php');
        exit();

    }
    $success = "";
if (isset($_SESSION['success_message_course'])){
    $success = $_SESSION['success_message_course'];

    unset($_SESSION['success_message_course']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/add course.css?v=1.2">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
        

        .success-message {
            position: absolute;
            left:23%;
            top:66%;
            padding: 12px;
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
        }
    </style>
</head>
<body>

 
   

    <section>
        

       <?php   if (!empty($success)):  ?>
        <?php echo "
    <div class='body-success-message'>
        <div class='success-message' id='success-message'>
        $success.
    </div>
    </div>
"; ?>

        <?php endif; ?>
        <div class="container">
        <form action="add_subject_processing.php" method="POST">
            
        <div class="header">
            <div class="head">
                <i class="fas fa-book-open"></i>&nbsp;&nbsp;Add New Course in <?php echo htmlspecialchars($class_name); ?></div>
                <i onclick="goBack()" class="fas fa-times"></i>
            </div>
        
        <header>
            <h2>Add Course(s)</h2>
            <div id="schedule-container">
        <!-- Day and Time inputs will appear here -->
            </div>
           <button type="button" id="add-schedule-btn">Set Course day and time</button>

        </header>
            <div class="card">
                
                <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
                <div class="name">
                    <label for="course-name">Course/Subject name</label>
                    <input type="text" name="class_subject" id="class_subject" placeholder="Enter course/subject name" required>
                </div>
        
                <div class="desc">
                    <label for="course-description">Lecturer</label>
                    <textarea name="description" id="description" class="description" placeholder="Lecturer's name(Optional)"></textarea>
                </div>
                <div class="btns">
                <button type="submit" name="submit_subject">Submit</button>
                <button type="reset" >refresh</button>
            </div>
        </div>
    </form>
        
        </div>

    </section>
    <script>
            function goBack() {
    window.history.back();
}

        // Optional: Automatically hide the message after 3 seconds (if animation is not enough)
        setTimeout(function() {
            var messageDiv = document.getElementById('success-message');
            messageDiv.style.opacity = '0';  // This will make the message fade out
        }, 3000);  // 3000ms = 3 seconds

    

        document.getElementById('add-schedule-btn').addEventListener('click', function () {
    const scheduleContainer = document.getElementById('schedule-container');

    // Create a new row for day, time, and duration
    const scheduleRow = document.createElement('div');
    scheduleRow.className = 'schedule-row';

    // Create select input for days
    const daySelect = document.createElement('select');
    daySelect.name = 'days[]';
    daySelect.required = true;
    const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    days.forEach(day => {
        const option = document.createElement('option');
        option.value = day;
        option.textContent = day;
        daySelect.appendChild(option);
    });

    // Create time input
    const timeInput = document.createElement('input');
    timeInput.type = 'time';
    timeInput.name = 'times[]';
    timeInput.required = true;

    // Create select input for course duration
    const durationSelect = document.createElement('select');
    durationSelect.name = 'durations[]';
    durationSelect.required = true;
    
    // Duration options (starting from 15 minutes)
    const durations = ['5','10','15', '30', '45', '60', '75', '90', '105', '120']; // Minutes
    durations.forEach(duration => {
        const option = document.createElement('option');
        option.value = duration;
        option.textContent = `${duration} minutes`;
        durationSelect.appendChild(option);
    });

    // Create delete button
    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.className = 'delete-btn';
    deleteButton.textContent = 'x';
    deleteButton.addEventListener('click', function () {
        scheduleRow.remove();
    });

    // Add inputs and delete button to the row
    scheduleRow.appendChild(daySelect);
    scheduleRow.appendChild(timeInput);
    scheduleRow.appendChild(durationSelect);
    scheduleRow.appendChild(deleteButton);

    // Add the row to the container
    scheduleContainer.appendChild(scheduleRow);
});

    </script>
</body>
</html>