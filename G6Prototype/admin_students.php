<?php
/**
 * ============================================
 * FuturePath - Admin Students Management
 * WITH CREATE + VIEW + EDIT + DELETE FUNCTIONS
 * Bulacan Polytechnic College
 * ============================================
 */

require_once __DIR__ . '/config/config.php';
requireRole('Administrator');

// ===========================
// HANDLE ACTIONS
// ===========================
$action = $_GET['action'] ?? '';
$student_id = (int)($_GET['id'] ?? 0);

// ===========================
// HANDLE DELETE
// ===========================
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST' && $student_id > 0) {
    try {
        $conn->beginTransaction();
        
        $stmt = $conn->prepare("
            SELECT sp.user_id, sp.first_name, sp.last_name, sp.student_number, u.email
            FROM Student_Profiles sp
            INNER JOIN Users u ON sp.user_id = u.user_id
            WHERE sp.student_id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $student_id]);
        $student_to_delete = $stmt->fetch();
        
        if ($student_to_delete) {
            $fullname = trim($student_to_delete['first_name'] . ' ' . $student_to_delete['last_name']);
            logActivity($conn, $_SESSION['user_id'], "Deleted student: {$fullname} ({$student_to_delete['student_number']})");
            
            $stmt = $conn->prepare("DELETE FROM Users WHERE user_id = :uid");
            $stmt->execute([':uid' => $student_to_delete['user_id']]);
            
            $conn->commit();
            setSuccess("Student '{$fullname}' has been deleted successfully.");
        } else {
            $conn->rollBack();
            setError('Student not found.');
        }
    } catch (PDOException $e) {
        $conn->rollBack();
        error_log("Delete student error: " . $e->getMessage());
        setError('Failed to delete student.');
    }
    
    redirect(BASE_URL . 'admin_students.php');
}

// ===========================
// HANDLE VIEW
// ===========================
$viewing_student = null;
$view_assessments = [];

if ($action === 'view' && $student_id > 0) {
    try {
        $stmt = $conn->prepare("
            SELECT sp.*, u.email, u.status as user_status, u.last_login, u.created_at as user_created_at
            FROM Student_Profiles sp
            INNER JOIN Users u ON sp.user_id = u.user_id
            WHERE sp.student_id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $student_id]);
        $viewing_student = $stmt->fetch();
        
        if ($viewing_student) {
            $stmt = $conn->prepare("SELECT * FROM Student_Assessments WHERE student_id = :id ORDER BY created_at DESC");
            $stmt->execute([':id' => $student_id]);
            $view_assessments = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        setError('Failed to load student details.');
    }
}

// ===========================
// HANDLE FILTERS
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
                        OR sp.student_number LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

if (!empty($status_filter) && $status_filter !== 'all') {
    if ($status_filter === 'completed') {
        $where_clauses[] = "EXISTS (
            SELECT 1 FROM Student_Assessments sa 
            WHERE sa.student_id = sp.student_id 
            AND sa.assessment_status = 'Completed'
        )";
    } elseif ($status_filter === 'pending') {
        $where_clauses[] = "(NOT EXISTS (
            SELECT 1 FROM Student_Assessments sa 
            WHERE sa.student_id = sp.student_id 
            AND sa.assessment_status = 'Completed'
        ) OR NOT EXISTS (
            SELECT 1 FROM Student_Assessments sa 
            WHERE sa.student_id = sp.student_id
        ))";
    }
}

$where_sql = !empty($where_clauses) ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

