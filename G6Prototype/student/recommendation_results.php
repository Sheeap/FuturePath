<?php
session_start();

/* =========================
   CHECK IF RESULT EXISTS
========================= */

if (!isset($_SESSION["assessment_result"])) {
    header("Location: ai_assessment.php");
    exit();
}


/* =========================
   GET ASSESSMENT RESULT
========================= */

$result = $_SESSION["assessment_result"];

$campus = $result["campus"] ?? "";

$recommendedDegree = $result["recommended_degree"] ?? "No Recommendation";

$matchScore = $result["match_score"] ?? 0;

$allScores = $result["all_scores"] ?? [];

$scoreBreakdown = $result["score_breakdown"] ?? [];

$subjects = $result["subjects"] ?? [];

$skills = $result["skills"] ?? [];

$interests = $result["interests"] ?? [];


/* =========================
   TOP 3 RECOMMENDATIONS
========================= */

$topRecommendations = array_slice($allScores, 0, 3, true);


/* =========================
   DEGREE DESCRIPTIONS
========================= */

$degreeDescriptions = [

    "BS Information Systems" =>
        "This program is suitable for students who are interested in technology, programming, problem solving, and using information systems to support organizations.",

    "BS Office Management" =>
        "This program is suitable for students who have strong communication, organization, leadership, and business management skills.",

    "BS Accounting Information System" =>
        "This program is suitable for students who enjoy mathematics, accounting, financial information, and analytical problem solving.",

    "BS Customs Administration" =>
        "This program is suitable for students who are interested in public service, communication, leadership, organization, and administrative work.",

    "BTVTEd" =>
        "This program is suitable for students who enjoy teaching, communication, creativity, leadership, and helping others learn."

];

$description = $degreeDescriptions[$recommendedDegree]
    ?? "Based on your assessment responses, this degree program is one of your strongest matches.";


/* =========================
   SCORE NORMALIZATION
========================= */

$maxScore = 100;

