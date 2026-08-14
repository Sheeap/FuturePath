<?php
require_once __DIR__ . '/config/config.php';

/*
|--------------------------------------------------------------------------
| FuturePath - AI Assistant Logs
|--------------------------------------------------------------------------
| Uses the existing:
|   - ai_companion_sessions
|   - ai_chat_history
|
| The page uses PDO because database.php provides a PDO connection.
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
*/

function getTableColumns(PDO $conn, string $table): array
{
    try {
        $stmt = $conn->query("SHOW COLUMNS FROM `" . str_replace('`', '``', $table) . "`");
        $columns = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $columns[] = $row['Field'];
        }

        return $columns;
    } catch (PDOException $e) {
        return [];
    }
}

function findColumn(array $columns, array $possibleNames): ?string
{
    foreach ($possibleNames as $name) {
        foreach ($columns as $column) {
            if (strcasecmp($column, $name) === 0) {
                return $column;
            }
        }
    }

    return null;
}

function safeValue($value, string $default = '—'): string
{
    if ($value === null || $value === '') {
        return $default;
    }

    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatDateValue($value): string
{
    if (!$value) {
        return '—';
    }

    $timestamp = strtotime($value);

    if ($timestamp === false) {
        return safeValue($value);
    }

    return date('F j, Y', $timestamp);
}

function formatTimeValue($value): string
{
    if (!$value) {
        return '—';
    }

    $timestamp = strtotime($value);

    if ($timestamp === false) {
        return '';
    }

    return date('g:i A', $timestamp);
}

/*
|--------------------------------------------------------------------------
| SESSION / ADMIN
|--------------------------------------------------------------------------
*/

$adminName = $_SESSION['admin'] ?? 'Admin';

/*
|--------------------------------------------------------------------------
| CHECK EXISTING TABLES
|--------------------------------------------------------------------------
*/

$sessionColumns = getTableColumns($conn, 'ai_companion_sessions');
$historyColumns = getTableColumns($conn, 'ai_chat_history');
$userColumns = getTableColumns($conn, 'users');
$profileColumns = getTableColumns($conn, 'student_profiles');
$degreeColumns = getTableColumns($conn, 'degree_programs');

/*
|--------------------------------------------------------------------------
| FIND IMPORTANT COLUMNS
|--------------------------------------------------------------------------
*/

/* AI SESSION COLUMNS */

$sessionIdColumn = findColumn($sessionColumns, [
    'id',
    'session_id',
    'companion_session_id'
]);

$sessionStudentColumn = findColumn($sessionColumns, [
    'student_id',
    'user_id',
    'student_profile_id'
]);

$sessionDegreeColumn = findColumn($sessionColumns, [
    'degree_id',
    'degree_program_id',
    'selected_degree_id'
]);

$sessionStartedColumn = findColumn($sessionColumns, [
    'started_at',
    'start_time',
    'created_at',
    'session_start'
]);

$sessionEndedColumn = findColumn($sessionColumns, [
    'ended_at',
    'end_time',
    'updated_at',
    'session_end'
]);

$sessionStatusColumn = findColumn($sessionColumns, [
    'status',
    'session_status'
]);

/* AI CHAT HISTORY COLUMNS */

$historyIdColumn = findColumn($historyColumns, [
    'id',
    'message_id',
    'chat_id',
    'history_id'
]);

$historySessionColumn = findColumn($historyColumns, [
    'session_id',
    'companion_session_id',
    'ai_session_id'
]);

$historyStudentColumn = findColumn($historyColumns, [
    'student_id',
    'user_id'
]);

$historyQuestionColumn = findColumn($historyColumns, [
    'question',
    'student_question',
    'user_message',
    'prompt'
]);

$historyResponseColumn = findColumn($historyColumns, [
    'response',
    'ai_response',
    'assistant_response',
    'ai_message'
]);

$historyMessageColumn = findColumn($historyColumns, [
    'message',
    'content',
    'chat_message'
]);

$historySenderColumn = findColumn($historyColumns, [
    'sender',
    'role',
    'message_type'
]);

$historyCreatedColumn = findColumn($historyColumns, [
    'created_at',
    'sent_at',
    'timestamp',
    'message_time'
]);

/* USERS */

$userIdColumn = findColumn($userColumns, [
    'id',
    'user_id'
]);

$userFirstNameColumn = findColumn($userColumns, [
    'first_name',
    'firstname',
    'given_name'
]);

$userLastNameColumn = findColumn($userColumns, [
    'last_name',
    'lastname',
    'surname',
    'family_name'
]);

$userNameColumn = findColumn($userColumns, [
    'name',
    'full_name',
    'username'
]);

$userEmailColumn = findColumn($userColumns, [
    'email',
    'email_address'
]);

/* STUDENT PROFILES */

$profileIdColumn = findColumn($profileColumns, [
    'id',
    'student_profile_id',
    'profile_id'
]);

$profileUserColumn = findColumn($profileColumns, [
    'user_id',
    'student_id'
]);

$profileFirstNameColumn = findColumn($profileColumns, [
    'first_name',
    'firstname',
    'given_name'
]);

$profileLastNameColumn = findColumn($profileColumns, [
    'last_name',
    'lastname',
    'surname',
    'family_name'
]);

$profileNameColumn = findColumn($profileColumns, [
    'name',
    'full_name'
]);

$profileEmailColumn = findColumn($profileColumns, [
    'email',
    'email_address'
]);

/* DEGREE PROGRAMS */

$degreeIdColumn = findColumn($degreeColumns, [
    'id',
    'degree_id',
    'degree_program_id'
]);

$degreeCodeColumn = findColumn($degreeColumns, [
    'code',
    'degree_code',
    'program_code'
]);

$degreeNameColumn = findColumn($degreeColumns, [
    'name',
    'degree_name',
    'program_name',
    'title'
]);

/*
|--------------------------------------------------------------------------
| BUILD AI LOG QUERY
|--------------------------------------------------------------------------
*/

$logs = [];
$totalInteractions = 0;
$todayInteractions = 0;
$studentsUsingAI = 0;
$databaseError = '';

try {

    /*
    |--------------------------------------------------------------------------
    | We need a usable history table.
    |--------------------------------------------------------------------------
    */

    if (empty($historyColumns)) {
        throw new Exception(
            'The ai_chat_history table could not be found or has no readable columns.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Determine the date column.
    |--------------------------------------------------------------------------
    */

    $dateColumn = $historyCreatedColumn;

    if (!$dateColumn) {
        $dateColumn = $sessionStartedColumn;
    }

    /*
    |--------------------------------------------------------------------------
    | Build student information expressions
    |--------------------------------------------------------------------------
    */

    $studentNameExpression = "'Unknown Student'";
    $studentEmailExpression = "''";

    $joins = [];

    /*
    |--------------------------------------------------------------------------
    | Prefer student_profiles when relationship is available.
    |--------------------------------------------------------------------------
    */

    if (
        $historyStudentColumn &&
        $profileUserColumn &&
        $profileFirstNameColumn &&
        $profileLastNameColumn
    ) {

        $joins[] = "
            LEFT JOIN `student_profiles` sp
                ON sp.`" . $profileUserColumn . "` = h.`" . $historyStudentColumn . "`
        ";

        $studentNameExpression = "
            CONCAT(
                COALESCE(sp.`" . $profileFirstNameColumn . "`, ''),
                ' ',
                COALESCE(sp.`" . $profileLastNameColumn . "`, '')
            )
        ";

        if ($profileEmailColumn) {
            $studentEmailExpression = "
                COALESCE(sp.`" . $profileEmailColumn . "`, '')
            ";
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Otherwise try users table.
    |--------------------------------------------------------------------------
    */

    elseif (
        $historyStudentColumn &&
        $userIdColumn &&
        $userFirstNameColumn &&
        $userLastNameColumn
    ) {

        $joins[] = "
            LEFT JOIN `users` u
                ON u.`" . $userIdColumn . "` = h.`" . $historyStudentColumn . "`
        ";

        $studentNameExpression = "
            CONCAT(
                COALESCE(u.`" . $userFirstNameColumn . "`, ''),
                ' ',
                COALESCE(u.`" . $userLastNameColumn . "`, '')
            )
        ";

        if ($userEmailColumn) {
            $studentEmailExpression = "
                COALESCE(u.`" . $userEmailColumn . "`, '')
            ";
        }
    }

    /*
    |--------------------------------------------------------------------------
    | If users has a single name column.
    |--------------------------------------------------------------------------
    */

    elseif (
        $historyStudentColumn &&
        $userIdColumn &&
        $userNameColumn
    ) {

        $joins[] = "
            LEFT JOIN `users` u
                ON u.`" . $userIdColumn . "` = h.`" . $historyStudentColumn . "`
        ";

        $studentNameExpression = "
            COALESCE(u.`" . $userNameColumn . "`, 'Unknown Student')
        ";

        if ($userEmailColumn) {
            $studentEmailExpression = "
                COALESCE(u.`" . $userEmailColumn . "`, '')
            ";
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Degree information
    |--------------------------------------------------------------------------
    */

    $degreeCodeExpression = "''";
    $degreeNameExpression = "''";

    if (
        $sessionDegreeColumn &&
        $degreeIdColumn &&
        $degreeCodeColumn &&
        $degreeNameColumn &&
        $sessionIdColumn &&
        $historySessionColumn
    ) {

        $joins[] = "
            LEFT JOIN `ai_companion_sessions` s
                ON s.`" . $sessionIdColumn . "` = h.`" . $historySessionColumn . "`
            LEFT JOIN `degree_programs` d
                ON d.`" . $degreeIdColumn . "` = s.`" . $sessionDegreeColumn . "`
        ";

        $degreeCodeExpression = "
            COALESCE(d.`" . $degreeCodeColumn . "`, '')
        ";

        $degreeNameExpression = "
            COALESCE(d.`" . $degreeNameColumn . "`, '')
        ";
    }

    /*
    |--------------------------------------------------------------------------
    | Question / Response
    |--------------------------------------------------------------------------
    */

    $questionExpression = "''";
    $responseExpression = "''";

    /*
    | If the history table directly stores question and response.
    */

    if ($historyQuestionColumn) {
        $questionExpression = "
            COALESCE(h.`" . $historyQuestionColumn . "`, '')
        ";
    }

    if ($historyResponseColumn) {
        $responseExpression = "
            COALESCE(h.`" . $historyResponseColumn . "`, '')
        ";
    }

    /*
    |--------------------------------------------------------------------------
    | If the table uses message + sender instead.
    |--------------------------------------------------------------------------
    */

    if (
        $historyMessageColumn &&
        $historySenderColumn &&
        !$historyQuestionColumn &&
        !$historyResponseColumn
    ) {

        $questionExpression = "
            CASE
                WHEN LOWER(h.`" . $historySenderColumn . "`) IN
                    ('student', 'user')
                THEN h.`" . $historyMessageColumn . "`
                ELSE ''
            END
        ";

        $responseExpression = "
            CASE
                WHEN LOWER(h.`" . $historySenderColumn . "`) IN
                    ('ai', 'assistant', 'bot')
                THEN h.`" . $historyMessageColumn . "`
                ELSE ''
            END
        ";
    }

    /*
    |--------------------------------------------------------------------------
    | Date expression
    |--------------------------------------------------------------------------
    */

    $dateExpression = "NULL";

    if ($historyCreatedColumn) {
        $dateExpression = "h.`" . $historyCreatedColumn . "`";
    }

    /*
    |--------------------------------------------------------------------------
    | Remove duplicate joins.
    |--------------------------------------------------------------------------
    */

    $joins = array_values(array_unique($joins));

    /*
    |--------------------------------------------------------------------------
    | Build query
    |--------------------------------------------------------------------------
    */

    $sql = "
        SELECT
            " . ($historyIdColumn
                ? "h.`" . $historyIdColumn . "`"
                : "0"
            ) . " AS log_id,

            " . $studentNameExpression . " AS student_name,

            " . $studentEmailExpression . " AS student_email,

            " . $questionExpression . " AS question,

            " . $responseExpression . " AS response,

            " . $dateExpression . " AS activity_date,

            " . $degreeCodeExpression . " AS degree_code,

            " . $degreeNameExpression . " AS degree_name

        FROM `ai_chat_history` h

        " . implode("\n", $joins) . "

        ORDER BY
            " . ($dateExpression !== "NULL"
                ? $dateExpression . " DESC"
                : "h.`" . ($historyIdColumn ?: $historySessionColumn ?: $historyMessageColumn) . "` DESC"
            ) . "

        LIMIT 100
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /*
    |--------------------------------------------------------------------------
    | Statistics
    |--------------------------------------------------------------------------
    */

    $totalInteractions = count($logs);

    $today = date('Y-m-d');

    $studentIds = [];

    foreach ($logs as $log) {

        if (!empty($log['activity_date'])) {

            $logDate = date('Y-m-d', strtotime($log['activity_date']));

            if ($logDate === $today) {
                $todayInteractions++;
            }
        }

        if (!empty($log['student_email'])) {
            $studentIds[] = $log['student_email'];
        } elseif (!empty($log['student_name'])) {
            $studentIds[] = $log['student_name'];
        }
    }

    $studentsUsingAI = count(array_unique($studentIds));

} catch (Throwable $e) {

    $databaseError = $e->getMessage();

    $logs = [];
}

/*
|--------------------------------------------------------------------------
| Display helpers
|--------------------------------------------------------------------------
*/

function getStudentInitial(string $name): string
{
    $name = trim($name);

    if ($name === '') {
        return '?';
    }

    return strtoupper(substr($name, 0, 1));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AI Assistant Logs | FuturePath</title>

    <link rel="stylesheet" href="assets/css/ai_logs.css">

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

<aside class="sidebar">

    <div>

        <div class="logo-area">
            <img src="assets/images/bpclogo.png" alt="BPC Logo">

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

            <li>
                <a href="admin_recommendation.php">
                    <i class="fa-solid fa-graduation-cap"></i>
                    Degree Recommendations
                </a>
            </li>

            <li class="active">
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

</aside>


<!-- MAIN CONTENT -->

<main class="main-content">

    <!-- HEADER -->

    <div class="top-header">

        <div>
            <h1>AI Assistant Logs</h1>

            <p>
                Monitor student interactions with the Curriculum-Aware AI Academic Companion
            </p>
        </div>

        <div class="admin-profile">

            <img src="assets/admin.png" alt="Admin">

            <div>

                <h4>
                    <?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?>
                </h4>

                <span>
                    System Administrator
                </span>

            </div>

        </div>

    </div>


    <?php if ($databaseError): ?>

        <div class="database-error">

            <i class="fa-solid fa-triangle-exclamation"></i>

            <div>
                <strong>Database Query Error</strong>

                <p>
                    <?= htmlspecialchars($databaseError, ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>

        </div>

    <?php endif; ?>


    <!-- OVERVIEW -->

    <div class="logs-overview">

        <div class="logs-stat-card">

            <div class="logs-icon-box">
                <i class="fa-solid fa-comments"></i>
            </div>

            <div>

                <h3>
                    <?= number_format($totalInteractions) ?>
                </h3>

                <p>
                    AI Interactions
                </p>

            </div>

        </div>


        <div class="logs-stat-card">

            <div class="logs-icon-box today-icon">
                <i class="fa-solid fa-calendar-day"></i>
            </div>

            <div>

                <h3>
                    <?= number_format($todayInteractions) ?>
                </h3>

                <p>
                    Interactions Today
                </p>

            </div>

        </div>


        <div class="logs-stat-card">

            <div class="logs-icon-box student-icon">
                <i class="fa-solid fa-user-group"></i>
            </div>

            <div>

                <h3>
                    <?= number_format($studentsUsingAI) ?>
                </h3>

                <p>
                    Students Using AI
                </p>

            </div>

        </div>

    </div>


    <!-- LOGS SECTION -->

    <section class="logs-section">

        <div class="logs-section-header">

            <div>

                <h2>
                    Recent AI Interactions
                </h2>

                <p>
                    Review questions and responses generated through the AI Academic Companion
                </p>

            </div>

        </div>


        <!-- SEARCH / FILTER -->

        <div class="logs-tools">

            <div class="logs-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="logSearch"
                    placeholder="Search student or question..."
                >

            </div>


            <select id="dateFilter">

                <option value="all">
                    All Activity
                </option>

                <option value="today">
                    Today
                </option>

                <option value="week">
                    This Week
                </option>

                <option value="month">
                    This Month
                </option>

            </select>

        </div>


        <!-- TABLE -->

        <div class="logs-table-container">

            <table id="logsTable">

                <thead>

                    <tr>

                        <th>Student</th>

                        <th>Question</th>

                        <th>AI Response</th>

                        <th>Date & Time</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php if (empty($logs)): ?>

                    <tr class="empty-row">

                        <td colspan="6">

                            <div class="empty-state">

                                <i class="fa-solid fa-robot"></i>

                                <h3>
                                    No AI interactions found
                                </h3>

                                <p>
                                    AI Companion conversations will appear here once students use the system.
                                </p>

                            </div>

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($logs as $log): ?>

                        <?php

                        $studentName = trim($log['student_name'] ?? '');

                        if ($studentName === '') {
                            $studentName = 'Unknown Student';
                        }

                        $studentEmail = trim($log['student_email'] ?? '');

                        $question = trim($log['question'] ?? '');
                        $response = trim($log['response'] ?? '');

                        $activityDate = $log['activity_date'] ?? null;

                        ?>

                        <tr data-date="<?= htmlspecialchars($activityDate ?? '', ENT_QUOTES, 'UTF-8') ?>">

                            <!-- STUDENT -->

                            <td>

                                <div class="log-student-info">

                                    <div class="log-avatar">

                                        <?= htmlspecialchars(
                                            getStudentInitial($studentName),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>

                                    </div>

                                    <div>

                                        <h4>
                                            <?= safeValue($studentName, 'Unknown Student') ?>
                                        </h4>

                                        <p>
                                            <?= safeValue($studentEmail, 'No email available') ?>
                                        </p>

                                    </div>

                                </div>

                            </td>


                            <!-- QUESTION -->

                            <td>

                                <div class="question-text">

                                    <?= safeValue($question, 'No question recorded') ?>

                                </div>

                            </td>


                            <!-- RESPONSE -->

                            <td>

                                <div class="response-text">

                                    <?= safeValue($response, 'No AI response recorded') ?>

                                </div>

                            </td>


                            <!-- DATE -->

                            <td>

                                <div class="date-time">

                                    <strong>
                                        <?= formatDateValue($activityDate) ?>
                                    </strong>

                                    <span>
                                        <?= formatTimeValue($activityDate) ?>
                                    </span>

                                </div>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <span class="log-status completed">
                                    Completed
                                </span>

                            </td>


                            <!-- ACTION -->

                            <td>

                                <button
                                    type="button"
                                    class="log-action view-log"
                                    title="View Full Conversation"
                                    data-log-id="<?= htmlspecialchars(
                                        $log['log_id'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>"
                                >

                                    <i class="fa-solid fa-eye"></i>

                                </button>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->

        <div class="logs-pagination">

            <p id="paginationText">
                Showing
                <strong><?= count($logs) ?></strong>
                AI interactions
            </p>

            <div>

                <button type="button" disabled>
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <button
                    type="button"
                    class="current-page"
                >
                    1
                </button>

                <button type="button" disabled>
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

            </div>

        </div>

    </section>


    <!-- FOOTER -->

    <footer class="admin-footer">

        <p>
            © 2026 FuturePath | Bulacan Polytechnic College
        </p>

    </footer>

</main>


<script>

/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

const searchInput = document.getElementById("logSearch");
const dateFilter = document.getElementById("dateFilter");
const tableRows = document.querySelectorAll("#logsTable tbody tr:not(.empty-row)");

function filterLogs() {

    const searchValue = searchInput.value.toLowerCase().trim();
    const filterValue = dateFilter.value;

    const now = new Date();

    let visibleCount = 0;

    tableRows.forEach(function(row) {

        const rowText = row.textContent.toLowerCase();

        const rowDateValue = row.getAttribute("data-date");

        let matchesSearch = rowText.includes(searchValue);
        let matchesDate = true;

        if (rowDateValue && filterValue !== "all") {

            const rowDate = new Date(
                rowDateValue.replace(" ", "T")
            );

            if (!isNaN(rowDate.getTime())) {

                if (filterValue === "today") {

                    matchesDate =
                        rowDate.toDateString() === now.toDateString();

                }

                else if (filterValue === "week") {

                    const weekAgo = new Date(now);

                    weekAgo.setDate(now.getDate() - 7);

                    matchesDate =
                        rowDate >= weekAgo && rowDate <= now;

                }

                else if (filterValue === "month") {

                    matchesDate =
                        rowDate.getMonth() === now.getMonth() &&
                        rowDate.getFullYear() === now.getFullYear();

                }

            }

        }

        if (matchesSearch && matchesDate) {

            row.style.display = "";

            visibleCount++;

        } else {

            row.style.display = "none";

        }

    });

    const paginationText =
        document.getElementById("paginationText");

    paginationText.innerHTML =
        "Showing <strong>" +
        visibleCount +
        "</strong> AI interactions";
}


/*
|--------------------------------------------------------------------------
| SEARCH EVENTS
|--------------------------------------------------------------------------
*/

searchInput.addEventListener(
    "input",
    filterLogs
);

dateFilter.addEventListener(
    "change",
    filterLogs
);


/*
|--------------------------------------------------------------------------
| VIEW LOG
|--------------------------------------------------------------------------
*/

document.querySelectorAll(".view-log").forEach(function(button) {

    button.addEventListener("click", function() {

        const logId =
            this.getAttribute("data-log-id");

        if (!logId) {

            alert("Conversation ID is not available.");

            return;
        }

        /*
         * Full conversation viewer can be connected
         * after the exact ai_chat_history structure
         * is confirmed.
         */

        alert(
            "Conversation ID: " +
            logId +
            "\n\nFull conversation viewer will be connected next."
        );

    });

});

</script>

</body>
</html>