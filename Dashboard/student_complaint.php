<?php
session_start();
include('database.php');  // Include the database connection

// Fetch the user's profile picture path from the database
// Get selected class ID from the GET request
$selected_class_id = isset($_GET['class_id']) ? $_GET['class_id'] : null;
$user_name = $_SESSION['teacher_name'];
$user_id = $_SESSION['teacher_id'];; // Current logged-in user ID
// Check if the user is logged in and user ID is set in session\

$query = "SELECT profile_pic FROM users WHERE id = $user_id";
$result = $connection->query($query);

if($result->num_rows > 0){
    $row =$result->fetch_assoc();
    $profile_picture = $row['profile_pic']; 
}else{
    $profile_picture = 'path_to_default_image/default.jpg';
}
?>


<html lang="en"></html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile S-tracker</title>
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="./css/student_complaint.css?v=1.1">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
</head>
<body>

 
    <main>
        <div class="logo">
            <img src="../Images/green logo.png" width="70px">
            <span class="span">Smart Attendance<br>System</span>
            <aside>
                <a href="./dashboard.php" ><i class="fas fa-tachometer"></i><span>Get Started</span></a>
                <a href="./report.php" ><i class="fas fa-file-alt"></i><span>Dashboard</span></a>
                <a href="./Attendance.php" ><i class="fas fa-clipboard"></i><span>Take Attendance</span></a>
                <a href="./student.php"><i class="fas fa-users-cog"></i><span>All Students</span></a>
                <a href="./student_complaint.php" class="active"><i class="fas fa-cogs"></i><span>Students complaints</span></a>
                <a href="./help-and-feedback.php" ><i class="fas fa-question-circle"></i><span>Help/Support</span></a>
            </aside>
        </div>
        <a id="logout-btn" class="logout"><i class="fas fa-sign-out-alt"></i>Log out</a>
    </main>

    <section>
        <header class="header">
            <h2>Student complaints</h2>
            <div class="profile-section">
                <div class="profile-name">
                <div class="pictures image" style=" background-image: url('<?php echo $profile_picture; ?>') " >
                    <i class="fas fa-user" style="display: <?Php echo $profile_picture ? 'none' : 'block'; ?>;" ></i>
                </div>                 
                <p><?php echo $user_name; ?><br> <a href="./profile.php">Edit profile</a></p>
                </div>
             </div>
        </header>
        <header class="sub-head">

        </header>
    
        <div class="container">
        <h1>Manage Student Complaints</h1><br>
        <p class="head">Review and respond to student complaints regarding attendance issues.</p>

        <!-- Filters -->
        <div class="filters">
            <input type="text" id="search" placeholder="Search by Student Name">
            <select id="filterStatus">
                <option value="all">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="resolved">Resolved</option>
                <option value="rejected">Rejected</option>
            </select>
            <select id="filterCategory">
                <option value="all">All Categories</option>
                <option value="Attendance Error">Attendance Error</option>
                <option value="Wrong status">Wrong status</option>
                <option value="card issue">card issue</option>
                <option value="other">Other</option>
            </select>
        </div>

        <!-- Complaints Table -->
         <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>Category</th>
                    <th>Date Submitted</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="complaintTable">
                <!-- Complaints will be populated here using JavaScript -->
            </tbody>
        </table>
        </div>
    </div>

 
<!-- Complaint Details Modal -->
<div id="complaintModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()"><i class="fas fa-times"></i></span>
        <h2>Complaint Details</h2>
        <p>Student Name: <span id="studentName"></span></p>
        <p>Class: <span id="studentClass"></span></p>
        <p>Category: <span id="complaintCategory"></span></p>
        <p>Description: <span id="complaintDescription"></span></p>
        <p>Evidence: <a id="complaintEvidence" href="#" target="_blank">Download Evidence</a></p>
        <button id="respondBtn" onclick="openResponseModal()">Respond</button>
    </div>
</div>

<!-- Response Modal -->
<div id="responseModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="CloseResponseModal()"><i class="fas fa-times"></i></span>
        <h2>Respond to Complaint</h2>
        <textarea id="responseMessage" placeholder="Write your response..." required></textarea>
        <div class="status-buttons">
            <button class="resolve-btn" onclick="updateComplaint('Resolved')">Mark as Resolved</button>
            <button class="reject-btn" onclick="updateComplaint('Rejected')">Reject Complaint</button>
        </div>
    </div>