if (!empty($allScores)) {

    $highestRawScore = max($allScores);

    if ($highestRawScore > 0) {

        foreach ($allScores as $degree => $score) {

            $percentage = round(($score / $highestRawScore) * 100);

            $allScores[$degree] = min($percentage, 100);

        }

        $topRecommendations = array_slice($allScores, 0, 3, true);

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Recommendation Results | FuturePath</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet"
          href="recommendation_results.css?v=<?php echo time(); ?>">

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

            <li class="active">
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

            <div>

                <h1>Your Degree Recommendations</h1>

                <p>
                    Based on your interests, skills, and preferred subjects,
                    FuturePath has analyzed the degree programs that best match you.
                </p>

            </div>

            <a href="ai_assessment.php" class="retake-btn">
                <i class="fa-solid fa-rotate-right"></i>
                Retake Assessment
            </a>

        </section>


        <!-- ================= TOP RECOMMENDATION ================= -->
        <section class="top-result">

            <div class="result-icon">
                <i class="fa-solid fa-trophy"></i>
            </div>

            <div class="result-content">

                <span class="result-label">
                    TOP RECOMMENDED DEGREE
                </span>

                <h2>
                    <?php echo htmlspecialchars($recommendedDegree); ?>
                </h2>

                <p>
                    <?php echo htmlspecialchars($description); ?>
                </p>

                <div class="campus-info">

                    <i class="fa-solid fa-building-columns"></i>

                    Preferred Campus:
                    <strong>
                        <?php echo htmlspecialchars($campus); ?>
                    </strong>

                </div>

            </div>


            <div class="match-score">

                <div class="score-circle">

                    <span>
                        <?php echo $matchScore; ?>%
                    </span>

                </div>

                <p>Overall Match</p>

            </div>

        </section>


        <!-- ================= SCORE BREAKDOWN ================= -->
        <section class="section-card">

            <div class="section-title">

                <div>
                    <h2>
                        <i class="fa-solid fa-chart-pie"></i>
                        Why This Degree?
                    </h2>

                    <p>
                        Your assessment responses were analyzed based on
                        the following areas.
                    </p>
                </div>

            </div>


            <div class="breakdown-grid">

                <?php foreach ($scoreBreakdown as $category => $score): ?>

                    <?php
                        $displayScore = min($score, 100);
                    ?>

                    <div class="breakdown-item">

                        <div class="breakdown-top">

                            <span>
                                <?php echo htmlspecialchars($category); ?>
                            </span>

                            <strong>
                                <?php echo $displayScore; ?>%
                            </strong>

                        </div>

                        <div class="progress-bar">

                            <div
                                class="progress"
                                style="width: <?php echo $displayScore; ?>%;">
                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- ================= TOP 3 RECOMMENDATIONS ================= -->
        <section class="section-card">

            <div class="section-title">

                <h2>
                    <i class="fa-solid fa-ranking-star"></i>
                    Your Top Degree Matches
                </h2>

                <p>
                    Here are the three degree programs with the strongest
                    match based on your assessment.
                </p>

            </div>


            <div class="recommendation-list">

                <?php

                $rank = 1;

                foreach ($topRecommendations as $degree => $score):

                ?>

                    <div class="recommendation-item">

                        <div class="rank">

                            #<?php echo $rank; ?>

                        </div>


                        <div class="degree-info">

                            <h3>
                                <?php echo htmlspecialchars($degree); ?>
                            </h3>

                            <div class="mini-progress">

                                <div
                                    class="mini-progress-fill"
                                    style="width: <?php echo $score; ?>%;">
                                </div>

                            </div>

                        </div>


                        <div class="degree-score">

                            <?php echo $score; ?>%

                        </div>

                    </div>

                <?php

                    $rank++;

                endforeach;

                ?>

            </div>

        </section>


        <!-- ================= ASSESSMENT SUMMARY ================= -->
        <section class="section-card">

            <div class="section-title">

                <h2>
                    <i class="fa-solid fa-clipboard-check"></i>
                    Your Assessment Summary
                </h2>

                <p>
                    These are the responses used to generate your recommendations.
                </p>

            </div>


            <div class="summary-grid">


                <!-- SUBJECTS -->
                <div class="summary-box">

                    <h3>
                        <i class="fa-solid fa-book"></i>
                        Favorite Subjects
                    </h3>

                    <div class="tags">

                        <?php if (!empty($subjects)): ?>

                            <?php foreach ($subjects as $subject): ?>

                                <span class="tag">
                                    <?php echo htmlspecialchars($subject); ?>
                                </span>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <span class="empty-text">
                                No subjects selected
                            </span>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- SKILLS -->
                <div class="summary-box">

                    <h3>
                        <i class="fa-solid fa-lightbulb"></i>
                        Skills
                    </h3>

                    <div class="tags">

                        <?php if (!empty($skills)): ?>

                            <?php foreach ($skills as $skill): ?>

                                <span class="tag">
                                    <?php echo htmlspecialchars($skill); ?>
                                </span>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <span class="empty-text">
                                No skills selected
                            </span>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- INTERESTS -->
                <div class="summary-box">

                    <h3>
                        <i class="fa-solid fa-heart"></i>
                        Interests
                    </h3>

                    <div class="tags">

                        <?php if (!empty($interests)): ?>

                            <?php foreach ($interests as $interest): ?>

                                <span class="tag">
                                    <?php echo htmlspecialchars($interest); ?>
                                </span>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <span class="empty-text">
                                No interests selected
                            </span>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </section>


        <!-- ================= NEXT STEP ================= -->
        <section class="next-step">

            <div>

                <h2>Ready to Explore Your Future?</h2>

                <p>
                    Learn more about the degree programs that match your interests
                    and skills before making your decision.
                </p>

            </div>

            <div class="next-buttons">

                <a href="degree_information.php" class="outline-btn">
                    <i class="fa-solid fa-book-open"></i>
                    Explore Degrees
                </a>

                <a href="degree_selection.php" class="primary-btn">
                    <i class="fa-solid fa-arrow-right"></i>
                    Continue
                </a>

            </div>

        </section>


    </main>

</div>

</body>
</html>