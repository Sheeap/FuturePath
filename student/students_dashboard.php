<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | FuturePath</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="students_dashboard.css">
</head>

<body>

<div class="container">

    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div class="logo-text">
                <h2>FuturePath</h2>
                <p>Plan Today. Succeed Tomorrow.</p>
            </div>

        </div>

        <ul class="menu">

            <li class="active">
                <a href="student_dashboard.php">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="profile.php">
                    <i class="fa-regular fa-user"></i>
                    Profile
                </a>
            </li>

            <li>
                <a href="ai_assessment.php">
                    <i class="fa-solid fa-brain"></i>
                    AI Assessment
                </a>
            </li>

            <li>
                <a href="recommendation_results.php">
                    <i class="fa-solid fa-chart-column"></i>
                    Recommendation Results
                </a>
            </li>

            <li>
                <a href="degree_information.php">
                    <i class="fa-solid fa-book-open"></i>
                    Degree Information
                </a>
            </li>

            <li>
                <a href="degree_selection.php">
                    <i class="fa-solid fa-list-check"></i>
                    Degree Selection
                </a>
            </li>

            <li>
                <a href="ai_academic_companion.php">
                    <i class="fa-solid fa-robot"></i>
                    Curriculum-Aware AI Academic Companion
                </a>
            </li>

            <li>
                <a href="settings.php">
                    <i class="fa-solid fa-gear"></i>
                    Settings
                </a>
            </li>

        </ul>

        <div class="logout">

            <a href="logout.php"> 

                <i class="fa-solid fa-right-from-bracket"></i>

                Logout

            </a>

        </div>

    </aside>

    <!-- ================= MAIN ================= -->

    <main class="main-content">

        <!-- HEADER -->

        <header class="topbar">

            <div class="search-box">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input type="text" placeholder="Search anything...">

            </div>

            <div class="top-right">

                <i class="fa-regular fa-bell notification"></i>

                <div class="user-profile">

                    <img src="images/profile.png" alt="Profile">

                    <div>

                        <h4>RAIZA!</h4>

                        <span>RAIZA!</span>

                    </div>

                </div>

            </div>

        </header>

        <!-- WELCOME -->

        <section class="welcome">

            <h1>
                Good Morning,
                <h2>Welcome, RAIZA</h2>
            </h1>

            <p>
                Welcome to FuturePath.
                Let's continue your journey toward finding the
                bachelor's degree that best fits your interests,
                skills, and career aspirations.
            </p>

        </section>

        <!-- DASHBOARD CARDS -->

        <section class="dashboard-cards">

            <div class="card">

                <div class="icon green">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>

                <div>

                    <h5>Assessment Status</h5>

                    <h2>Completed</h2>

                    <span>May 26, 2026</span>

                </div>

            </div>

            <div class="card">

                <div class="icon blue">
                    <i class="fa-solid fa-bullseye"></i>
                </div>

                <div>

                    <h5>Top Match</h5>

                    <h2>BS Information Systems</h2>

                    <span>92% Compatibility</span>

                </div>

            </div>

            <div class="card">

                <div class="icon orange">
                    <i class="fa-solid fa-book"></i>
                </div>

                <div>

                    <h5>Recommended Programs</h5>

                    <h2>3 Programs</h2>

                    <span>View Results</span>

                </div>

            </div>

            <div class="card">

                <div class="icon purple">
                    <i class="fa-solid fa-folder-open"></i>
                </div>

                <div>

                    <h5>Learning Materials</h5>

                    <h2>6 Uploaded</h2>

                    <span>Curriculum Resources</span>

                </div>

            </div>

        </section>

                <!-- ================= MAIN CONTENT GRID ================= -->

        <div class="content-grid">

            <!-- LEFT COLUMN -->

            <div class="left-column">

                <!-- Top Recommended Programs -->

                <section class="recommendation-card">

                    <div class="section-title">
                        <h2>Top Recommended Degree Programs</h2>
                        <a href="recommendation_results.php">View All</a>
                    </div>

                    <div class="program">

                        <div class="program-info">

                            <h3>🥇 BS Information Systems</h3>
                            <p>Compatibility Score: <strong>92%</strong></p>

                            <div class="progress-bar">
                                <div class="progress" style="width:92%;"></div>
                            </div>

                        </div>

                    </div>

                    <div class="program">

                        <div class="program-info">

                            <h3>🥈 BS Business Administration</h3>
                            <p>Compatibility Score: <strong>88%</strong></p>

                            <div class="progress-bar">
                                <div class="progress blue" style="width:88%;"></div>
                            </div>

                        </div>

                    </div>

                    <div class="program">

                        <div class="program-info">

                            <h3>🥉 Bachelor of Secondary Education</h3>
                            <p>Compatibility Score: <strong>82%</strong></p>

                            <div class="progress-bar">
                                <div class="progress orange" style="width:82%;"></div>
                            </div>

                        </div>

                    </div>

                </section>

                <!-- Journey Progress -->

                <section class="journey-card">

                    <div class="section-title">
                        <h2>College Planning Journey</h2>
                    </div>

                    <div class="timeline">

                        <div class="step completed">
                            <i class="fa-solid fa-check"></i>
                            <span>Assessment</span>
                        </div>

                        <div class="step completed">
                            <i class="fa-solid fa-check"></i>
                            <span>Recommendation</span>
                        </div>

                        <div class="step active">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>Degree Selection</span>
                        </div>

                        <div class="step">
                            <i class="fa-regular fa-circle"></i>
                            <span>AI Companion</span>
                        </div>

                    </div>

                </section>

                <!-- Degree Explorer -->

                <section class="degree-card">

                    <div class="section-title">
                        <h2>Explore Degree Programs</h2>
                    </div>

                    <div class="degree-grid">

                        <div class="degree-item">
                            <i class="fa-solid fa-laptop-code"></i>
                            <h4>BS Information Systems</h4>
                            <a href="degree_information.php">View Details</a>
                        </div>

                        <div class="degree-item">
                            <i class="fa-solid fa-chart-line"></i>
                            <h4>BS Business Administration</h4>
                            <a href="degree_information.php">View Details</a>
                        </div>

                        <div class="degree-item">
                            <i class="fa-solid fa-chalkboard-user"></i>
                            <h4>Bachelor of Secondary Education</h4>
                            <a href="degree_information.php">View Details</a>
                        </div>

                    </div>

                </section>

            </div>

            <!-- RIGHT COLUMN -->

            <div class="right-column">

                <!-- AI Companion -->

                <section class="ai-card">

                    <div class="section-title">
                        <h2>Curriculum-Aware AI Academic Companion</h2>
                    </div>

                    <p>
                        Upload your learning materials and let AI
                        help you understand difficult concepts,
                        summarize lessons, and generate practice questions.
                    </p>

                    <div class="ai-buttons">

                        <a href="ai_academic_companion.php" class="btn green">
                            Open AI Companion
                        </a>

                        <a href="upload_material.php" class="btn outline">
                            Upload Material
                        </a>

                    </div>

                </section>

                <!-- Quick Access -->

                <section class="quick-card">

                    <div class="section-title">
                        <h2>Quick Access</h2>
                    </div>

                    <ul>

                        <li>
                            <a href="profile.php">
                                <i class="fa-regular fa-user"></i>
                                My Profile
                            </a>
                        </li>

                        <li>
                            <a href="ai_assessment.php">
                                <i class="fa-solid fa-brain"></i>
                                Take Assessment
                            </a>
                        </li>

                        <li>
                            <a href="recommendation_results.php">
                                <i class="fa-solid fa-chart-column"></i>
                                View Recommendations
                            </a>
                        </li>

                        <li>
                            <a href="degree_selection.php">
                                <i class="fa-solid fa-list-check"></i>
                                Degree Selection
                            </a>
                        </li>

                    </ul>

                </section>

                <!-- Recent Activity -->

                <section class="activity-card">

                    <div class="section-title">
                        <h2>Recent Activity</h2>
                    </div>

                    <div class="activity">

                        <p>
                            ✅ AI Assessment completed.
                        </p>

                        <span>August 5, 2026</span>

                    </div>

                    <div class="activity">

                        <p>
                            📊 Recommendation Results generated.
                        </p>

                        <span>August 5, 2026</span>

                    </div>

                    <div class="activity">

                        <p>
                            📚 Learning material uploaded.
                        </p>

                        <span>August 5, 2026</span>

                    </div>

                </section>

            </div>

        </div>

    </main>

</div>

</body>
</html>