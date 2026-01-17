
document.addEventListener("DOMContentLoaded", function () {
    fetchCardDetails(); // Load data when the page loads

    function fetchCardDetails() {
        const cardID = document.getElementById("cardID");
        const RegDate = document.getElementById("regDate");
        let xhr = new XMLHttpRequest();
        xhr.open("GET", "./fetch_card_details.php", true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                let response = JSON.parse(xhr.responseText);

                if (response.error) {
                   document.getElementById("cardID").textContent = "Not Assigned";
                    document.getElementById("regDate").textContent = "Not Registered";
                    cardID.style.color = "red";
                    RegDate.style.color = "red";
                } else {
                    document.getElementById("cardID").textContent = response.student_card_id;
                    document.getElementById("regDate").textContent = response.student_card_assigned_at;
                }
            }
        };
        xhr.send();
    }
});





document.addEventListener("DOMContentLoaded", function () {
    const usageTable = document.getElementById("usageData");

    // Fetch the data from the PHP script
    fetch('fetch_card_usage.php')
        .then(response => response.json())
        .then(data => {
            // Clear any existing rows
            usageTable.innerHTML = '';

            // Populate table with fetched data
            data.forEach(item => {
                const row = document.createElement("tr");
                row.innerHTML = `
                    <td class="first-column">${item.subject_name}</td>
                    <td style="color: ${item.color}">${item.total_scans}</td>
                    <td>${item.present}</td>
                    <td>${item.late}</td>
                    <td>${item.absent}</td>
                `;
                usageTable.appendChild(row);
            });
        })
        .catch(error => {
            console.error("Error fetching card usage data:", error);
        });
});



document.addEventListener("DOMContentLoaded", function () {
    function fetchCardActivity() {
        fetch('fetch_card_activity.php')
            .then(response => response.json())
            .then(data => {
                const logContainer = document.getElementById("activityData");

                // Clear existing logs
                logContainer.innerHTML = '';

                if (data.length > 0) {
                    data.forEach(entry => {
                        const logMessage = document.createElement("div");
                        logMessage.classList.add("activity-item");

                        logMessage.innerHTML = `
                            <span>😎 Great Job! You scanned your card Today.</span>
                            <span class="activity-time">At ${entry.attendance_time}</span>
                        `;

                        logContainer.appendChild(logMessage);
                    });
                } else {
                    logContainer.innerHTML = `<p class="log-message">No scans recorded today.</p>`;
                }
            })
            .catch(error => {
                console.error("Error fetching card activity:", error);
            });
    }

    // Fetch data immediately and then every 3 seconds
    fetchCardActivity();
    setInterval(fetchCardActivity, 3000);
});

