<?php
  include 'database.php';
  session_start();
  $user_id = $_SESSION['teacher_id'];
  $user_name = $_SESSION['teacher_name'];

// Get the profile picture from the database and display
$query = "SELECT profile_pic FROM users WHERE id = $user_id";
$result = $connection->query($query);
$profile_picture = ($result->num_rows > 0) ? $result->fetch_assoc()['profile_pic'] : 'path_to_default_image/default.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>validate student attendance S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png">
    <link rel="stylesheet" href="./css/validate_attendance.css?v=1.1">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">

</head>
<body>
    <nav>
        <button onclick="goBack()" class="back-btn"><i class="fas fa-arrow-left"></i></button>
        <p class="head">Automatic Attendance Tracking</p>
        <div class="profile-section">
                <div class="profile-name">
                    <div class="pictures image" style=" background-image: url('<?php echo $profile_picture; ?>') " >
                        <i class="fas fa-user" style="display: <?Php echo $profile_picture ? 'none' : 'block'; ?>;" ></i>
                    </div>                 
                    <p><?php echo $user_name; ?><br> <a href="./profile.php">Edit profile</a></p>
                </div>
            </div>
    </nav>

    <div class="dialogue-box" id="dialogue">Please! Kindly Place your card on the scanner</div>

    
    <img id="image" class="presentation-image" src="../Images/Black suit woman strech hand forward.png" alt="" width="11%">
    <div id="scan-box" class="container">
        <h1 class="h1">Scan Your Smart Card</h1>
        <input type="text" id="cardInput" class="scan-box" autofocus placeholder="Place your card near the scanner">
        <div class="info-box">Waiting for scan...</div>
    </div>

    <div id="countdownDiv"></div>
    <div id="time-container" class="time-container">
        <div id="time"></div>
        <div id="date"></div>
    </div>
    

    <div id="successBox" class="message-box success">
        <div class="circle">
            <span class="tick">✔</span>
        </div>
        <div class="messages">
            <h2 data-text="Welcome! Attendance Marked Successfully" class="message success-message">Welcome! Attendance Marked Successfully</h2>
            <p class="sub-message">Enjoy your class.</p>
        </div>
    </div>

    <div id="errorBox" class="message-box error">
        <div class="circle">
            <span class="cross">✖</span>
        </div>
        <div class="messages">
            <h2 class="message error-message">Oops! Attendance Not Marked</h2>
            <p class="sub-message">Please try again or contact support.</p>
        </div>
    </div>


<!-- Background Animation -->
<div class="background">
       <div class="cube"></div>
       <div class="cube"></div>
       <div class="cube"></div>
       <div class="cube"></div>
      <div class="cube"></div>
    </div>

    <!-- Decorative Elements -->
    <div class="circle"></div>
    <div class="square"></div>
    <div class="triangle"></div>
    <div class="wave"></div>
    <div class="line"></div>
    <div class="dot"></div>
    <div class="circle" style="top: 60%; left: 70%;"></div>
    <div class="square" style="top: 40%; right: 10%;"></div>
    <div class="triangle" style="top: 80%; left: 30%;"></div>
    <div class="wave" style="top: 20%;"></div>
    <div class="line" style="left: 70%; height: 80px;"></div>
    <div class="dot" style="top: 5%; left: 50%;"></div>
    <div class="circle" style="bottom: 20%; right: 30%;"></div>
    <div class="square" style="bottom: 10%; left: 40%;"></div>
    <div class="triangle" style="bottom: 30%; right: 20%;"></div>
    <div class="wave" style="top: 50%;"></div>
    <div class="line" style="left: 20%; height: 50px;"></div>
    <div class="dot" style="top: 70%; left: 60%;"></div>



    
    <div class="table-container">
        <input type="text" id="search" class="search-bar" placeholder="Search student by name...">
        <table>
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th style="width:200px;">Profile and Name</th>
                    <th style="width:110px;">Start Time</th>
                    <th style="width:120px;">End Time</th>
                    <th style="width:260px;">Class/Depart</th>
                    <th style="width:200px;">Course/Subject</th>
                    <th style="width:170px;">Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="attendanceTable">
                
            </tbody>
        </table>
    </div>

    <script>

 function goBack() {
    window.history.back();
 }

 //Time and date

 function updateTimeAndDate() {
    const timeElement = document.getElementById("time");
    const dateElement = document.getElementById("date");

    const now = new Date();

    // Format time: HH:MM:SS
    const hours = now.getHours().toString().padStart(2, "0");
    const minutes = now.getMinutes().toString().padStart(2, "0");
    const seconds = now.getSeconds().toString().padStart(2, "0");

    const timeString = `${hours}:${minutes}:${seconds}`;

    // Format date: Monday 10 Feb, 2025
    const options = { weekday: "long", day: "numeric", month: "short", year: "numeric" };
    const dateString = now.toLocaleDateString("en-GB", options);

    // Update elements
    timeElement.textContent = timeString;
    dateElement.textContent = dateString;
}