</div>
</section>


<!-- Logout Confirmation Card -->
<div id="logout-container" class="logout-container">
    <div id="logout-card" class="logout-card">
        <div class="logout-content">
            <h3>Are you sure you want to log out?</h3>
            <div class="logout-actions">
                <a href="#"><button id="confirm-logout" class="confirm-btn">Yes, Logout</button></a>
                <button id="cancel-logout" class="cancel-btn">Cancel</button>
            </div>
        </div>
    </div>
</div>

<div id="loading-container">
        <div class="loading-spinner">
            <span class="loading-text">loading</span>
        </div>
    </div>
</body>
    <script>


document.addEventListener("DOMContentLoaded", function () {
    const logoutBtn = document.getElementById("logout-btn");
    const logoutCard = document.getElementById("logout-container");
    const confirmLogout = document.getElementById("confirm-logout");
    const cancelLogout = document.getElementById("cancel-logout");

    // Show the logout confirmation card
    logoutBtn.addEventListener("click", function (event) {
        event.preventDefault(); // Prevent the default link behavior
        logoutCard.style.display = "block";
    });

    // Cancel logout
    cancelLogout.addEventListener("click", function () {
        logoutCard.style.display = "none";
    });

    // Confirm logout and redirect to PHP logout script
    confirmLogout.addEventListener("click", function () {
        window.location.href = "logout.php"; // Redirect to PHP script
    });
});
        
document.addEventListener("DOMContentLoaded", function () {
    const loadingContainer = document.getElementById("loading-container");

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

    document.querySelectorAll("form").forEach(form => {
        form.addEventListener("submit", function () {
            loadingContainer.style.display = "flex";
        });
    });

    window.addEventListener("load", function () {
        loadingContainer.style.display = "none";
    });

    loadComplaints();
});


let complaints = [];
let autoFetch = true; // Controls whether auto-fetching runs

// Function to load complaints
function loadComplaints() {
    if (!autoFetch) return; // Stop fetching if search/filter is active

    fetch("complaints.php") // Fetch data from server
        .then(response => response.json())
        .then(data => {
            complaints = data; // Store fetched complaints
            displayComplaints();
        })
        .catch(error => console.error("Error fetching complaints:", error));
}

// Function to display complaints
function displayComplaints() {
    let table = document.getElementById("complaintTable");
    table.innerHTML = "";

    complaints.forEach(complaint => {
        let row = document.createElement("tr");
        row.innerHTML = `
            <td>${complaint.full_name}</td>
            <td>${complaint.class_name}</td>
            <td>${complaint.category}</td>
            <td>${complaint.created_at}</td>
            <td class="status-${complaint.status.toLowerCase()}">${complaint.status}</td>
            <td>
                ${complaint.status === "Pending" ?
                    `<button class="view-btn" onclick="viewComplaint('${complaint.id}')">View</button>` :
                    `<button class="delete-btn" onclick="deleteComplaint('${complaint.id}')"><i class="fas fa-trash"></i></button>`
                }
            </td>
        `;
        table.appendChild(row);
    });
}

// View complaint modal
function viewComplaint(id) {
    document.getElementById("complaintModal").style.display = "block";
    document.getElementById("respondBtn").setAttribute("data-id", id);
}

// Update complaint status
function updateComplaint(status) {
    let id = document.getElementById("respondBtn").getAttribute("data-id");
    let complaint = complaints.find(c => c.id === id);
    if (complaint) {
        complaint.status = status;
        displayComplaints(); // Update UI without reloading
    }
    closeModal();
    closeResponseModal();
}

// Delete complaint
function deleteComplaint(id) {
    complaints = complaints.filter(c => c.id !== id);
    displayComplaints(); // Update UI without reloading
}

// Close modals
function closeModal() {
    document.getElementById("complaintModal").style.display = "none";
}

function closeResponseModal() {
    document.getElementById("responseModal").style.display = "none";
}
function openResponseModal() {
    document.getElementById("responseModal").style.display = "block";
}

