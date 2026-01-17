let autoRefreshedEnabled = true;

// Function to fetch attendance data and update the dashboard
function fetchAttendanceData() {
    if (!autoRefreshedEnabled) return;
    fetch('fetch_attendance_report.php')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                console.error('Server error:', data.error);
                return;
            }

            // Total students, present, late, absent
            const totalStudents = data.total_students;
            const present = data.present_count;
            const late = data.late_count;
            const absent = data.absent_count;
            const total = data.overoll_students;

            // Calculating percentages
            const presentPercentage = totalStudents ? (present / total) * 100 : 0;
            const latePercentage = totalStudents ? (late / total) * 100 : 0;
            const absentPercentage = totalStudents ? (absent / total) * 100 : 0;

            // Update the dashboard with fetched data
            updateDashboard(totalStudents, present, late, absent, presentPercentage, latePercentage, absentPercentage);
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });
}

// Function to update the dashboard
function updateDashboard(totalStudents, present, late, absent, presentPercentage, latePercentage, absentPercentage) {
    document.getElementById('total-students').textContent = totalStudents;
    document.getElementById('total-students-text').textContent = `Total Attendance (${(presentPercentage + latePercentage).toFixed(2)}%)`;
    const totalStudentsProgress = document.querySelector('#total-students-progress');
    totalStudentsProgress.style.width = `${(presentPercentage + latePercentage)}%`;
    totalStudentsProgress.className = 'progress-bar ' + getProgressColor(presentPercentage + latePercentage);

    document.getElementById('present-count').textContent = present;
    document.getElementById('present-text').textContent = `On Time for this period (${presentPercentage.toFixed(2)}%)`;
    const presentProgress = document.querySelector('#present-progress');
    presentProgress.style.width = `${presentPercentage}%`;
    presentProgress.className = 'progress-bar ' + getProgressColor(presentPercentage);

    document.getElementById('late-count').textContent = late;
    document.getElementById('late-text').textContent = `Late for this period (${latePercentage.toFixed(2)}%)`;
    const lateProgress = document.querySelector('#late-progress');
    lateProgress.style.width = `${latePercentage}%`;
    lateProgress.className = 'progress-bar ' + getProgressColor(latePercentage);

    document.getElementById('absent-count').textContent = absent;
    document.getElementById('absent-text').textContent = `Absent for this period (${absentPercentage.toFixed(2)}%)`;
    const absentProgress = document.querySelector('#absent-progress');
    absentProgress.style.width = `${absentPercentage}%`;
    absentProgress.className = 'progress-bar ' + getProgressColor(absentPercentage);
}

// Function to determine the progress bar color
function getProgressColor(percentage) {
    if (percentage <= 20) return 'progress-red';
    if (percentage <= 50) return 'progress-yellow';
    if (percentage <= 80) return 'progress-blue';
    return 'progress-green';
}

// Function to fetch and update the table dynamically
function fetchTableData() {
    if (!autoRefreshedEnabled) return;
    fetch('fetch_attendance_report.php')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                console.error('Server error:', data.error);
                return;
            }

            // Update the table
            const tableData = data.table_data;
            updateTable(tableData);

            // Set up search and sort functionalities
            setupSearchAndSort(tableData);
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });
}

// Function to update the table
function updateTable(tableData) {
    const tbody = document.querySelector('.table-section tbody');
    tbody.innerHTML = ''; // Clear existing rows

    tableData.forEach((row, index) => {
        const htmlRow = `
            <tr>
                <td>${index + 1}</td>
                <td>
                    <div class="profile-name">
                        <div class="picture" style="background-image: url('${row.profile_picture ? row.profile_picture : '../Images/male-student-icon-png_251938 1.png'}');"></div>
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

// Function to set up search and sort functionalities
function setupSearchAndSort(tableData) {
    autoRefreshedEnabled = false;
    const searchBar = document.getElementById('search-bar');
    const sortDropdown = document.getElementById('sort-dropdown');

    // Search functionality
    searchBar.addEventListener('input', () => {
        const query = searchBar.value.toLowerCase();
        const filteredData = tableData.filter(row => row.name.toLowerCase().startsWith(query));
        updateTable(filteredData);
    });

    // Sort functionality
    sortDropdown.addEventListener('change', () => {
        const sortBy = sortDropdown.value;
        let sortedData = [...tableData];

        if (sortBy === 'time') {
            sortedData.sort((a, b) => new Date(a.attendance_time) - new Date(b.attendance_time));
        } else if (sortBy === 'name') {
            sortedData.sort((a, b) => a.name.localeCompare(b.name));
        }

        updateTable(sortedData);
    });
}

// Initialize functions on page load
document.addEventListener('DOMContentLoaded', function() {
    fetchAttendanceData();
    fetchTableData();
});

// Call fetch functions periodically
setInterval(fetchAttendanceData, 5000);
setInterval(fetchTableData, 5000);
