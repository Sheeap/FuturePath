<?php
session_start();

/* ===========================
   SAMPLE AI RECOMMENDATION
   Later, pwede itong kunin
   mula sa assessment result.
=========================== */

$recommendedDegree = "Bachelor of Science in Information Systems (BSIS)";

/* ===========================
   AVAILABLE BPC PROGRAMS
=========================== */

$degrees = [

    "Bachelor of Science in Information Systems (BSIS)" => [
        "short" => "BSIS",
        "description" => "Best for students interested in technology, programming, systems, and digital solutions."
    ],

    "Bachelor of Science in Office Management (BSOM)" => [
        "short" => "BSOM",
        "description" => "Best for students interested in office administration, communication, and management."
    ],

    "Bachelor of Science in Accounting Information System (BSAIS)" => [
        "short" => "BSAIS",
        "description" => "Best for students interested in accounting, finance, and information systems."
    ],

    "Bachelor of Science in Customs Administration (BSCA)" => [
        "short" => "BSCA",
        "description" => "Best for students interested in customs, trade, logistics, and public service."
    ],

    "Bachelor of Technical-Vocational Teacher Education (BTVTEd)" => [
        "short" => "BTVTEd",
        "description" => "Best for students interested in teaching, training, and technical-vocational education."
    ]

];


/* ===========================
   SAVE FINAL SELECTION
=========================== */

$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        isset($_POST["selected_degree"]) &&
        array_key_exists($_POST["selected_degree"], $degrees)
    ) {

        $_SESSION["selected_degree"] = $_POST["selected_degree"];

        $successMessage = "Your degree preference has been saved successfully.";
    }

}


/* ===========================
   CURRENT SELECTED DEGREE
=========================== */

$selectedDegree = $_SESSION["selected_degree"] ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Degree Selection | FuturePath</title>

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    >

    <!-- CSS -->
    <link
        rel="stylesheet"
        href="degree_selection.css?v=<?php echo time(); ?>"
    >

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

            <li class="active">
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


        <div class="logout">

            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </div>

    </aside>


    <!-- ================= MAIN CONTENT ================= -->

    <main class="main-content">


        <!-- ================= HEADER ================= -->

        <section class="header">

            <div>

                <span class="step-label">
                    STEP 4 OF 5
                </span>

                <h1>Make Your Degree Choice</h1>

                <p>
                    Review your AI recommendation and choose the BPC degree
                    program you want to pursue.
                </p>

            </div>

            <div class="header-icon">
                <i class="fa-solid fa-flag-checkered"></i>
            </div>

        </section>


        <!-- ================= AI RECOMMENDATION ================= -->

        <section class="recommendation-box">

            <div class="recommendation-icon">

                <i class="fa-solid fa-wand-magic-sparkles"></i>

            </div>


            <div class="recommendation-content">

                <span>
                    YOUR TOP AI RECOMMENDATION
                </span>

                <h2>
                    <?php echo htmlspecialchars($recommendedDegree); ?>
                </h2>

                <p>
                    Based on your assessment answers, this program appears to
                    match your interests and skills.
                </p>

            </div>


            <a href="recommendation_results.php" class="view-results">

                View Results

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </section>


        <!-- ================= SUCCESS MESSAGE ================= -->

        <?php if (!empty($successMessage)): ?>

            <div class="success-message">

                <i class="fa-solid fa-circle-check"></i>

                <div>

                    <strong>Selection Saved!</strong>

                    <p>
                        <?php echo htmlspecialchars($successMessage); ?>
                    </p>

                </div>

            </div>

        <?php endif; ?>


        <!-- ================= SELECTION FORM ================= -->

        <form method="POST" action="">


            <section class="selection-card">


                <div class="section-heading">

                    <div>

                        <span class="section-step">
                            FINAL DECISION
                        </span>

                        <h2>
                            Which degree program do you want to choose?
                        </h2>

                        <p>
                            You can follow your AI recommendation or choose a
                            different program based on your personal preference.
                        </p>

                    </div>

                </div>


                <!-- ================= PROGRAM OPTIONS ================= -->

                <div class="program-options">


                    <?php foreach ($degrees as $degreeName => $degree): ?>

                        <label class="program-option">

                            <input
                                type="radio"
                                name="selected_degree"
                                value="<?php echo htmlspecialchars($degreeName); ?>"

                                <?php

                                if (
                                    $selectedDegree === $degreeName ||
                                    (empty($selectedDegree) && $degreeName === $recommendedDegree)
                                ) {
                                    echo "checked";
                                }

                                ?>

                                required
                            >


                            <div class="program-radio">

                                <div class="program-code">

                                    <?php echo htmlspecialchars($degree["short"]); ?>

                                </div>


                                <div class="program-details">

                                    <h3>

                                        <?php echo htmlspecialchars($degreeName); ?>

                                        <?php if ($degreeName === $recommendedDegree): ?>

                                            <span class="recommended-badge">
                                                Recommended
                                            </span>

                                        <?php endif; ?>

                                    </h3>

                                    <p>

                                        <?php echo htmlspecialchars($degree["description"]); ?>

                                    </p>

                                </div>


                                <div class="radio-check">

                                    <i class="fa-solid fa-check"></i>

                                </div>

                            </div>

                        </label>

                    <?php endforeach; ?>


                </div>


                <!-- ================= CONFIRM SECTION ================= -->

                <div class="confirmation-section">

                    <div class="confirmation-info">

                        <i class="fa-solid fa-circle-info"></i>

                        <p>
                            Your selection will be used to personalize your
                            FuturePath academic planning experience.
                        </p>

                    </div>


                    <button type="submit" class="confirm-selection-btn">

                        <i class="fa-solid fa-check-circle"></i>

                        Confirm My Degree Choice

                    </button>

                </div>


            </section>

        </form>


        <!-- ================= SELECTED SUMMARY ================= -->

        <?php if (!empty($selectedDegree)): ?>

            <section class="selected-summary">

                <div class="summary-icon">

                    <i class="fa-solid fa-graduation-cap"></i>

                </div>


                <div class="summary-content">

                    <span>
                        YOUR CURRENT DEGREE CHOICE
                    </span>

                    <h2>
                        <?php echo htmlspecialchars($selectedDegree); ?>
                    </h2>

                    <p>
                        You can still update your choice anytime before
                        continuing with your academic planning.
                    </p>

                </div>


                <a
                    href="ai_academic_companion.php"
                    class="continue-btn"
                >

                    Continue

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </section>

        <?php endif; ?>


    </main>


</div>

</body>

</html>