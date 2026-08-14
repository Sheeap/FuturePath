<?php
/**
 * ============================================
 * FuturePath - Admin Assessment Results
 * NOW READING FROM THE DATABASE
 * Bulacan Polytechnic College
 * ============================================
 */

require_once __DIR__ . '/config/config.php';
requireRole('Administrator');

// ===========================
// FILTERS
// ===========================
$search = clean($_GET['search'] ?? '');
$status_filter = clean($_GET['status'] ?? '');

$where_clauses = [];
$params = [];

if (!empty($search)) {
    $where_clauses[] = "(sp.first_name LIKE :search
                        OR sp.last_name LIKE :search
                        OR sp.middle_name LIKE :search
                        OR u.email LIKE :search
                        OR sp.strand LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

if (!empty($status_filter) && $status_filter !== 'all') {
    if ($status_filter === 'completed') {
        $where_clauses[] = "sa.assessment_status = 'Completed'";
    } elseif ($status_filter === 'pending') {
        $where_clauses[] = "sa.assessment_status != 'Completed'";
    }
}

$where_sql = !empty($where_clauses) ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

// ===========================
// PAGINATION
// ===========================
$per_page = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $per_page;

try {
    // ===========================
    // OVERVIEW STATS (across ALL assessments, not just the filtered page)
    // ===========================
    $stats_stmt = $conn->query("
        SELECT
            COUNT(*) AS total_assessments,
            SUM(CASE WHEN assessment_status = 'Completed' THEN 1 ELSE 0 END) AS completed,
            SUM(CASE WHEN assessment_status != 'Completed' THEN 1 ELSE 0 END) AS pending,
            AVG(CASE WHEN assessment_status = 'Completed' THEN total_score END) AS avg_score
        FROM Student_Assessments
    ");
    $stats = $stats_stmt->fetch();

    $completed_count = (int)($stats['completed'] ?? 0);
    $pending_count = (int)($stats['pending'] ?? 0);
    $avg_score = $stats['avg_score'] !== null ? round((float)$stats['avg_score']) : 0;

    // ===========================
    // COUNT MATCHING ROWS (for pagination, respects filters)
    // ===========================
    $count_query = "
        SELECT COUNT(*) AS total
        FROM Student_Assessments sa
        INNER JOIN Student_Profiles sp ON sa.student_id = sp.student_id
        INNER JOIN Users u ON sp.user_id = u.user_id
        $where_sql
    ";
    $count_stmt = $conn->prepare($count_query);
    $count_stmt->execute($params);
    $total_matching = (int)$count_stmt->fetch()['total'];
    $total_pages = max(1, (int)ceil($total_matching / $per_page));
    $page = min($page, $total_pages);
    $offset = ($page - 1) * $per_page;

    // ===========================
    // ASSESSMENT LIST (filtered + paginated)
    // ===========================
    $list_query = "
        SELECT
            sa.assessment_id,
            sa.assessment_status,
            sa.total_score,
            sa.started_at,
            sa.completed_at,
            sp.student_id,
            sp.first_name,
            sp.middle_name,
            sp.last_name,
            sp.strand,
            u.email
        FROM Student_Assessments sa
        INNER JOIN Student_Profiles sp ON sa.student_id = sp.student_id
        INNER JOIN Users u ON sp.user_id = u.user_id
        $where_sql
        ORDER BY COALESCE(sa.completed_at, sa.started_at) DESC, sa.assessment_id DESC
        LIMIT :limit OFFSET :offset
    ";
    $stmt = $conn->prepare($list_query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $assessments = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Admin assessments error: " . $e->getMessage());
    $assessments = [];
    $completed_count = $pending_count = $avg_score = 0;
    $total_matching = 0;
    $total_pages = 1;
}

// Helper to keep search/status params when building page links
function assessmentPageLink($page_num, $search, $status_filter) {
    $qs = http_build_query([
        'search' => $search,
        'status' => $status_filter ?: 'all',
        'page'   => $page_num,
    ]);
    return '?' . $qs;
}
?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Assessment Results | AI College Planner</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin1.css">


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


<!-- SIDEBAR -->

<div class="sidebar">


    <div class="logo-area">

        <img src="<?= BASE_URL ?>assets/images/bpclogo.png" alt="BPC Logo">

        <h2>
            AI College<br>
            Planner Admin
        </h2>   

    </div>



    <ul class="menu">


        <li>

            <a href="<?= BASE_URL ?>admin_dashboard.php">

                <i class="fa-solid fa-chart-line"></i>

                Dashboard

            </a>

        </li>



        <li>

            <a href="<?= BASE_URL ?>admin_students.php">

                <i class="fa-solid fa-users"></i>

                Students

            </a>

        </li>



        <li class="active">

            <a href="<?= BASE_URL ?>admin_assessments.php">

                <i class="fa-solid fa-file-circle-check"></i>

                Assessment Results

            </a>

        </li>



        <li>

            <a href="<?= BASE_URL ?>admin_recommendation.php">

                <i class="fa-solid fa-graduation-cap"></i>

                Degree Recommendations

            </a>

        </li>



        <li>

            <a href="<?= BASE_URL ?>ai_logs.php">

                <i class="fa-solid fa-robot"></i>

                AI Assistant Logs

            </a>

        </li>



        <li>

            <a href="<?= BASE_URL ?>admin_reports.php">

                <i class="fa-solid fa-chart-column"></i>

                Reports

            </a>

        </li>



        <li>

            <a href="<?= BASE_URL ?>admin_settings.php">

                <i class="fa-solid fa-gear"></i>

                System Settings

            </a>

        </li>


    </ul>



    <div class="logout">

        <a href="<?= BASE_URL ?>logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </div>


</div>



<!-- MAIN CONTENT -->

<div class="main-content">


    <!-- HEADER -->

    <div class="top-header">


        <div>

            <h1>
                Assessment Results
            </h1>

            <p>
                Monitor and review student assessment performance
            </p>

        </div>



        <div class="admin-profile">

            <img src="<?= BASE_URL ?>assets/images/admin.png" alt="Admin">


            <div>

                <h4>
                    <?= htmlspecialchars($_SESSION['fullname'] ?? 'Admin') ?>
                </h4>


                <span>
                    System Administrator
                </span>

            </div>


        </div>


    </div>



    <!-- OVERVIEW -->

    <div class="assessment-overview">


        <div class="assessment-stat-card">

            <div class="assessment-icon-box">

                <i class="fa-solid fa-file-circle-check"></i>

            </div>


            <div>

                <h3><?= number_format($completed_count) ?></h3>

                <p>Completed Assessments</p>

            </div>

        </div>



        <div class="assessment-stat-card">

            <div class="assessment-icon-box pending-icon">

                <i class="fa-solid fa-clock"></i>

            </div>


            <div>

                <h3><?= number_format($pending_count) ?></h3>

                <p>Pending Assessments</p>

            </div>

        </div>



        <div class="assessment-stat-card">

            <div class="assessment-icon-box score-icon">

                <i class="fa-solid fa-chart-line"></i>

            </div>


            <div>

                <h3><?= $avg_score ?>%</h3>

                <p>Average Assessment Score</p>

            </div>

        </div>


    </div>



    <!-- ASSESSMENT SECTION -->

    <div class="assessment-section">


        <div class="assessment-section-header">

            <h2>
                Student Assessment Records
            </h2>

            <p>
                View student assessment results and progress
            </p>

        </div>



        <!-- SEARCH AND FILTER -->

        <form method="GET" action="" class="assessment-tools">


            <div class="assessment-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="assessmentSearch"
                    name="search"
                    placeholder="Search student..."
                    value="<?= htmlspecialchars($search) ?>"
                >

            </div>



            <select id="assessmentFilter" name="status" onchange="this.form.submit()">

                <option value="all" <?= ($status_filter === '' || $status_filter === 'all') ? 'selected' : '' ?>>
                    All Status
                </option>

                <option value="completed" <?= $status_filter === 'completed' ? 'selected' : '' ?>>
                    Completed
                </option>

                <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>
                    Pending
                </option>

            </select>


        </form>



        <!-- TABLE -->

        <div class="assessment-table-container">


            <table id="assessmentTable">


                <thead>

                    <tr>

                        <th>Student</th>

                        <th>SHS Strand</th>

                        <th>Assessment Score</th>

                        <th>Status</th>

                        <th>Completion Date</th>

                        <th>Action</th>

                    </tr>

                </thead>



                <tbody>


                    <?php if (empty($assessments)): ?>

                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: #8a958d;">
                                No assessment records found
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($assessments as $assessment): ?>

                        <?php
                            $fullname = trim($assessment['first_name'] . ' ' .
                                        ($assessment['middle_name'] ? $assessment['middle_name'] . ' ' : '') .
                                        $assessment['last_name']);
                            $is_completed = $assessment['assessment_status'] === 'Completed';
                            $status_class = strtolower($is_completed ? 'completed' : 'pending');
                            $score_display = $is_completed && $assessment['total_score'] !== null
                                ? round($assessment['total_score']) . '%'
                                : 'Pending';
                            $date_display = $assessment['completed_at']
                                ? date('F j, Y', strtotime($assessment['completed_at']))
                                : ($assessment['started_at'] ? date('F j, Y', strtotime($assessment['started_at'])) . ' (started)' : 'Not started');
                        ?>


                        <tr>


                            <td>

                                <div class="assessment-student-info">


                                    <div class="assessment-avatar">
                                        <?= strtoupper(substr($assessment['first_name'], 0, 1)) ?>
                                    </div>



                                    <div>

                                        <h4>
                                            <?= htmlspecialchars($fullname) ?>
                                        </h4>

                                        <p>
                                            <?= htmlspecialchars($assessment['email']) ?>
                                        </p>

                                    </div>


                                </div>

                            </td>



                            <td>

                                <span class="strand">
                                    <?= htmlspecialchars($assessment['strand']) ?>
                                </span>

                            </td>



                            <td>

                                <span class="assessment-score">
                                    <?= htmlspecialchars($score_display) ?>
                                </span>

                            </td>



                            <td>

                                <span class="assessment-status <?= $status_class ?>">
                                    <?= htmlspecialchars($assessment['assessment_status']) ?>
                                </span>

                            </td>



                            <td>
                                <?= htmlspecialchars($date_display) ?>
                            </td>



                            <td>

                                <a
                                    href="<?= BASE_URL ?>admin_students.php?action=view&id=<?= (int)$assessment['student_id'] ?>"
                                    class="assessment-action view-assessment"
                                    title="View Student &amp; Assessment History"
                                >

                                    <i class="fa-solid fa-eye"></i>

                                </a>

                            </td>


                        </tr>


                        <?php endforeach; ?>

                    <?php endif; ?>


                </tbody>


            </table>


        </div>



        <!-- PAGINATION -->

        <div class="assessment-pagination">


            <p>
                Showing
                <?= $total_matching > 0 ? ($offset + 1) : 0 ?>
                to
                <?= min($offset + $per_page, $total_matching) ?>
                of
                <?= number_format($total_matching) ?>
                assessment records
            </p>


            <div>

                <a href="<?= assessmentPageLink(max(1, $page - 1), $search, $status_filter) ?>">
                    <button type="button" <?= $page <= 1 ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                </a>


                <?php
                $window = 2;
                $start_page = max(1, $page - $window);
                $end_page = min($total_pages, $page + $window);
                for ($p = $start_page; $p <= $end_page; $p++):
                ?>
                    <a href="<?= assessmentPageLink($p, $search, $status_filter) ?>">
                        <button type="button" class="<?= $p === $page ? 'current-page' : '' ?>">
                            <?= $p ?>
                        </button>
                    </a>
                <?php endfor; ?>


                <a href="<?= assessmentPageLink(min($total_pages, $page + 1), $search, $status_filter) ?>">
                    <button type="button" <?= $page >= $total_pages ? 'disabled' : '' ?>>
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </a>


            </div>


        </div>


    </div>



    <!-- FOOTER -->

    <div class="admin-footer">

        <p>
            © 2026 AI College Planner | Admin Panel
        </p>

    </div>


</div>

<script>
// Live search — debounced auto-submit, keeps the current status filter
const searchInput = document.getElementById('assessmentSearch');
if (searchInput) {
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            this.form.submit();
        }, 500);
    });
}
</script>


</body>

</html>