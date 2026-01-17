
document.addEventListener("DOMContentLoaded", function () {
    function fetchDailyStatistics() {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "./fetch_attendance_table.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function () {
            if (xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);

                    if (data.error) {
                        console.error(data.error);
                        return;
                    }

                    // Clear existing table rows
                    const tbody = document.querySelector(".attendance-table tbody");
                    tbody.innerHTML = "";

                    // Populate table with fetched data
                    data.forEach((row, index) => {
                        const tr = document.createElement("tr");
                        tr.innerHTML = `
                            <td>${row.time}</td>
                            <td>${row.subject_name}</td>
                            <td>${row.attended} out of ${row.total}</td>
                            <td>
                            <label style="display: inline-block; width: 20px; height: 20px; border-radius: 50%; background-color: ${row.status_color};">
                                <input class="status_btn" type="radio" name="status${index + 1}" value="status" disabled style="opacity: 0; width: 0; height: 0;" ${row.percentage > 0 ? 'checked' : ''}>
                            </label>
                            </td>
                            <td>${row.percentage}%</td>
                        `;
                        tbody.appendChild(tr);
                    });
                } catch (e) {
                    console.error("Error parsing JSON:", e);
                }
            } else {
                console.error("Request failed with status:", xhr.status);
            }
        };
        xhr.send();
    }

    // Fetch data initially
    fetchDailyStatistics();

    // Fetch data every 10 seconds
    setInterval(fetchDailyStatistics, 10000); // 10,000 milliseconds = 10 seconds
});
