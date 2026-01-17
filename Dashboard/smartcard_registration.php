<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Student Card</title>
    <link rel="stylesheet" href="./css/smartcard_registration.css?v=1.1">
    <link rel="icon" href="../Images/green logo.png" type="image/png" >
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/all.min.css">
    <link rel="stylesheet" href="../fontawesome-free-6.5.2-web/css/fontawesome.min.css">
</head>
<body>
    <nav>
        <button onclick="goBack()" class="back-btn"><i class="fas fa-arrow-left"></i></button>
    </nav>
    <div class="container" id="dwarf-search">
        <header>
            <img id="logo" class="logo" src="../Images/green logo.png" alt="logo">
            <h1 id="register-student">Register student Card</h1>
        </header>

        
        <div class="footer">
            <div class="search-container">
                <input type="text" id="search" placeholder="Search student by email..." oninput="showResults()" autofocus>
                <i class="fas fa-search"></i>
                <div class="search-results" id="results"></div>
            </div>
            <p>&copy; 2025 Attendance Tracker</p>
        </div>
    </div>
    <div class="student-info hidden" id="student-info">
        <p class="scan">scan student card</p>
            <div class="bg-image" ></div>
            <div class="infos">
                <p><strong><span id="student-name"></span></strong></p>
                <p><strong><span id="student-email"></span></strong></p>
            </div>
        <div class="card-input hidden" id="card-input">
            <label for="card-id">Card ID:</label>
            <input type="text" id="card-id" placeholder="Scan or enter card ID" autofocus>
            <button class="save-btn">Save</button>
        </div>
    </div>

    <script>
        function goBack() {
    window.history.back();
}

function showResults() {
    let query = document.getElementById("search").value.trim();
    let results = document.getElementById("results");

    results.innerHTML = ""; // Clear previous results

    if (query.length > 0) {
        let xhr = new XMLHttpRequest();
        xhr.open("GET", "./searchEmail.php?q=" + encodeURIComponent(query), true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                let response = JSON.parse(xhr.responseText);

                results.classList.add("show");

                if (response.error) {
                    results.innerHTML = "<div class='no-results' style='color: red;'>Error: " + response.error + "</div>";
                } else if (response.message) {
                    results.innerHTML = "<div class='no-results' style='color: red;'>" + response.message + "</div>";
                } else {
                    response.forEach(student => {
                        let email = student.email;
                        let highlightedEmail = email.replace(new RegExp(query, 'gi'), match => `<span style="color: blue;font-weight:bold;">${match}</span>`);
                        results.innerHTML += `
                            <div class="result-item" onclick="selectStudent('${student.full_name}', '${student.email}', '${student.profile_picture}')">
                                ${student.full_name} - ${highlightedEmail}
                            </div>
                        `;
                    });
                }
            }
        };
        xhr.send();
    } else {
        results.classList.remove("show"); // Hide results when input is empty
    }
}

    function selectStudent(name, email, profilePicture) {
        document.getElementById("student-name").textContent = name;
        document.querySelector(".bg-image").style.backgroundImage = `url('${profilePicture}')`;
        document.getElementById("student-email").textContent = email;
        document.getElementById("student-info").classList.remove("hidden");
        document.getElementById("card-input").classList.remove("hidden");
        document.getElementById("results").classList.remove("show");
        document.getElementById("search").value = "";
        
        document.getElementById("register-student").style.position = "fixed";
        document.getElementById("register-student").style.top = "2.5%";
        document.getElementById("register-student").style.left = "10%";
        document.getElementById("register-student").style.color = "#fff";
        //div
        document.getElementById("dwarf-search").style.position = "fixed";
        document.getElementById("dwarf-search").style.right = "0%";
        document.getElementById("dwarf-search").style.top = "4%";
        document.getElementById("dwarf-search").style.height = "10vh";
        document.getElementById("dwarf-search").style.width = "33%";
        //
        document.getElementById("logo").style.position = "fixed";
        document.getElementById("logo").style.right = "2%";
        document.getElementById("logo").style.top = "1%";
        document.getElementById("logo").style.width = "4%";
        
        document.getElementById("card-id").focus();

    }


// When Save button is clicked
let inputTimeout; // Variable to store timeout

document.getElementById("card-id").addEventListener("input", function () {
    clearTimeout(inputTimeout); // Clear previous timeout

    inputTimeout = setTimeout(function () { // Wait for 1000ms (1s) after last input
        let cardId = document.getElementById("card-id").value.trim();
        let studentEmail = document.getElementById("student-email").textContent;

        // Validation: Ensure exactly 10 digits and only numbers
        if (!/^\d{10}$/.test(cardId)) {
            showMessage("Card ID must be exactly 10 digits.", "error");
            setTimeout(() => {
                document.getElementById("card-id").value = ""; // Clear input field after error
            }, 3000); // Clears after 2 seconds
            return; // Stop execution if invalid
        }

        if (cardId && studentEmail) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "./saveCard_Id.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    let response = JSON.parse(xhr.responseText);

                    if (response.status === 'success') {
                        showMessage(response.message, "success");
                        document.getElementById("card-id").value = ""; // Clear input field after success
                    } else {
                        showMessage(response.message, "error");
                        setTimeout(() => {
                            document.getElementById("card-id").value = ""; // Clear input field after error
                        }, 3000); // Clears after 2 seconds
                    }
                }
            };

            xhr.send("student_email=" + encodeURIComponent(studentEmail) + "&card_id=" + encodeURIComponent(cardId));
        }
    }, 100); // Wait 1 second before sending data
});

// Function to display messages properly
function showMessage(message, type) {
    let messageBox = document.createElement('div');
    messageBox.textContent = message;
    messageBox.classList.add(type === "success" ? 'success-message' : 'error-message');

    let existingMessage = document.querySelector('.error-message, .success-message');
    if (existingMessage) {
        existingMessage.remove();
    }

    document.body.appendChild(messageBox);

    setTimeout(() => {
        messageBox.style.opacity = '0';
        setTimeout(() => {
            messageBox.remove();
        }, 500);
    }, 8000);
}



</script>
</body>
</html>