// Search functionality
document.getElementById("search").addEventListener("input", function () {
    let searchValue = this.value.toLowerCase();
    autoFetch = searchValue === ""; // Pause auto-fetching when searching

    let filtered = complaints.filter(c => c.full_name.toLowerCase().includes(searchValue));
    displayFilteredComplaints(filtered);
});

// Filter by status
document.getElementById("filterStatus").addEventListener("change", function () {
    let statusValue = this.value.toLowerCase();
    autoFetch = statusValue === "all"; // Pause auto-fetching when filtering

    let filtered = statusValue === "all" ? complaints : complaints.filter(c => c.status.toLowerCase() === statusValue);
    displayFilteredComplaints(filtered);
});

// Filter by category
document.getElementById("filterCategory").addEventListener("change", function () {
    let categoryValue = this.value.toLowerCase();
    autoFetch = categoryValue === "all"; // Pause auto-fetching when filtering

    let filtered = categoryValue === "all" ? complaints : complaints.filter(c => c.category.toLowerCase() === categoryValue);
    displayFilteredComplaints(filtered);
});

// Function to display filtered complaints
function displayFilteredComplaints(filteredComplaints) {
    let table = document.getElementById("complaintTable");
    table.innerHTML = "";

    filteredComplaints.forEach(complaint => {
        let row = document.createElement("tr");
        row.innerHTML = `
            <td>${complaint.full_name}</td>
            <td>${complaint.class_name}</td>
            <td>${complaint.category}</td>
            <td>${complaint.created_at}</td>
            <td class="status-${complaint.status.toLowerCase()}">${complaint.status}</td>
            <td>
                ${complaint.status === "Pending" ?
                    `<button class="view-btn" onclick="viewComplaint('${complaint.id}')">View</button>` :
                    `<button class="delete-btn" onclick="deleteComplaint('${complaint.id}')"><i class="fas fa-trash"></i></button>`
                }
            </td>
        `;
        table.appendChild(row);
    });
}

// Load complaints initially
loadComplaints();



// Function to view complaint details
function viewComplaint(id) {
    fetch(`complaints.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById("studentName").textContent = data.full_name;
            document.getElementById("studentClass").textContent = data.class_name;
            document.getElementById("complaintCategory").textContent = data.category;
            document.getElementById("complaintDescription").textContent = data.details;
            
            
            // Set evidence file link
            let evidenceLink = document.getElementById("complaintEvidence");
            evidenceLink.href = `uploads/${data.evidence}`;
            evidenceLink.download = data.evidence; // Ensure file is downloaded
            
            // Store complaint ID for response
            document.getElementById("respondBtn").setAttribute("data-id", data.id);

            // Open modal
            document.getElementById("complaintModal").style.display = "block";
        })
        .catch(error => console.error("Error fetching complaint details:", error));
}

// Function to update complaint status and response
function updateComplaint(status) {
    let id = document.getElementById("respondBtn").getAttribute("data-id");
    let responseText = document.getElementById("responseMessage").value;

    if (responseText.trim() === "") {
        alert("Please enter a response.");
        return;
    }

    fetch("complaints.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: id, status: status, response: responseText })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadComplaints();
            alert("Complaint status updated successfully.");
        } else {
            alert("Failed to update complaint status.");
        }
    })
    .catch(error => console.error("Error updating complaint:", error));

    closeModal();
    CloseResponseModal();
}



// Function to delete complaint
function deleteComplaint(id) {
    if (confirm("Are you sure you want to delete this complaint?")) {
        fetch("complaints.php", {
            method: "DELETE",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadComplaints();
                alert("Complaints Detleted successfully.");
            } else {
                alert("Failed to delete complaint.");
            }
        })
        .catch(error => console.error("Error deleting complaint:", error));
    }
}


// Function to close modals
function closeModal() {
    document.getElementById("complaintModal").style.display = "none";
}
function CloseResponseModal() {
    document.getElementById("responseModal").style.display = "none";
}

// Automatically reload complaints every 5 seconds
setInterval(loadComplaints, 5000);

// Initial load
window.onload = loadComplaints;


</script>
 
</html>