<!--
<?php
// Ensure error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'database.php';
session_start();


$user_name = $_SESSION['student_full_name'];
$user_id = $_SESSION['student_id']; // Current logged-in user ID
$student_id = $user_id;

$currentTime = new DateTime('now', new DateTimeZone('Africa/Douala'));
$currentDate = $currentTime->format('Y-m-d');

$spacePos = strpos($user_name, ' ');

  if ($spacePos !== false) {
    $firstName = substr($user_name, 0, $spacePos);
    $lastName = substr($user_name, $spacePos + 1);
  } else {
    $firstName = $user_name;
    $lastName = '';
  }



// Fetch profile picture from the database
$query = "SELECT profile_picture FROM students WHERE student_accounts_id = ?";
$stmt = $connection->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $profile_picture = '../uploads/' . $row['profile_picture'];
    
    // Check if the file exists
    if (!file_exists($profile_picture) || empty($row['profile_picture'])) {
        $profile_picture = 'path_to_default_image/default.jpg';
    }
} else {
    $profile_picture = 'path_to_default_image/default.jpg';
}

// Close statement
$stmt->close();
?>
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student-Report S-tracker</title>
    <link rel="icon" href="../../Images/green logo.png" type="image/png">
    <link rel="stylesheet" href="./css/complain.css?v=1.0">
    <link rel="stylesheet" href="../../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
    <style>
        .h3{
            position: relative;
            right: 200px;
            font-size:24px;
            font-weight:normal;
        }
 
    </style>
</head>
<body>

 
    <main>
        <div class="logo">
            <img src="../../Images/green logo.png" width="80px">
            <span class="span">Smart Attendance<br>System</span>
            <aside>
                <a href="./student_dashboard.php"><i class="fas fa-tachometer"></i><span>Dashboard</span></a>
            <a href="./scan_history.php"><i class="fas fa-tachometer"></i><span>Scan History</span></a>
            <a href="card_management.php"><i class="fas fa-tachometer"></i><span>Card Management</span></a>
            <a href="complaints.php" class="active"><i class="fas fa-tachometer"></i><span>Submit Complaints</span></a>

            </aside>
        </div>
        <a href="" class="logout"><i class="fas fa-sign-out-alt"></i>Log out</a>
    </main>

    <section>
        <header class="main-header">
        <h2>Submit Complaints</h2>
                
            <div class="profile-section">
                <div class="profile-name">
                <div class="pictures image" style="background-image: url('<?php echo $profile_picture; ?>');">
                    <i class="fas fa-user" style="display: <?php echo file_exists($profile_picture) && !empty($row['profile_picture']) ? 'none' : 'block'; ?>;"></i>
                </div>                 
                <p><?php echo $user_name; ?><br> <a href="../studentProfile.php?student_id=<?php echo $_SESSION['student_id']; ?>">Edit profile</a></p>
                </div>
             </div>
        </header>
        <header class="test-header">

        </header>



    <div class="container">
        <h2>Attendance Complaints</h2>

        <!-- Complaint Status Cards -->
        <!-- Complaint Guidance Section -->
<div class="dashboard">
    <div class="status-card info">
        <i class="fa fa-lightbulb"></i>
        <p>Facing attendance issues? Ensure your smart card is scanned properly before raising a complaint.</p>
    </div>
    <div class="status-card tip">
        <i class="fa fa-exclamation-circle"></i>
        <p>Complaints should be submitted within 24 hours of the attendance issue for faster resolution.</p>
    </div>
    <div class="status-card advice">
        <i class="fa fa-check-circle"></i>
        <p>Need help? The admin team reviews all complaints fairly. Provide clear details for quick assistance.</p>
    </div>
</div>



                <!-- Complaint Trigger Card -->
                <button class="complaint-card" id="openModal">
                <i class="fa fa-folder-open"></i>
            <p>Submit a Complaint</p>
        </button>

        <!-- Complaint History Table -->
        <h3>Complaint History</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>complain</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Admin Response</th>
                </tr>
            </thead>
            <tbody id="complaintHistory">
                <tr>
                    <td>001</td>
                    <td>March 20, 2025</td>
                    <td class="pending">Pending</td>
                    <td>—</td>
                </tr>
            </tbody>
        </table>
    </div>


    <!-- Modal structure -->
<div id="responseModal" class="modal">
    <div class="modal-content">
        <span id="closeModal" class="close-btn">&times;</span>
        <h3>Admin Response</h3>
        <p id="modalResponseText"></p>
    </div>
</div>



<!-- Complaint Modal -->
<div id="complaintModal" class="modal">
    <div class="modal-content">
        <i class="fas fa-times close" onclick="closeComplaintModal()"></i>
        <h2>Submit a Complaint</h2>

        <!-- Complaint Form -->
        <form id="complaintForm">
            <!-- Complaint Category -->
            <label for="category">Complaint Category</label>
            <select id="category" name="category" required>
                <option value="" disabled selected>Select Category</option>
                <option value="Attendance Error">Attendance Error</option>
                <option value="Wrong Status">Wrong Status</option>
                <option value="Card Issue">Card Issue</option>
                <option value="Other">Other</option>
            </select>

            <!-- Complaint Details -->
            <label for="details">Complaint Details</label>
            <textarea id="details" name="details" placeholder="Describe your issue..." required></textarea>

            <!-- Attach Evidence -->
            <div class="file-upload">
                <label for="evidence">
                    <i class="fa fa-upload"></i>
                    <p>Attach Evidence</p>
                </label>
                <input type="file" id="evidence" name="evidence">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">Submit Complaint</button>
        </form>
    </div>