// Update time every second
setInterval(updateTimeAndDate, 1000);
updateTimeAndDate(); // Call initially to prevent delay


 //Dialogue Box
 function showDialogue() {
            let box = document.getElementById("dialogue");
            box.style.opacity = "1";  // Fade in
            setTimeout(() => {
                box.style.opacity = "0";  // Fade out
            }, 6000);  // Keep visible for 10s
        }

        // Initial display
        showDialogue();
        // Repeat every 12 seconds (10s visible + 2s hidden)
        setInterval(showDialogue, 9000);


 //Success message        
function showSuccessMessage() {
    let box = document.getElementById("successBox");
    box.classList.add("show");
    setTimeout(() => {
        box.classList.remove("show");
    }, 7000);
}

function showErrorMessage() {
    let box = document.getElementById("errorBox");
    box.classList.add("show");
    setTimeout(() => {
        box.classList.remove("show");
    }, 7000);
}

// Example usage:
// showSuccessMessage(); // Call this when a student is marked present
// showErrorMessage(); // Call this when attendance marking fails



// Search functionality for table
document.getElementById('search').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#attendanceTable tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});


// Handling response from PHP and calling the respective functions
document.getElementById("cardInput").addEventListener("input", function () {
    let cardID = this.value.trim();
    
    if (cardID.length == 10) { 
        document.querySelector(".info-box").innerText = "Processing...";
        this.disabled = true; // Disable input to prevent multiple scans

        setTimeout(() => {
            fetch("mark_attendance.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "card_id=" + cardID
            })
            .then(response => response.text())
            .then(data => {
                document.querySelector(".info-box").innerText = data;
                document.getElementById("cardInput").value = ""; // Clear input for next scan
                document.getElementById("cardInput").disabled = false; // Re-enable input
                document.getElementById("cardInput").focus(); // Refocus input

                let infoBox = document.querySelector(".info-box");
                if (data.includes("recorded")) {
                 infoBox.innerText = data;
                 infoBox.classList.add("completed-successful");
                 infoBox.classList.remove("Not-successful");
                    showSuccessMessage(); // Show success message
                    document.getElementById("successBox").style.index = "1000";
                    document.getElementById("errorBox").style.index = "0";
                } else if (data.includes("Error")) {
                    infoBox.innerText = data;
                 infoBox.classList.add("Not-successful");
                 infoBox.classList.remove("completed-successful");
                    showErrorMessage(); // Show error message
                    document.getElementById("errorBox").style.index = "1000";
                    document.getElementById("successBox").style.index = "1000";
                }

                // Show the table when the first attendance is marked
                document.querySelector(".table-container").style.display = "block";
                document.getElementById("scan-box").style.position = "absolute";
                document.getElementById("scan-box").style.top = "12%";
                document.getElementById("scan-box").style.left = "5%";
                document.getElementById("scan-box").style.padding = "32px";
                document.getElementById("time-container").style.top = "17%";
                document.getElementById("time-container").style.right = "17%";
                document.getElementById("image").style.display = "none";
                document.getElementById("dialogue").style.display = "none";
                document.getElementById("countdownDiv").style.top = "47%";
            })
            .catch(error => {
                console.error("Error:", error);
                document.querySelector(".info-box").innerText = "Error processing request.";
                document.getElementById("cardInput").disabled = false; // Re-enable input
            });
        }, 2000); // 2-second delay
    } else {
        document.querySelector(".info-box").innerText = "Card Id must be exactly 10 digits";
    }
});




