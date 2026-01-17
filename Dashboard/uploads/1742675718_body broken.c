function generateReport() {
    const selectedClass = document.getElementById('class-selection').value;
    const selectedClassName = document.getElementById('class-selection')
                                        .options[document.getElementById('class-selection').selectedIndex].text;
    const selectedMonth = document.getElementById('month-selection').value;
    const selectedWeek = document.getElementById('week-selection').value;

    if (!selectedClass || !selectedMonth || !selectedWeek) {
        alert('Please select all options.');
        return;
    }

    const [weekStart, weekEnd] = selectedWeek.split('|');

    // Convert week dates into "Mon 24th Feb 2025 to Sun 30th Feb 2025"
    function formatDate(dateStr) {
        const date = new Date(dateStr);
        const options = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' };
        let formattedDate = date.toLocaleDateString('en-GB', options); // e.g., "Mon 24 Feb 2025"

        // Add suffix to day (st, nd, rd, th)
        const day = date.getDate();
        let suffix = "th";
        if (day % 10 === 1 && day !== 11) suffix = "st";
        else if (day % 10 === 2 && day !== 12) suffix = "nd";
        else if (day % 10 === 3 && day !== 13) suffix = "rd";

        return formattedDate.replace(/\d+/, day + suffix);
    }

    const formattedWeek = `${formatDate(weekStart)} to ${formatDate(weekEnd)}`;

    // Update class name and week display
    document.getElementById('selected-class-display').innerText = `Class: ${selectedClassName}`;
    document.getElementById('selected-week-display').innerText = `Week: ${formattedWeek}`;

    fetch(`weeklyexport.php?action=fetch_report&class_id=${selectedClass}&week_start=${weekStart}&week_end=${weekEnd}`)
        .then(response => response.json())
        .then(data => {
            if (!data.students || !data.subjects) {
                alert("No data found.");
                return;
            }

            const attendanceBody = document.getElementById("attendance-body");
            attendanceBody.innerHTML = "";

            let rowNumber = 1;

            Object.values(data.students).forEach(student => {
                const row = document.createElement("tr");

                row.innerHTML = `<td>${rowNumber++}</td><td>${student.full_name}</td>`;

                ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'].forEach(day => {
                    const subjects = data.subjects[day] || [];
                    let attendanceHTML = "<ul>";

                    subjects.forEach(subject => {
                        const subjectName = subject.subject_name;
                        const subjectId = subject.subject_id;
                        let status = student.attendance[day]?.[subjectId] || "No record";

                        let statusColor;
                        switch (status.toLowerCase()) {
                            case "present":
                                statusColor = "green";
                                break;
                            case "late":
                                statusColor = "orange";
                                break;
                            case "absent":
                                statusColor = "red";
                                break;
                            default:
                                statusColor = "gray"; // For "No record"
                        }

                        attendanceHTML += `<li><span class="subject">${subjectName}</span> 
                                           <span class="status" style="color:${statusColor};">${status}</span></li>`;
                    });

                    attendanceHTML += "</ul>";
                    row.innerHTML += `<td>${attendanceHTML}</td>`;
                });

                attendanceBody.appendChild(row);
            });

            document.getElementById('attendance-report-container').style.display = 'block';
        })
        .catch(error => console.error("Error fetching report:", error));
}