</div>




<div id="loading-container">
        <div class="loading-spinner">
            <span class="loading-text">loading</span>
        </div>
    </div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
    const loadingContainer = document.getElementById("loading-container");

    // Delay for links before navigating
    document.querySelectorAll("a").forEach(link => {
        if (link.href) {
            link.addEventListener("click", function (event) {
                event.preventDefault();
                loadingContainer.style.display = "flex";
                setTimeout(() => {
                    window.location.href = link.href;
                }, 1500);
            });
        }
    });

    // Delay for form submissions
    document.querySelectorAll("form").forEach(form => {
        form.addEventListener("submit", function () {
            loadingContainer.style.display = "flex";
        });
    });

    // Hide loading screen when the page fully loads
    window.addEventListener("load", function () {
        loadingContainer.style.display = "none";
    });
});






document.addEventListener("DOMContentLoaded", function () {
    const openModal = document.getElementById("openModal");
    const modal = document.getElementById("complaintModal");
    const closeModal = document.querySelector(".close");
    const form = document.getElementById("complaintForm");
    const complaintHistory = document.getElementById("complaintHistory");

    // Open modal
    openModal.addEventListener("click", () => modal.style.display = "flex");

    // Close modal
    closeModal.addEventListener("click", () => modal.style.display = "none");

    // Handle form submission
    form.addEventListener("submit", function (e) {
        e.preventDefault();
        
        const category = document.getElementById("complaintCategory").value;
        const details = document.getElementById("complaintDetails").value;

        if (!details.trim()) {
            alert("Please enter complaint details.");
            return;
        }

        // Add to complaint history
        const newRow = document.createElement("tr");
        newRow.innerHTML = `
            <td>00${complaintHistory.children.length + 1}</td>
            <td>${new Date().toDateString()}</td>
            <td class="pending">Pending</td>
            <td>—</td>
        `;

        complaintHistory.appendChild(newRow);
        modal.style.display = "none";
    });
});



// Open Modal
function openComplaintModal() {
    document.getElementById('complaintModal').style.display = 'flex';
}

// Close Modal
function closeComplaintModal() {
    document.getElementById('complaintModal').style.display = 'none';
}





// Function to open the modal
function openModal(responseText) {
    const modal = document.getElementById("responseModal");
    const modalText = document.getElementById("modalResponseText");
    modalText.textContent = responseText;

    modal.style.display = "block"; // Show modal
}

// Close the modal
const closeModalButton = document.getElementById("closeModal");
closeModalButton.addEventListener("click", function() {
    const modal = document.getElementById("responseModal");
    modal.style.display = "none"; // Hide modal
});

// Close the modal if the user clicks outside of it
window.onclick = function(event) {
    const modal = document.getElementById("responseModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
};





document.getElementById("complaintForm").addEventListener("submit", function (event) {
    event.preventDefault();

    let formData = new FormData(this);  // Collect form data
    fetch("submit_complaint.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert("Complaint submitted successfully!");
            location.reload();
            document.getElementById("complaintForm").reset();
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(error => console.error("Error:", error));
});





document.addEventListener("DOMContentLoaded", function () {
    fetchComplaints();
});

function fetchComplaints() {
    fetch("fetch_complaints.php")
        .then(response => response.json())
        .then(data => {
            const tableBody = document.getElementById("complaintHistory");
            tableBody.innerHTML = "";

            data.forEach(complaint => {
                let adminResponseContent = "";
                let responseButton = "";

                // Check if the response exists or not
                if (complaint.response) {
                    responseButton = `<button class="view-response-btn" data-id="${complaint.id}">View</button>`;
                } else {
                    adminResponseContent = "No Response";
                }

                const row = `<tr>
                    <td>${complaint.id}</td>
                    <td>${complaint.category}</td>
                    <td>${new Date(complaint.created_at).toLocaleDateString()}</td>
                    <td class="${complaint.status.toLowerCase()}">${complaint.status}</td>
                    <td>${adminResponseContent || responseButton}</td>
                </tr>`;
                tableBody.innerHTML += row;
            });

            // Add event listener to "View Response" buttons
            const viewResponseButtons = document.querySelectorAll(".view-response-btn");
            viewResponseButtons.forEach(button => {
                button.addEventListener("click", function () {
                    const complaintId = button.getAttribute("data-id");
                    const complaint = data.find(c => c.id == complaintId);
                    openModal(complaint.response); // Open modal with admin response
                });
            });
        })
        .catch(error => console.error("Error fetching complaints:", error));
}
setInterval(fetchComplaints, 5000);

</script>
</body>
</html>