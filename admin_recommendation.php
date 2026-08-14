<?php
require_once __DIR__ . '/config/config.php';

/* ============================================
   ADMIN SESSION
============================================ */

$adminName = isset($_SESSION['admin'])
    ? $_SESSION['admin']
    : 'Admin';


/* ============================================
   FETCH RECOMMENDATIONS
============================================ */

$recommendations = [];

try {
    $sql = "
        SELECT
            rr.recommendation_id,
            rr.assessment_id,
            rr.compatibility_score,
            rr.recommendation_rank,
            rr.recommendation_status,
            rr.ai_explanation,
            rr.generated_at,

            sp.student_id,
            sp.first_name,
            sp.middle_name,
            sp.last_name,
            sp.strand,

            u.email,

            dp.program_id,
            dp.program_code,
            dp.program_name

        FROM Recommendation_Results rr

        INNER JOIN Student_Assessments sa
            ON rr.assessment_id = sa.assessment_id

        INNER JOIN Student_Profiles sp
            ON sa.student_id = sp.student_id

        INNER JOIN Users u
            ON sp.user_id = u.user_id

        INNER JOIN Degree_Programs dp
            ON rr.program_id = dp.program_id

        ORDER BY rr.generated_at DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $recommendations = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database Query Error: " . $e->getMessage());
}


/* ============================================
   TOTAL RECOMMENDATIONS
============================================ */

$totalRecommendations = 0;

