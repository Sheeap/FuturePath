<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        System Settings | AI College Planner
    </title>

    <link rel="stylesheet" href="assets/css/admin_settings.css">

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        rel="stylesheet">

</head>


<body>


<!-- =========================
     SIDEBAR
========================= -->

<div class="sidebar">


    <div class="sidebar-top">


        <div class="logo-area">

            <img src="assets/images/bpclogo.png" alt="BPC Logo">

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


            <li>

                <a href="admin_reports.php">

                    <i class="fa-solid fa-chart-column"></i>

                    Reports

                </a>

            </li>


            <li class="active">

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


</div>



<!-- =========================
     MAIN CONTENT
========================= -->

<div class="main-content">


    <!-- HEADER -->

    <div class="top-header">


        <div>

            <h1>
                System Settings
            </h1>

            <p>
                Manage and configure AI College Planner system settings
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
         SETTINGS GRID
    ========================= -->

    <div class="settings-grid">


        <!-- GENERAL SETTINGS -->

        <div class="settings-card">


            <div class="settings-card-header">


                <div class="settings-title">

                    <div class="settings-icon">

                        <i class="fa-solid fa-sliders"></i>

                    </div>


                    <div>

                        <h2>
                            General Settings
                        </h2>

                        <p>
                            Configure basic system information
                        </p>

                    </div>


                </div>


            </div>



            <div class="settings-form">


                <div class="form-group">

                    <label>
                        System Name
                    </label>

                    <input
                        type="text"
                        value="AI College Planner"
                    >

                </div>



                <div class="form-group">

                    <label>
                        Institution Name
                    </label>

                    <input
                        type="text"
                        value="Bulacan Polytechnic College"
                    >

                </div>



                <div class="form-group">

                    <label>
                        Academic Year
                    </label>

                    <select>

                        <option>
                            2026 - 2027
                        </option>

                        <option>
                            2027 - 2028
                        </option>

                    </select>

                </div>


            </div>


        </div>



        <!-- AI SETTINGS -->

        <div class="settings-card">


            <div class="settings-card-header">


                <div class="settings-title">


                    <div class="settings-icon ai-icon">

                        <i class="fa-solid fa-robot"></i>

                    </div>


                    <div>

                        <h2>
                            AI Settings
                        </h2>

                        <p>
                            Manage AI recommendation features
                        </p>

                    </div>


                </div>


            </div>



            <div class="settings-options">


                <div class="setting-option">


                    <div>

                        <h3>
                            AI Degree Recommendation
                        </h3>

                        <p>
                            Enable AI-generated degree recommendations
                        </p>

                    </div>


                    <label class="switch">

                        <input
                            type="checkbox"
                            checked
                        >

                        <span class="slider"></span>

                    </label>


                </div>



                <div class="setting-option">


                    <div>

                        <h3>
                            AI Academic Assistant
                        </h3>

                        <p>
                            Allow students to access the AI assistant
                        </p>

                    </div>


                    <label class="switch">

                        <input
                            type="checkbox"
                            checked
                        >

                        <span class="slider"></span>

                    </label>


                </div>



                <div class="setting-option">


                    <div>

                        <h3>
                            Recommendation Monitoring
                        </h3>

                        <p>
                            Save AI-generated recommendation logs
                        </p>

                    </div>


                    <label class="switch">

                        <input
                            type="checkbox"
                            checked
                        >

                        <span class="slider"></span>

                    </label>


                </div>


            </div>


        </div>



        <!-- ACCOUNT SETTINGS -->

        <div class="settings-card">


            <div class="settings-card-header">


                <div class="settings-title">


                    <div class="settings-icon account-icon">

                        <i class="fa-solid fa-user-shield"></i>

                    </div>


                    <div>

                        <h2>
                            Account Settings
                        </h2>

                        <p>
                            Manage administrator account settings
                        </p>

                    </div>


                </div>


            </div>



            <div class="settings-form">


                <div class="form-group">

                    <label>
                        Administrator Name
                    </label>

                    <input
                        type="text"
                        value="<?php echo isset($_SESSION['admin']) ? htmlspecialchars($_SESSION['admin']) : 'Admin'; ?>"
                    >

                </div>



                <div class="form-group">

                    <label>
                        Email Address
                    </label>

                    <input
                        type="email"
                        placeholder="admin@email.com"
                    >

                </div>


                <button class="change-password-btn">

                    <i class="fa-solid fa-lock"></i>

                    Change Password

                </button>


            </div>


        </div>



        <!-- SYSTEM INFORMATION -->

        <div class="settings-card">


            <div class="settings-card-header">


                <div class="settings-title">


                    <div class="settings-icon info-icon">

                        <i class="fa-solid fa-circle-info"></i>

                    </div>


                    <div>

                        <h2>
                            System Information
                        </h2>

                        <p>
                            Current system details and status
                        </p>

                    </div>


                </div>


            </div>



            <div class="system-info-list">


                <div class="system-info-item">

                    <span>
                        System Version
                    </span>

                    <strong>
                        Version 1.0.0
                    </strong>

                </div>



                <div class="system-info-item">

                    <span>
                        AI Recommendation Engine
                    </span>

                    <strong class="online">
                        Online
                    </strong>

                </div>



                <div class="system-info-item">

                    <span>
                        Database Status
                    </span>

                    <strong class="online">
                        Connected
                    </strong>

                </div>



                <div class="system-info-item">

                    <span>
                        Last System Update
                    </span>

                    <strong>
                        August 2026
                    </strong>

                </div>


            </div>


        </div>


    </div>



    <!-- SAVE BUTTON -->

    <div class="settings-actions">

        <button class="save-settings-btn">

            <i class="fa-solid fa-floppy-disk"></i>

            Save Changes

        </button>

    </div>



    <!-- FOOTER -->

    <div class="admin-footer">

        <p>
            © 2026 AI College Planner | Admin Panel
        </p>

    </div>


</div>


</body>

</html>