document.addEventListener("DOMContentLoaded", function () {
    let searchBox = document.getElementById("search");
    let isSearching = false; // Track if user is searching
    let lastAttendanceId = null; // Store the last attendance ID to detect new records

    function fetchAttendance() {
        if (isSearching) return; // Stop auto-fetch when searching

        fetch("fetch_smart_attendance.php")
            .then(response => response.json())
            .then(data => {
                const tableBody = document.getElementById("attendanceTable");

                tableBody.innerHTML = ""; // Clear existing rows before updating

                data.forEach((record, index) => {
                    const row = document.createElement("tr");
                    row.dataset.id = record.attendance_id;

                    // Highlight only the newest record
                    if (!lastAttendanceId || record.attendance_id > lastAttendanceId) {
                        row.classList.add("highlight-row");
                        setTimeout(() => row.classList.remove("highlight-row"), 3000);
                        lastAttendanceId = record.attendance_id;
                    }

                    row.innerHTML = `
                        <td style="width:50px;">${index + 1}</td>
                        <td style="width:200px;">
                            <div class="profile-name">
                                <div class="picture" style="background-image: url('${record.profile_picture ? record.profile_picture : '../Images/male-student-icon-png_251938 1.png'}');"></div>
                                <span>${record.student_name}</span>
                            </div>
                        </td>
                        <td style="width:110px;">${record.start_time}</td>
                        <td style="width:120px;">${record.end_time || "N/A"}</td>
                        <td style="width:260px;">${record.class_name}</td>
                        <td style="width:200px;">${record.subject_name}</td>
                        <td style="width:190px;">
                            <div class="status">
                                <label class="present">
                                    <input type="radio" name="status${record.attendance_id}" value="Present" disabled ${record.status === 'present' ? 'checked' : ''}>
                                    <span>P</span>
                                </label>
                                <label class="late">
                                    <input type="radio" name="status${record.attendance_id}" value="Late" disabled ${record.status === 'late' ? 'checked' : ''}>
                                    <span>L</span>
                                </label>
                                <label class="absent">
                                    <input type="radio" name="status${record.attendance_id}" value="Absent" disabled ${record.status === 'absent' ? 'checked' : ''}>
                                    <span>A</span>
                                </label>
                            </div>
                        </td>
                        <td>
                            <span class="delete-icon" data-id="${record.attendance_id}">
                                <i class="fas fa-trash"></i>
                            </span>
                        </td>
                    `;

                    tableBody.appendChild(row); // Append at the bottom to maintain ascending order
                });

         addDeleteEventListeners();
            })
            .catch(error => console.error("Error fetching attendance:", error));
    }


    function addDeleteEventListeners() {
        document.querySelectorAll(".delete-icon").forEach(icon => {
            icon.replaceWith(icon.cloneNode(true)); // Remove old event listeners
        });

        document.querySelectorAll(".delete-icon").forEach(icon => {
            icon.addEventListener("click", function () {
                const attendanceId = this.getAttribute("data-id");

                if (confirm("Are you sure you want to delete this attendance record?")) {
                    fetch("fetch_smart_attendance.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: `delete_id=${attendanceId}`
                    })
                    .then(response => response.text())
                    .then(data => {
                        alert(data);
                        fetchAttendance();
                    })
                    .catch(error => console.error("Error deleting attendance:", error));
                }
            });
        });
    }

    // Search functionality
    searchBox.addEventListener("input", function () {
        isSearching = this.value.length > 0; // If user is typing, stop auto-fetch

        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll("#attendanceTable tr");

        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? "" : "none";
        });
    });

    // Automatically fetch attendance every 5 seconds when not searching
    setInterval(fetchAttendance, 800);

    fetchAttendance();
});




//MARK AUTOMATIC ABSENT

function autoMarkAbsentAndUpdateCountdown() {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "mark_absent.php", true);
    xhr.responseType = "json";

    xhr.onload = function () {
        if (xhr.status === 200) {
            var response = xhr.response;

            console.log(response.absence_marking); // Debugging

            if (response.absence_marking) {
                var absenceDiv = document.getElementById("absenceDiv");
                absenceDiv.innerHTML = response.absence_marking;
                absenceDiv.style.color = "red";
                absenceDiv.style.fontSize = "20px";
                absenceDiv.style.fontWeight = "bold";
                absenceDiv.style.padding = "10px";
                absenceDiv.style.border = "2px solid red";
                absenceDiv.style.textAlign = "center";
                absenceDiv.style.marginTop = "10px";
            }

            if (response.countdown_message) {
                var countdownDiv = document.getElementById("countdownDiv");
                countdownDiv.innerHTML = response.countdown_message;
                countdownDiv.style.color = "blue";
                countdownDiv.style.fontSize = "30px";
                countdownDiv.style.fontWeight = "bold";
                countdownDiv.style.padding = "10px";
                countdownDiv.style.border = "2px solid blue";
                countdownDiv.style.textAlign = "center";
                countdownDiv.style.backgroundColor = "yellow";

                // Play alert sound
                var sound = new Audio('./Audio/Gym_Class_Heroes__Stereo_Hearts_ft._Adam_Levine_%5BOFFICIAL_VIDEO%5D(128k).m4a');  // Specify your audio file here
                sound.play();  // Play the sound
            }
        } else {
            console.log("Error: " + xhr.status);
        }
    };

    xhr.onerror = function () {
        console.log("Error running automatic absence marking.");
    };

    xhr.send();
}

// Run the script every 60 seconds (1 minute)
setInterval(autoMarkAbsentAndUpdateCountdown, 100);


    </script>
</body>
</html>


