// Function to fetch and display the report based on selected filters
function fetchReport() {
    autoRefreshedEnabled = false;
    // Get selected class, subject, and date
    const classId = document.getElementById('class').value;
    const subjectId = document.getElementById('subject').value;
    const selectedDate = document.getElementById('date').value;

    // Validate inputs
    if (!classId || !subjectId || !selectedDate) {
        alert('Please select a class, subject, and date.');
        return;
    }

    // Send AJAX request to fetch the report
    fetch('fetch_report_onclick.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            class_id: classId,
            subject_id: subjectId,
            attendance_date: selectedDate,
        }),
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then((data) => {
            if (data.error) {
                console.error('Server error:', data.error);
                alert('Failed to fetch data.');
                return;
            }

            // Update the dashboard and table with fetched data
            const { total_students, present_count, late_count, absent_count, overoll_students, table_data } = data;

            const presentPercentage = total_students ? (present_count / overoll_students) * 100 : 0;
            const latePercentage = total_students ? (late_count / overoll_students) * 100 : 0;
            const absentPercentage = total_students ? (absent_count / overoll_students) * 100 : 0;

            updateDashboard(total_students, present_count, late_count, absent_count, presentPercentage, latePercentage, absentPercentage);
            updateTable(table_data);
        })
        .catch((error) => {
            console.error('Error fetching report:', error);
            alert('An error occurred while fetching the report.');
        });
}

// Attach the fetchReport function to the View Report button
document.getElementById('view-report-btn').addEventListener('click', fetchReport);

// Function to update the attendance table
function updateTable(tableData) {
    const tbody = document.querySelector('.table-section tbody');
    tbody.innerHTML = ''; // Clear existing rows

    if (tableData.length === 0){
        alert('No attendance records found');
        return;
    }

    tableData.forEach((row, index) => {
        const htmlRow = `
            <tr>
                <td>${index + 1}</td>
                <td>
                    <div class="profile-name">
                        <div class="picture" style="background-image: url('${row.profile_picture || '../Images/male-student-icon-png_251938 1.png'}');"></div>
                        <span>${row.name}</span>
                    </div>
                </td>
                <td>${row.attendance_time}</td>
                <td>${row.course_name}</td>
                <td>${row.class_name}</td>
                <td>
                    <div class="status">
                        <label class="present">
                            <input type="radio" name="status${index + 1}" value="Present" disabled ${row.status === 'present' ? 'checked' : ''}>
                            <span>P</span>
                        </label>
                        <label class="late">
                            <input type="radio" name="status${index + 1}" value="Late" disabled ${row.status === 'late' ? 'checked' : ''}>
                            <span>L</span>
                        </label>
                        <label class="absent">
                            <input type="radio" name="status${index + 1}" value="Absent" disabled ${row.status === 'absent' ? 'checked' : ''}>
                            <span>A</span>
                        </label>
                    </div>
                </td>
            </tr>
        `;
        tbody.innerHTML += htmlRow;
    });
}