try {
    // Statistics
    $stats_query = "SELECT 
        COUNT(DISTINCT sp.student_id) as total_students,
        COUNT(DISTINCT CASE WHEN sa.assessment_status = 'Completed' THEN sp.student_id END) as completed,
        COUNT(DISTINCT CASE WHEN sa.assessment_status != 'Completed' OR sa.assessment_status IS NULL THEN sp.student_id END) as pending
    FROM Student_Profiles sp
    INNER JOIN Users u ON sp.user_id = u.user_id
    LEFT JOIN Student_Assessments sa ON sp.student_id = sa.student_id";
    
    $stats_stmt = $conn->query($stats_query);
    $stats = $stats_stmt->fetch();
    
    $total_students = (int)($stats['total_students'] ?? 0);
    $completed_count = (int)($stats['completed'] ?? 0);
    $pending_count = (int)($stats['pending'] ?? 0);
    
    // Students list
    $students_query = "SELECT 
        sp.student_id,
        sp.student_number,
        sp.first_name,
        sp.middle_name,
        sp.last_name,
        sp.strand,
        sp.graduation_year,
        sp.created_at,
        u.email,
        u.status as user_status,
        u.last_login,
        (SELECT sa.assessment_status 
         FROM Student_Assessments sa 
         WHERE sa.student_id = sp.student_id 
         ORDER BY sa.created_at DESC LIMIT 1) as assessment_status,
        (SELECT sa.completed_at 
         FROM Student_Assessments sa 
         WHERE sa.student_id = sp.student_id 
         ORDER BY sa.created_at DESC LIMIT 1) as assessment_date
    FROM Student_Profiles sp
    INNER JOIN Users u ON sp.user_id = u.user_id
    $where_sql
    ORDER BY sp.created_at DESC";
    
    $stmt = $conn->prepare($students_query);
    $stmt->execute($params);
    $students = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Admin students error: " . $e->getMessage());
    $students = [];
    $total_students = $completed_count = $pending_count = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students | AI College Planner Admin</title>
    
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin1.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/students.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/student_form.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo-area">
        <img src="<?= BASE_URL ?>assets/images/bpclogo.png" alt="BPC Logo">
        <h2>AI College<br>Planner Admin</h2>
    </div>
    <ul class="menu">
        <li><a href="<?= BASE_URL ?>admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
        <li class="<?= !$viewing_student ? 'active' : '' ?>"><a href="<?= BASE_URL ?>admin_students.php"><i class="fa-solid fa-users"></i> Students</a></li>
        <li><a href="<?= BASE_URL ?>admin_assessments.php"><i class="fa-solid fa-file-circle-check"></i> Assessment Results</a></li>
        <li><a href="<?= BASE_URL ?>admin_recommendation.php"><i class="fa-solid fa-graduation-cap"></i> Degree Recommendations</a></li>
        <li><a href="<?= BASE_URL ?>ai_logs.php"><i class="fa-solid fa-robot"></i> AI Assistant Logs</a></li>
        <li><a href="<?= BASE_URL ?>admin_reports.php"><i class="fa-solid fa-chart-column"></i> Reports</a></li>
        <li><a href="<?= BASE_URL ?>admin_settings.php"><i class="fa-solid fa-gear"></i> System Settings</a></li>
    </ul>
    <div class="logout">
        <a href="<?= BASE_URL ?>logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <?php if ($viewing_student): ?>
        <!-- ==================== VIEW STUDENT ==================== -->
        <?php
        $fullname = trim($viewing_student['first_name'] . ' ' . 
                         ($viewing_student['middle_name'] ? $viewing_student['middle_name'] . ' ' : '') . 
                         $viewing_student['last_name']);
        $initials = strtoupper(substr($viewing_student['first_name'], 0, 1) . substr($viewing_student['last_name'], 0, 1));
        ?>

        <div class="top-header">
            <div>
                <h1>Student Details</h1>
                <p>Viewing: <?= htmlspecialchars($fullname) ?></p>
            </div>
            <div class="admin-profile">
                <img src="<?= BASE_URL ?>assets/images/admin.png" alt="Admin">
                <div>
                    <h4><?= htmlspecialchars($_SESSION['fullname'] ?? 'Admin') ?></h4>
                    <span>System Administrator</span>
                </div>
            </div>
        </div>

        <?= showAlert() ?>

        <a href="<?= BASE_URL ?>admin_students.php" class="view-back-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to Students
        </a>

        <!-- Profile Card -->
        <div class="view-profile-card">
            <div class="view-avatar"><?= htmlspecialchars($initials) ?></div>
            <div class="view-info">
                <h2><?= htmlspecialchars($fullname) ?></h2>
                <p class="email"><?= htmlspecialchars($viewing_student['email']) ?></p>
                <div class="badges">
                    <span class="badge badge-strand"><?= htmlspecialchars($viewing_student['strand']) ?></span>
                    <span class="badge badge-number"><?= htmlspecialchars($viewing_student['student_number']) ?></span>
                </div>
            </div>
        </div>

        <!-- Personal Information -->
        <div class="info-section">
            <h3><i class="fa-solid fa-user"></i> Personal Information</h3>
            <div class="info-grid">
                <div><strong>First Name:</strong> <?= htmlspecialchars($viewing_student['first_name']) ?></div>
                <div><strong>Middle Name:</strong> <?= htmlspecialchars($viewing_student['middle_name'] ?? 'N/A') ?></div>
                <div><strong>Last Name:</strong> <?= htmlspecialchars($viewing_student['last_name']) ?></div>
                <div><strong>Birth Date:</strong> <?= formatDate($viewing_student['birth_date']) ?></div>
                <div><strong>Contact:</strong> <?= htmlspecialchars($viewing_student['contact_no'] ?? 'N/A') ?></div>
                <div><strong>Address:</strong> <?= htmlspecialchars($viewing_student['address'] ?? 'N/A') ?></div>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="info-section">
            <h3><i class="fa-solid fa-graduation-cap"></i> Academic Information</h3>
            <div class="info-grid">
                <div><strong>SHS Strand:</strong> <?= htmlspecialchars($viewing_student['strand']) ?></div>
                <div><strong>High School:</strong> <?= htmlspecialchars($viewing_student['high_school'] ?? 'N/A') ?></div>
                <div><strong>Graduation Year:</strong> <?= htmlspecialchars($viewing_student['graduation_year'] ?? 'N/A') ?></div>
                <div><strong>Account Created:</strong> <?= formatDateTime($viewing_student['user_created_at']) ?></div>
                <div><strong>Last Login:</strong> <?= $viewing_student['last_login'] ? formatDateTime($viewing_student['last_login']) : 'Never' ?></div>
                <div><strong>Account Status:</strong> <?= htmlspecialchars($viewing_student['user_status']) ?></div>
            </div>
        </div>

        <!-- Assessment History -->
        <div class="info-section">
            <h3><i class="fa-solid fa-file-circle-check"></i> Assessment History (<?= count($view_assessments) ?>)</h3>
            <?php if (empty($view_assessments)): ?>
                <p class="empty-msg">No assessments taken yet.</p>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Score</th>
                            <th>Started</th>
                            <th>Completed</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($view_assessments as $a): ?>
                        <tr>
                            <td><?= htmlspecialchars($a['assessment_status']) ?></td>
                            <td><?= $a['total_score'] ? round($a['total_score']) . '%' : 'N/A' ?></td>
                            <td><?= formatDateTime($a['started_at']) ?></td>
                            <td><?= formatDateTime($a['completed_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="action-buttons">
            <a href="<?= BASE_URL ?>admin_students.php" class="action-btn action-btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
            <a href="<?= BASE_URL ?>edit_student.php?id=<?= (int)$viewing_student['student_id'] ?>" class="action-btn action-btn-warning">
                <i class="fa-solid fa-pen-to-square"></i> Edit Student
            </a>
            <a href="javascript:void(0)" 
               class="action-btn action-btn-danger" 
               onclick="confirmDelete(<?= (int)$viewing_student['student_id'] ?>, '<?= htmlspecialchars(addslashes($fullname)) ?>')">
                <i class="fa-solid fa-trash"></i> Delete Student
            </a>
        </div>

    <?php else: ?>
        <!-- ==================== STUDENT LIST ==================== -->
        <div class="top-header">
            <div>
                <h1>Students</h1>
                <p>Manage and monitor registered student accounts</p>
            </div>
            <div class="admin-profile">
                <img src="<?= BASE_URL ?>assets/images/admin.png" alt="Admin">
                <div>
                    <h4><?= htmlspecialchars($_SESSION['fullname'] ?? 'Admin') ?></h4>
                    <span>System Administrator</span>
                </div>
            </div>
        </div>

        <?= showAlert() ?>

        <!-- Statistics -->
        <div class="student-overview">
            <div class="student-stat-card">
                <div class="student-icon-box"><i class="fa-solid fa-users"></i></div>
                <div><h3><?= number_format($total_students) ?></h3><p>Total Students</p></div>
            </div>
            <div class="student-stat-card">
                <div class="student-icon-box"><i class="fa-solid fa-circle-check"></i></div>
                <div><h3><?= number_format($completed_count) ?></h3><p>Completed Assessments</p></div>
            </div>
            <div class="student-stat-card">
                <div class="student-icon-box pending-icon"><i class="fa-solid fa-clock"></i></div>
                <div><h3><?= number_format($pending_count) ?></h3><p>Pending Assessments</p></div>
            </div>
        </div>

        <!-- Student List Section -->
        <div class="students-section">
            <div class="students-section-header" style="display:flex; align-items:flex-start; justify-content:space-between; gap: 15px; flex-wrap: wrap;">
                <div>
                    <h2>Registered Students</h2>
                    <p>View and manage student information</p>
                </div>
                <a href="<?= BASE_URL ?>add_student.php" class="add-student-btn">
                    <i class="fa-solid fa-user-plus"></i> Add Student
                </a>
            </div>

            <form method="GET" action="" class="students-tools">
                <div class="student-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="studentSearch" name="search"
                           placeholder="Search by name, email, or student number..."
                           value="<?= htmlspecialchars($search) ?>">
                </div>
                <select id="statusFilter" name="status" onchange="this.form.submit()">
                    <option value="all" <?= $status_filter === '' || $status_filter === 'all' ? 'selected' : '' ?>>All Status</option>
                    <option value="completed" <?= $status_filter === 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Pending</option>
                </select>
            </form>

            <div class="students-table-container">
                <table id="studentTable">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Student Number</th>
                            <th>Strand</th>
                            <th>Status</th>
                            <th>Registered</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr><td colspan="6" style="text-align: center; padding: 30px; color: #8a958d;">No students found</td></tr>
                        <?php else: ?>
                            <?php foreach ($students as $student): ?>
                                <?php
                                    $sname = trim($student['first_name'] . ' ' . 
                                                  ($student['middle_name'] ? $student['middle_name'] . ' ' : '') . 
                                                  $student['last_name']);
                                    $sinitials = strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1));
                                    $sstatus = $student['assessment_status'] ?? 'Not Started';
                                    $sstatus_class = strtolower($sstatus === 'Completed' ? 'completed' : 'pending');
                                ?>
                                <tr>
                                    <td>
                                        <div class="student-info">
                                            <div class="student-avatar"><?= htmlspecialchars($sinitials) ?></div>
                                            <div>
                                                <h4><?= htmlspecialchars($sname) ?></h4>
                                                <p><?= htmlspecialchars($student['email']) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="student-number"><?= htmlspecialchars($student['student_number']) ?></span></td>
                                    <td><span class="strand"><?= htmlspecialchars($student['strand']) ?></span></td>
                                    <td><span class="assessment-status <?= $sstatus_class ?>"><?= htmlspecialchars($sstatus) ?></span></td>
                                    <td><?= formatDate($student['created_at']) ?></td>
                                    <td>
                                        <a href="?action=view&id=<?= (int)$student['student_id'] ?>" 
                                           class="student-action view-student" title="View Student">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>edit_student.php?id=<?= (int)$student['student_id'] ?>" 
                                           class="student-action edit-student" title="Edit Student">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="javascript:void(0)" 
                                           class="student-action delete-student" 
                                           title="Delete Student"
                                           onclick="confirmDelete(<?= (int)$student['student_id'] ?>, '<?= htmlspecialchars(addslashes($sname)) ?>')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="student-pagination">
                <p>Showing <?= count($students) ?> of <?= number_format($total_students) ?> students</p>
            </div>
        </div>
    <?php endif; ?>

    <div class="admin-footer">
        <p>© 2026 AI College Planner | Admin Panel</p>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 16px; padding: 30px; max-width: 420px; width: 90%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="width: 70px; height: 70px; border-radius: 50%; background: #fef2f2; color: #dc3545; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 18px;">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 style="color: #1f3324; font-size: 20px; font-weight: 700; margin-bottom: 10px;">Delete Student?</h3>
        <p style="color: #59665d; font-size: 14px; margin-bottom: 8px;">Are you sure you want to delete <strong id="deleteStudentName"></strong>?</p>
        <p style="color: #c84949; font-size: 12.5px; background: #fef2f2; padding: 10px 14px; border-radius: 8px; margin-top: 12px; border: 1px solid #fecaca;">
            This action cannot be undone.
        </p>
        <div style="display: flex; gap: 10px; margin-top: 22px;">
            <button type="button" onclick="closeDeleteModal()" 
                    style="flex: 1; padding: 11px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; background: #e5e7eb; color: #38453c;">
                Cancel
            </button>
            <button type="button" id="confirmDeleteBtn" 
                    style="flex: 1; padding: 11px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; border: none; cursor: pointer; background: #dc3545; color: #fff;">
                Yes, Delete
            </button>
        </div>
    </div>
</div>

<script>
let deleteStudentId = null;

function confirmDelete(studentId, studentName) {
    deleteStudentId = studentId;
    document.getElementById('deleteStudentName').textContent = studentName;
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
    deleteStudentId = null;
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (deleteStudentId) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= BASE_URL ?>admin_students.php?action=delete&id=' + deleteStudentId;
        document.body.appendChild(form);
        form.submit();
    }
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDeleteModal();
});

// Live search
const searchInput = document.getElementById('studentSearch');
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