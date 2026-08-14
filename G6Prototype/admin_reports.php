<?php
session_start();

/* TEMPORARY DATA
   Papalitan natin ito ng database data later */

$reports = [
    [
        "title" => "Student Assessment Report",
        "description" => "Summary of completed and pending student assessments.",
        "icon" => "fa-file-circle-check",
        "type" => "Assessment",
        "date" => "August 10, 2026"
    ],
    [
        "title" => "Degree Recommendation Report",
        "description" => "Summary of AI-generated degree recommendations.",
        "icon" => "fa-graduation-cap",
        "type" => "Recommendation",
        "date" => "August 10, 2026"
    ],
    [
        "title" => "Student Registration Report",
        "description" => "Overview of registered student accounts in the system.",
        "icon" => "fa-users",
        "type" => "Students",
        "date" => "August 10, 2026"
    ]
];
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reports | AI College Planner</title>

<link rel="stylesheet" href="assets/css/admin_reports.css">

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
rel="stylesheet">

</head>


<body>


<!-- =========================
     SIDEBAR
========================= -->

<aside class="sidebar">


    <div class="sidebar-top">


        <div class="logo-area">

            <img src="assets/images/bpclogo.png">

            <h2>
                AI College<br>
                Planner Admin
            </h2>

        </div>


        <ul class="menu">


            <li>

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


            <li class="active">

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


    </div>


    <div class="logout">

        <a href="logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </div>


</aside>



<!-- =========================
     MAIN CONTENT
========================= -->

<main class="main-content">


    <!-- HEADER -->

    <div class="top-header">


        <div>

            <h1>
                Reports
            </h1>

            <p>
                View and generate reports for student assessments and AI recommendations
            </p>

        </div>


        <div class="admin-profile">

            <img src="assets/admin.png" alt="Admin">


            <div>

                <h4>

                    <?php

                    echo isset($_SESSION['admin'])
                        ? htmlspecialchars($_SESSION['admin'])
                        : 'Admin';

                    ?>

                </h4>


                <span>
                    System Administrator
                </span>

            </div>


        </div>


    </div>



    <!-- =========================
         REPORT OVERVIEW
    ========================= -->

    <div class="reports-overview">


        <div class="report-stat-card">

            <div class="report-icon-box">

                <i class="fa-solid fa-users"></i>

            </div>


            <div>

                <h3>
                    250
                </h3>

                <p>
                    Total Students
                </p>

            </div>

        </div>



        <div class="report-stat-card">

            <div class="report-icon-box assessment-icon">

                <i class="fa-solid fa-file-circle-check"></i>

            </div>


            <div>

                <h3>
                    180
                </h3>

                <p>
                    Completed Assessments
                </p>

            </div>

        </div>



        <div class="report-stat-card">

            <div class="report-icon-box recommendation-icon">

                <i class="fa-solid fa-graduation-cap"></i>

            </div>


            <div>

                <h3>
                    120
                </h3>

                <p>
                    AI Recommendations
                </p>

            </div>

        </div>


    </div>



    <!-- =========================
         REPORT SUMMARY
    ========================= -->

    <div class="report-summary-grid">


        <!-- ASSESSMENT SUMMARY -->

        <div class="summary-card">


            <div class="summary-header">

                <div>

                    <h2>
                        Assessment Summary
                    </h2>

                    <p>
                        Overview of student assessment progress
                    </p>

                </div>


                <i class="fa-solid fa-chart-pie"></i>


            </div>



            <div class="summary-progress-item">

                <div class="summary-label">

                    <span>
                        Completed
                    </span>

                    <strong>
                        72%
                    </strong>

                </div>


                <div class="summary-progress-bar">

                    <div
                    class="summary-progress completed-progress"
                    style="width:72%;"
                    ></div>

                </div>


            </div>



            <div class="summary-progress-item">

                <div class="summary-label">

                    <span>
                        Pending
                    </span>

                    <strong>
                        28%
                    </strong>

                </div>


                <div class="summary-progress-bar">

                    <div
                    class="summary-progress pending-progress"
                    style="width:28%;"
                    ></div>

                </div>


            </div>


        </div>



        <!-- DEGREE SUMMARY -->

        <div class="summary-card">


            <div class="summary-header">

                <div>

                    <h2>
                        Most Recommended Degrees
                    </h2>

                    <p>
                        AI recommendation distribution
                    </p>

                </div>


                <i class="fa-solid fa-star"></i>


            </div>



            <div class="degree-report-list">


                <div class="degree-report-item">

                    <span>
                        BSIS
                    </span>

                    <strong>
                        45%
                    </strong>

                </div>


                <div class="degree-report-item">

                    <span>
                        BSOM
                    </span>

                    <strong>
                        25%
                    </strong>

                </div>


                <div class="degree-report-item">

                    <span>
                        BSAIS
                    </span>

                    <strong>
                        18%
                    </strong>

                </div>


                <div class="degree-report-item">

                    <span>
                        BSCA
                    </span>

                    <strong>
                        12%
                    </strong>

                </div>


            </div>


        </div>


    </div>



    <!-- =========================
         AVAILABLE REPORTS
    ========================= -->

    <section class="reports-section">


        <div class="reports-section-header">


            <div>

                <h2>
                    Available Reports
                </h2>

                <p>
                    Generate and manage system reports
                </p>

            </div>


            <button
            type="button"
            class="generate-report-btn"
            >

                <i class="fa-solid fa-plus"></i>

                Generate Report

            </button>


        </div>



        <div class="reports-list">


            <?php foreach ($reports as $report): ?>


            <div class="report-item">


                <div class="report-item-left">


                    <div class="report-item-icon">

                        <i class="fa-solid <?php echo $report['icon']; ?>"></i>

                    </div>


                    <div>

                        <h3>

                            <?php
                            echo htmlspecialchars(
                                $report["title"]
                            );
                            ?>

                        </h3>


                        <p>

                            <?php
                            echo htmlspecialchars(
                                $report["description"]
                            );
                            ?>

                        </p>


                        <div class="report-meta">

                            <span>

                                <i class="fa-solid fa-tag"></i>

                                <?php
                                echo htmlspecialchars(
                                    $report["type"]
                                );
                                ?>

                            </span>


                            <span>

                                <i class="fa-solid fa-calendar"></i>

                                <?php
                                echo htmlspecialchars(
                                    $report["date"]
                                );
                                ?>

                            </span>

                        </div>


                    </div>


                </div>



                <div class="report-actions">


                    <button
                    type="button"
                    class="report-action view-report"
                    title="View Report"
                    >

                        <i class="fa-solid fa-eye"></i>

                    </button>


                    <button
                    type="button"
                    class="report-action download-report"
                    title="Download Report"
                    >

                        <i class="fa-solid fa-download"></i>

                    </button>


                </div>


            </div>


            <?php endforeach; ?>


        </div>


    </section>



    <!-- FOOTER -->

    <div class="admin-footer">

        <p>
            © 2026 AI College Planner | Admin Panel
        </p>

    </div>


</main>


</body>

</html>