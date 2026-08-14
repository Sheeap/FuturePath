<?php

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AI Assessment | FuturePath</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="ai_assessment.css?v=<?php echo time(); ?>">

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

            <li class="active">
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

            <li>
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

            <h1>AI Degree Assessment</h1>

            <p>
                Answer the questions below to discover which BPC degree program
                best matches your interests, skills, and career goals.
            </p>

        </section>


        <!-- ================= ASSESSMENT FORM ================= -->
        <form action="process_assessment.php" method="POST">


            <!-- PREFERRED CAMPUS -->
            <div class="card">

                <h2>Preferred BPC Campus</h2>

                <select name="campus" required>

                    <option value="">Select Campus</option>

                    <option value="Main Campus">
                        Main Campus
                    </option>

                    <option value="Other Campus">
                        Other Campus
                    </option>

                </select>

            </div>


            <!-- SUBJECTS -->
            <div class="card">

                <h2>Which subjects do you enjoy the most?</h2>

                <label>
                    <input type="checkbox"
                           name="subjects[]"
                           value="Programming">
                    Programming
                </label>

                <label>
                    <input type="checkbox"
                           name="subjects[]"
                           value="Mathematics">
                    Mathematics
                </label>

                <label>
                    <input type="checkbox"
                           name="subjects[]"
                           value="Business">
                    Business
                </label>

                <label>
                    <input type="checkbox"
                           name="subjects[]"
                           value="Accounting">
                    Accounting
                </label>

                <label>
                    <input type="checkbox"
                           name="subjects[]"
                           value="Communication">
                    Communication
                </label>

                <label>
                    <input type="checkbox"
                           name="subjects[]"
                           value="Teaching">
                    Teaching
                </label>

            </div>


            <!-- SKILLS -->
            <div class="card">

                <h2>Which skills describe you?</h2>

                <label>
                    <input type="checkbox"
                           name="skills[]"
                           value="Programming">
                    Programming
                </label>

                <label>
                    <input type="checkbox"
                           name="skills[]"
                           value="Problem Solving">
                    Problem Solving
                </label>

                <label>
                    <input type="checkbox"
                           name="skills[]"
                           value="Leadership">
                    Leadership
                </label>

                <label>
                    <input type="checkbox"
                           name="skills[]"
                           value="Communication">
                    Communication
                </label>

                <label>
                    <input type="checkbox"
                           name="skills[]"
                           value="Organization">
                    Organization
                </label>

                <label>
                    <input type="checkbox"
                           name="skills[]"
                           value="Creativity">
                    Creativity
                </label>

            </div>


            <!-- INTERESTS -->
            <div class="card">

                <h2>What activities do you enjoy?</h2>

                <label>
                    <input type="checkbox"
                           name="interests[]"
                           value="Technology">
                    I enjoy working with technology.
                </label>

                <label>
                    <input type="checkbox"
                           name="interests[]"
                           value="Business">
                    I enjoy business and management.
                </label>

                <label>
                    <input type="checkbox"
                           name="interests[]"
                           value="Finance">
                    I enjoy accounting and finance.
                </label>

                <label>
                    <input type="checkbox"
                           name="interests[]"
                           value="Teaching">
                    I enjoy teaching people.
                </label>

                <label>
                    <input type="checkbox"
                           name="interests[]"
                           value="Public Service">
                    I enjoy public service.
                </label>

            </div>


            <!-- SUBMIT BUTTON -->
            <button type="submit">

                <i class="fa-solid fa-wand-magic-sparkles"></i>

                Analyze My Future Path

            </button>

        </form>

    </main>

</div>

</body>
</html>