try {
    $totalStmt = $conn->query("
        SELECT COUNT(*) AS total
        FROM Recommendation_Results
    ");

    $totalRow = $totalStmt->fetch(PDO::FETCH_ASSOC);

    $totalRecommendations = (int)($totalRow['total'] ?? 0);

} catch (PDOException $e) {
    $totalRecommendations = 0;
}


/* ============================================
   AVERAGE MATCH SCORE
============================================ */

$averageMatch = 0;

try {
    $averageStmt = $conn->query("
        SELECT AVG(compatibility_score) AS average_score
        FROM Recommendation_Results
    ");

    $averageRow = $averageStmt->fetch(PDO::FETCH_ASSOC);

    $averageMatch = round(
        (float)($averageRow['average_score'] ?? 0)
    );

} catch (PDOException $e) {
    $averageMatch = 0;
}


/* ============================================
   MOST RECOMMENDED DEGREE
============================================ */

$mostRecommended = 'N/A';

try {
    $popularStmt = $conn->query("
        SELECT
            dp.program_code,
            COUNT(*) AS recommendation_count

        FROM Recommendation_Results rr

        INNER JOIN Degree_Programs dp
            ON rr.program_id = dp.program_id

        GROUP BY
            dp.program_id,
            dp.program_code

        ORDER BY recommendation_count DESC

        LIMIT 1
    ");

    $popularRow = $popularStmt->fetch(PDO::FETCH_ASSOC);

    if ($popularRow) {
        $mostRecommended = $popularRow['program_code'];
    }

} catch (PDOException $e) {
    $mostRecommended = 'N/A';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Degree Recommendations | FuturePath</title>

    <link rel="stylesheet" href="assets/css/admin_dashboard.css">

    <link rel="stylesheet" href="assets/css/admin_recommendation.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        rel="stylesheet"
    >

</head>

<body>

<!-- ============================================
     SIDEBAR
============================================ -->

<div class="sidebar">

    <div>

        <div class="logo-area">

            <img
                src="assets/images/bpclogo.png"
                alt="BPC Logo"
            >

            <h2>
                FuturePath<br>
                Admin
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

            <li class="active">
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

    </div>

    <div class="logout">

        <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>

    </div>

</div>


<!-- ============================================
     MAIN CONTENT
============================================ -->

<div class="main-content">

    <!-- HEADER -->

    <div class="top-header">

        <div>

            <h1>
                Degree Recommendations
            </h1>

            <p>
                Monitor AI-generated degree recommendations for students
            </p>

        </div>

        <div class="admin-profile">

            <img
                src="assets/admin.png"
                alt="Admin"
            >

            <div>

                <h4>
                    <?php echo htmlspecialchars($adminName); ?>
                </h4>

                <span>
                    System Administrator
                </span>

            </div>

        </div>

    </div>


    <!-- ============================================
         RECOMMENDATION OVERVIEW
    ============================================= -->

    <div class="recommendation-overview">

        <div class="recommendation-stat-card">

            <div class="recommendation-icon-box">

                <i class="fa-solid fa-graduation-cap"></i>

            </div>

            <div>

                <h3>
                    <?php echo $totalRecommendations; ?>
                </h3>

                <p>
                    Total Recommendations
                </p>

            </div>

        </div>


        <div class="recommendation-stat-card">

            <div class="recommendation-icon-box match-icon">

                <i class="fa-solid fa-chart-line"></i>

            </div>

            <div>

                <h3>
                    <?php echo $averageMatch; ?>%
                </h3>

                <p>
                    Average Match Score
                </p>

            </div>

        </div>


        <div class="recommendation-stat-card">

            <div class="recommendation-icon-box popular-icon">

                <i class="fa-solid fa-star"></i>

            </div>

            <div>

                <h3>
                    <?php echo htmlspecialchars($mostRecommended); ?>
                </h3>

                <p>
                    Most Recommended Degree
                </p>

            </div>

        </div>

    </div>


    <!-- ============================================
         RECOMMENDATION SECTION
    ============================================= -->

    <div class="recommendation-section">

        <div class="recommendation-section-header">

            <h2>
                Student Degree Recommendations
            </h2>

            <p>
                Review AI-generated recommendations based on student assessment results
            </p>

        </div>


        <!-- SEARCH AND FILTER -->

        <div class="recommendation-tools">

            <div class="recommendation-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="recommendationSearch"
                    placeholder="Search student..."
                >

            </div>

            <select id="degreeFilter">

                <option value="all">
                    All Degrees
                </option>

                <option value="BSIS">
                    BSIS
                </option>

                <option value="BSOM">
                    BSOM
                </option>

                <option value="BSAIS">
                    BSAIS
                </option>

                <option value="BSCA">
                    BSCA
                </option>

            </select>

        </div>


        <!-- ============================================
             TABLE
        ============================================= -->

        <div class="recommendation-table-container">

            <table id="recommendationTable">

                <thead>

                    <tr>

                        <th>Student</th>
                        <th>SHS Strand</th>
                        <th>Recommended Degree</th>
                        <th>Match Score</th>
                        <th>Recommendation Date</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($recommendations)): ?>

                        <?php foreach ($recommendations as $recommendation): ?>

                            <?php

                            $fullName = trim(
                                $recommendation['first_name'] . ' ' .
                                ($recommendation['middle_name'] ?? '') . ' ' .
                                $recommendation['last_name']
                            );

                            $fullName = preg_replace('/\s+/', ' ', $fullName);

                            $initial = strtoupper(
                                substr($recommendation['first_name'], 0, 1)
                            );

                            $matchScore = round(
                                (float)$recommendation['compatibility_score']
                            );

                            $date = !empty($recommendation['generated_at'])
                                ? date(
                                    'F j, Y',
                                    strtotime($recommendation['generated_at'])
                                )
                                : 'N/A';

                            ?>

                            <tr>

                                <!-- STUDENT -->

                                <td>

                                    <div class="recommendation-student-info">

                                        <div class="recommendation-avatar">

                                            <?php
                                            echo htmlspecialchars($initial);
                                            ?>

                                        </div>

                                        <div>

                                            <h4>
                                                <?php
                                                echo htmlspecialchars($fullName);
                                                ?>
                                            </h4>

                                            <p>
                                                <?php
                                                echo htmlspecialchars(
                                                    $recommendation['email']
                                                );
                                                ?>
                                            </p>

                                        </div>

                                    </div>

                                </td>


                                <!-- STRAND -->

                                <td>

                                    <span class="strand">

                                        <?php
                                        echo htmlspecialchars(
                                            $recommendation['strand']
                                        );
                                        ?>

                                    </span>

                                </td>


                                <!-- DEGREE -->

                                <td>

                                    <div class="degree-info">

                                        <span class="degree-code">

                                            <?php
                                            echo htmlspecialchars(
                                                $recommendation['program_code']
                                            );
                                            ?>

                                        </span>

                                        <span class="degree-name">

                                            <?php
                                            echo htmlspecialchars(
                                                $recommendation['program_name']
                                            );
                                            ?>

                                        </span>

                                    </div>

                                </td>


                                <!-- MATCH SCORE -->

                                <td>

                                    <span class="match-score">

                                        <?php echo $matchScore; ?>%

                                    </span>

                                </td>


                                <!-- DATE -->

                                <td>

                                    <?php echo htmlspecialchars($date); ?>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <button
                                        type="button"
                                        class="recommendation-action view-recommendation"
                                        title="View Recommendation"
                                        data-id="<?php echo htmlspecialchars($recommendation['recommendation_id']); ?>"
                                    >

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="6"
                                class="no-recommendations"
                            >

                                <i class="fa-solid fa-inbox"></i>

                                <h3>
                                    No Recommendations Found
                                </h3>

                                <p>
                                    There are currently no AI-generated degree recommendations.
                                </p>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->

        <div class="recommendation-pagination">

            <p>
                Showing
                <strong><?php echo count($recommendations); ?></strong>
                recommendation<?php echo count($recommendations) !== 1 ? 's' : ''; ?>
            </p>

            <div>

                <button type="button">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <button
                    type="button"
                    class="current-page"
                >
                    1
                </button>

                <button type="button">
                    2
                </button>

                <button type="button">
                    3
                </button>

                <button type="button">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

            </div>

        </div>

    </div>


    <!-- FOOTER -->

    <div class="admin-footer">

        <p>
            © 2026 FuturePath | Bulacan Polytechnic College
        </p>

    </div>

</div>


<!-- ============================================
     SEARCH AND FILTER
============================================ -->

<script>

const searchInput = document.getElementById('recommendationSearch');
const degreeFilter = document.getElementById('degreeFilter');
const recommendationTable = document.getElementById('recommendationTable');

function filterRecommendations() {

    const searchValue = searchInput.value.toLowerCase().trim();
    const degreeValue = degreeFilter.value.toLowerCase();

    const rows = recommendationTable.querySelectorAll(
        'tbody tr'
    );

    rows.forEach(row => {

        const studentInfo = row.querySelector(
            '.recommendation-student-info'
        );

        const degreeCode = row.querySelector(
            '.degree-code'
        );

        if (!studentInfo || !degreeCode) {
            return;
        }

        const studentText = studentInfo.innerText.toLowerCase();
        const degreeText = degreeCode.innerText.toLowerCase();

        const matchesSearch =
            studentText.includes(searchValue);

        const matchesDegree =
            degreeValue === 'all' ||
            degreeText === degreeValue;

        row.style.display =
            matchesSearch && matchesDegree
                ? ''
                : 'none';

    });

}

searchInput.addEventListener(
    'input',
    filterRecommendations
);

degreeFilter.addEventListener(
    'change',
    filterRecommendations
);

</script>

</body>
</html>