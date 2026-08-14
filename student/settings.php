<?php
session_start();

/* ===========================
   SAMPLE USER DATA
   Later, kukunin na ito sa database
=========================== */

$userName = $_SESSION["user_name"] ?? "Student";
$userEmail = $_SESSION["user_email"] ?? "student@example.com";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Settings | FuturePath</title>


    <!-- GOOGLE FONT -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <!-- FONT AWESOME -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    >


    <!-- CSS -->
    <link
        rel="stylesheet"
        href="settings.css?v=<?php echo time(); ?>"
    >

</head>


<body>

<div class="container">


    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">

        <!-- LOGO -->
        <div class="logo">

            <div class="logo-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div class="logo-text">
                <h2>FuturePath</h2>
                <p>Plan Today. Succeed Tomorrow.</p>
            </div>

        </div>


        <!-- MENU -->
        <ul class="menu">

            <li>
                <a href="students_dashboard.php">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="profile.php">
                    <i class="fa-regular fa-user"></i>
                    <span>Profile</span>
                </a>
            </li>

            <li>
                <a href="ai_assessment.php">
                    <i class="fa-solid fa-brain"></i>
                    <span>AI Assessment</span>
                </a>
            </li>

            <li>
                <a href="recommendation_results.php">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Recommendation Results</span>
                </a>
            </li>

            <li>
                <a href="degree_information.php">
                    <i class="fa-solid fa-book-open"></i>
                    <span>Degree Information</span>
                </a>
            </li>

            <li>
                <a href="degree_selection.php">
                    <i class="fa-solid fa-list-check"></i>
                    <span>Degree Selection</span>
                </a>
            </li>

            <li>
                <a href="ai_academic_companion.php">
                    <i class="fa-solid fa-robot"></i>
                    <span>Curriculum-Aware AI Academic Companion</span>
                </a>
            </li>

            <li class="active">
                <a href="settings.php">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </a>
            </li>

        </ul>


        <!-- LOGOUT -->
        <div class="logout">

            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </div>

    </aside>


    <!-- ================= MAIN CONTENT ================= -->

    <main class="main-content">


        <!-- HEADER -->
        <section class="header">

            <div>

                <span class="step-label">
                    ACCOUNT PREFERENCES
                </span>

                <h1>Settings</h1>

                <p>
                    Manage your account, security, notifications,
                    and FuturePath preferences.
                </p>

            </div>

            <div class="header-icon">
                <i class="fa-solid fa-sliders"></i>
            </div>

        </section>


        <!-- ================= SETTINGS GRID ================= -->

        <div class="settings-grid">


            <!-- LEFT SIDE -->
            <div class="settings-main">


                <!-- ACCOUNT SETTINGS -->
                <section class="settings-card">

                    <div class="card-header">

                        <div class="card-icon">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>

                        <div>
                            <h2>Account Settings</h2>
                            <p>
                                Manage your personal account information.
                            </p>
                        </div>

                    </div>


                    <form>

                        <div class="form-grid">

                            <div class="form-group">
                                <label>Full Name</label>

                                <input
                                    type="text"
                                    value="<?php echo htmlspecialchars($userName); ?>"
                                >
                            </div>


                            <div class="form-group">
                                <label>Email Address</label>

                                <input
                                    type="email"
                                    value="<?php echo htmlspecialchars($userEmail); ?>"
                                >
                            </div>

                        </div>


                        <button
                            type="submit"
                            class="save-btn"
                        >
                            <i class="fa-solid fa-floppy-disk"></i>
                            Save Changes
                        </button>

                    </form>

                </section>


                <!-- SECURITY -->
                <section class="settings-card">

                    <div class="card-header">

                        <div class="card-icon">
                            <i class="fa-solid fa-lock"></i>
                        </div>

                        <div>
                            <h2>Security</h2>
                            <p>
                                Keep your FuturePath account secure.
                            </p>
                        </div>

                    </div>


                    <div class="setting-action">

                        <div>

                            <h3>Change Password</h3>

                            <p>
                                Update your password regularly
                                to keep your account secure.
                            </p>

                        </div>


                        <button
                            type="button"
                            class="secondary-btn"
                        >
                            Change Password
                        </button>

                    </div>

                </section>


                <!-- NOTIFICATIONS -->
                <section class="settings-card">

                    <div class="card-header">

                        <div class="card-icon">
                            <i class="fa-solid fa-bell"></i>
                        </div>

                        <div>
                            <h2>Notifications</h2>
                            <p>
                                Choose which updates you want to receive.
                            </p>
                        </div>

                    </div>


                    <div class="toggle-setting">

                        <div>

                            <h3>Assessment Updates</h3>

                            <p>
                                Receive updates about your assessment
                                and recommendation results.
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


                    <div class="toggle-setting">

                        <div>

                            <h3>Academic Reminders</h3>

                            <p>
                                Get reminders and study suggestions
                                from FuturePath.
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


                    <div class="toggle-setting">

                        <div>

                            <h3>System Announcements</h3>

                            <p>
                                Receive important FuturePath
                                announcements and updates.
                            </p>

                        </div>


                        <label class="switch">

                            <input type="checkbox">

                            <span class="slider"></span>

                        </label>

                    </div>

                </section>

            </div>


            <!-- RIGHT SIDE -->
            <div class="settings-sidebar">


                <!-- ACCOUNT SUMMARY -->
                <section class="profile-summary">

                    <div class="profile-avatar">

                        <?php
                        echo strtoupper(
                            substr($userName, 0, 1)
                        );
                        ?>

                    </div>


                    <h2>
                        <?php echo htmlspecialchars($userName); ?>
                    </h2>


                    <p>
                        <?php echo htmlspecialchars($userEmail); ?>
                    </p>


                    <div class="account-status">

                        <i class="fa-solid fa-circle-check"></i>

                        Account Active

                    </div>

                </section>


                <!-- PREFERENCES -->
                <section class="quick-settings">

                    <h3>
                        Quick Preferences
                    </h3>


                    <a href="profile.php">

                        <i class="fa-solid fa-user"></i>

                        Edit Profile

                        <i class="fa-solid fa-chevron-right"></i>

                    </a>


                    <a href="ai_assessment.php">

                        <i class="fa-solid fa-brain"></i>

                        Retake Assessment

                        <i class="fa-solid fa-chevron-right"></i>

                    </a>


                    <a href="degree_selection.php">

                        <i class="fa-solid fa-list-check"></i>

                        Degree Selection

                        <i class="fa-solid fa-chevron-right"></i>

                    </a>

                </section>


                <!-- DANGER ZONE -->
                <section class="danger-zone">

                    <div class="danger-icon">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>

                    <h3>Account Actions</h3>

                    <p>
                        If you no longer want to use FuturePath,
                        you can log out of your account.
                    </p>


                    <a href="logout.php"
                       class="logout-btn">

                        <i class="fa-solid fa-right-from-bracket"></i>

                        Log Out

                    </a>

                </section>

            </div>

        </div>


    </main>

</div>

</body>
</html>