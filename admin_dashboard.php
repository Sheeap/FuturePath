<?php
session_start();

// Temporary Admin Data
$adminName = "Admin";

if (!isset($_SESSION['admin'])) {
    $_SESSION['admin'] = $adminName;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | AI College Planner</title>

    <link rel="stylesheet" href="assets/css/admin_dashboard.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body>

<!-- =========================
     ADMIN SIDEBAR
========================= -->

<div class="sidebar">
    <div class="logo-area">
        <img src="assets/images/bpclogo.png">

        <h2>
            AI College<br>
            Planner Admin
        </h2>
    </div>

    <ul class="menu">
        <li class="active">
            <a href="admin_dashboard.php">
                <i class="fa-solid fa-chart-line"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="admin_students.php">
                <i class="fa-solid fa-users"></i>
                Students
            </a>
        </li>

        <li>
            <a href="admin_assessments.php">
                <i class="fa-solid fa-file-circle-check"></i>
                Assessment Results
            </a>
        </li>

        <li>
            <a href="admin_recommendation.php">
                <i class="fa-solid fa-graduation-cap"></i>
                Degree Recommendations
            </a>
        </li>

        <li>
            <a href="ai_logs.php">
                <i class="fa-solid fa-robot"></i>
                AI Assistant Logs
            </a>
        </li>

        <li>
            <a href="admin_reports.php">
                <i class="fa-solid fa-chart-column"></i>
                Reports
            </a>
        </li>

        <li>
            <a href="admin_settings.php">
                <i class="fa-solid fa-gear"></i>
                System Settings
            </a>
        </li>
    </ul>

    <div class="logout">
        <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>
    </div>
</div>

<!-- =========================
     MAIN CONTENT
========================= -->

<div class="main-content">

    <!-- HEADER -->
    <div class="top-header">
        <div>
            <h1>Admin Dashboard</h1>
            <p>Monitor AI College Planner activities and student progress</p>
        </div>

        <div class="admin-profile">
            <img src="assets/images/adminprofile/admin.png">

            <div>
                <h4><?php echo $_SESSION['admin']; ?></h4>
                <span>System Administrator</span>
            </div>
        </div>
    </div>

    <!-- DASHBOARD CONTENT START -->
    <div class="dashboard-container">

        <div class="dashboard-title">
            <h2>System Overview</h2>
            <p>Real-time summary of students and AI services</p>
        </div>

        <!-- STATISTICS CARDS -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div>
                    <h3>0</h3>
                    <p>Total Students</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>

                <div>
                    <h3>0</h3>
                    <p>Completed Assessments</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <div>
                    <h3>0</h3>
                    <p>Degree Recommendations</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-robot"></i>
                </div>

                <div>
                    <h3>0</h3>
                    <p>AI Assistant Usage</p>
                </div>
            </div>

        </div>

        <!-- =========================
             ANALYTICS SECTION
        ========================= -->

        <div class="analytics-grid">

            <!-- ASSESSMENT PROGRESS -->
            <div class="dashboard-card">

                <div class="card-header">
                    <h3>Student Assessment Progress</h3>
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <div class="progress-item">
                    <span>Completed</span>

                    <div class="progress-bar">
                        <div class="progress completed"></div>
                    </div>

                    <b>0%</b>
                </div>

                <div class="progress-item">
                    <span>Pending</span>

                    <div class="progress-bar">
                        <div class="progress pending"></div>
                    </div>

                    <b>0%</b>
                </div>

            </div>

            <!-- COURSE RECOMMENDATION -->
            <div class="dashboard-card">

                <div class="card-header">
                    <h3>Most Recommended Courses</h3>
                    <i class="fa-solid fa-star"></i>
                </div>

                <ul class="course-list">
                    <li>
                        <span>BSIS</span>
                        <strong>0%</strong>
                    </li>

                    <li>
                        <span>BSOM</span>
                        <strong>0%</strong>
                    </li>

                    <li>
                        <span>BSAIS</span>
                        <strong>0%</strong>
                    </li>

                    <li>
                        <span>BSCA</span>
                        <strong>0%</strong>
                    </li>
                </ul>

            </div>

        </div>

        <!-- =========================
             RECENT ACTIVITY
        ========================= -->

        <div class="dashboard-card activity-card">

            <div class="card-header">
                <h3>Recent System Activity</h3>
                <i class="fa-solid fa-clock"></i>
            </div>

            <div class="activity-list">

                <div class="activity-item">
                    <i class="fa-solid fa-user-plus"></i>

                    <div>
                        <h4>New student registered</h4>
                        <p>Maria Santos created an account</p>
                    </div>

                    <span>Today</span>
                </div>

                <div class="activity-item">
                    <i class="fa-solid fa-check"></i>

                    <div>
                        <h4>Assessment completed</h4>
                        <p>Juan Dela Cruz finished career assessment</p>
                    </div>

                    <span>Today</span>
                </div>

                <div class="activity-item">
                    <i class="fa-solid fa-robot"></i>

                    <div>
                        <h4>AI recommendation generated</h4>
                        <p>BSIS recommended based on student profile</p>
                    </div>

                    <span>Yesterday</span>
                </div>

            </div>
        </div>

        <!-- =========================
             COURSE MONITORING TABLE
        ========================= -->

        <div class="dashboard-card table-card">

            <div class="card-header">
                <h3>Course Recommendation Monitoring</h3>
                <i class="fa-solid fa-table"></i>
            </div>

            <div class="table-container">
                <table>

                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Students</th>
                            <th>Percentage</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>BSIS</td>
                            <td>90</td>
                            <td>45%</td>
                            <td>
                                <span class="status active">High Demand</span>
                            </td>
                        </tr>

                        <tr>
                            <td>BSOM</td>
                            <td>50</td>
                            <td>25%</td>
                            <td>
                                <span class="status">Stable</span>
                            </td>
                        </tr>

                        <tr>
                            <td>BSAIS</td>
                            <td>35</td>
                            <td>18%</td>
                            <td>
                                <span class="status">Stable</span>
                            </td>
                        </tr>

                        <tr>
                            <td>BSCA</td>
                            <td>25</td>
                            <td>12%</td>
                            <td>
                                <span class="status">Low</span>
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>
        </div>

    </div>
    <!-- END DASHBOARD CONTAINER -->

    <!-- =========================
         FOOTER
    ========================= -->

    <footer class="footer">
        <p>© 2026 AI College Planner | Admin Panel</p>
    </footer>

</div>

<script>
// Mobile Sidebar Toggle
function toggleSidebar() {
    document.querySelector(".sidebar").classList.toggle("active");
}
</script>

</body>
</html>