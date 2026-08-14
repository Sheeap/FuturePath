<?php
/**
 * ============================================
 * FuturePath - Admin: Add Student (CREATE)
 * Bulacan Polytechnic College
 * ============================================
 */

require_once __DIR__ . '/config/config.php';
requireRole('Administrator');

$errors = [];
$old = [
    'email'            => '',
    'student_number'   => '',
    'first_name'       => '',
    'middle_name'      => '',
    'last_name'        => '',
    'birth_date'       => '',
    'contact_no'       => '',
    'address'          => '',
    'strand'           => '',
    'high_school'      => '',
    'graduation_year'  => '',
    'status'           => 'Active',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($old as $key => $default) {
        $old[$key] = clean($_POST[$key] ?? $default);
    }
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // ===========================
    // VALIDATION
    // ===========================
    if (empty($old['email']) || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }
    if (empty($old['student_number'])) {
        $errors[] = 'Student number is required.';
    }
    if (empty($old['first_name'])) {
        $errors[] = 'First name is required.';
    }
    if (empty($old['last_name'])) {
        $errors[] = 'Last name is required.';
    }
    if (empty($old['birth_date'])) {
        $errors[] = 'Birth date is required.';
    }
    if (empty($old['strand'])) {
        $errors[] = 'SHS strand is required.';
    }
    if (!empty($old['graduation_year']) && !preg_match('/^\d{4}$/', $old['graduation_year'])) {
        $errors[] = 'Graduation year must be a valid 4-digit year.';
    }
    if (empty($password) || strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        try {
            $stmt = $conn->prepare("SELECT user_id FROM Users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $old['email']]);
            if ($stmt->fetch()) {
                $errors[] = 'This email is already registered.';
            }

            $stmt = $conn->prepare("SELECT student_id FROM Student_Profiles WHERE student_number = :sn LIMIT 1");
            $stmt->execute([':sn' => $old['student_number']]);
            if ($stmt->fetch()) {
                $errors[] = 'This student number is already in use.';
            }
        } catch (PDOException $e) {
            error_log("Add student check error: " . $e->getMessage());
            $errors[] = 'Something went wrong while validating your input.';
        }
    }

    // ===========================
    // INSERT
    // ===========================
    if (empty($errors)) {
        try {
            $conn->beginTransaction();

            $stmt = $conn->prepare("SELECT role_id FROM Roles WHERE role_name = 'Student' LIMIT 1");
            $stmt->execute();
            $role = $stmt->fetch();

            if (!$role) {
                throw new Exception('Student role is not configured in the system.');
            }

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO Users (role_id, email, password_hash, status)
                VALUES (:role_id, :email, :password_hash, :status)
            ");
            $stmt->execute([
                ':role_id'       => $role['role_id'],
                ':email'         => $old['email'],
                ':password_hash' => $password_hash,
                ':status'        => $old['status'],
            ]);

            $user_id = $conn->lastInsertId();

            $stmt = $conn->prepare("
                INSERT INTO Student_Profiles (
                    user_id, student_number, first_name, middle_name, last_name,
                    birth_date, contact_no, address, strand, high_school, graduation_year
                ) VALUES (
                    :user_id, :student_number, :first_name, :middle_name, :last_name,
                    :birth_date, :contact_no, :address, :strand, :high_school, :graduation_year
                )
            ");
            $stmt->execute([
                ':user_id'          => $user_id,
                ':student_number'   => $old['student_number'],
                ':first_name'       => $old['first_name'],
                ':middle_name'      => $old['middle_name'] ?: null,
                ':last_name'        => $old['last_name'],
                ':birth_date'       => $old['birth_date'],
                ':contact_no'       => $old['contact_no'] ?: null,
                ':address'          => $old['address'] ?: null,
                ':strand'           => $old['strand'],
                ':high_school'      => $old['high_school'] ?: null,
                ':graduation_year'  => $old['graduation_year'] ?: null,
            ]);

            $fullname = trim($old['first_name'] . ' ' . $old['last_name']);
            logActivity($conn, $_SESSION['user_id'], "Added new student: {$fullname} ({$old['student_number']})");

            $conn->commit();
            setSuccess("Student '{$fullname}' has been added successfully.");
            redirect(BASE_URL . 'admin_students.php');

        } catch (Exception $e) {
            $conn->rollBack();
            error_log("Add student error: " . $e->getMessage());
            $errors[] = 'Failed to add student. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student | AI College Planner Admin</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin_dashboard.css">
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
        <li class="active"><a href="<?= BASE_URL ?>admin_students.php"><i class="fa-solid fa-users"></i> Students</a></li>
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

    <div class="top-header">
        <div>
            <h1>Add Student</h1>
            <p>Create a new student account for FuturePath</p>
        </div>
        <div class="admin-profile">
            <img src="<?= BASE_URL ?>assets/images/admin.png" alt="Admin">
            <div>
                <h4><?= htmlspecialchars($_SESSION['fullname'] ?? 'Admin') ?></h4>
                <span>System Administrator</span>
            </div>
        </div>
    </div>

    <a href="<?= BASE_URL ?>admin_students.php" class="view-back-btn">
        <i class="fa-solid fa-arrow-left"></i> Back to Students
    </a>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" style="flex-direction: column; align-items: flex-start;">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom: 6px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <strong>Please fix the following:</strong>
            </div>
            <ul style="margin: 0 0 0 22px; padding: 0;">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="student-form-card" novalidate>

        <div class="form-section">
            <h3><i class="fa-solid fa-user"></i> Account Information</h3>
            <div class="form-grid">
                <div class="form-field">
                    <label for="email">Email Address <span class="req">*</span></label>
                    <input type="email" id="email" name="email" required
                           value="<?= htmlspecialchars($old['email']) ?>" placeholder="student@example.com">
                </div>
                <div class="form-field">
                    <label for="status">Account Status</label>
                    <select id="status" name="status">
                        <option value="Active" <?= $old['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                        <option value="Inactive" <?= $old['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                        <option value="Pending" <?= $old['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                    </select>
                </div>
                <div class="form-field">
                    <label for="password">Password <span class="req">*</span></label>
                    <input type="password" id="password" name="password" required minlength="8"
                           placeholder="Minimum 8 characters">
                </div>
                <div class="form-field">
                    <label for="confirm_password">Confirm Password <span class="req">*</span></label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="8"
                           placeholder="Re-enter password">
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3><i class="fa-solid fa-id-card"></i> Personal Information</h3>
            <div class="form-grid">
                <div class="form-field">
                    <label for="student_number">Student Number <span class="req">*</span></label>
                    <input type="text" id="student_number" name="student_number" required
                           value="<?= htmlspecialchars($old['student_number']) ?>" placeholder="e.g. 2026-00123">
                </div>
                <div class="form-field">
                    <label for="birth_date">Birth Date <span class="req">*</span></label>
                    <input type="date" id="birth_date" name="birth_date" required
                           value="<?= htmlspecialchars($old['birth_date']) ?>">
                </div>
                <div class="form-field">
                    <label for="first_name">First Name <span class="req">*</span></label>
                    <input type="text" id="first_name" name="first_name" required
                           value="<?= htmlspecialchars($old['first_name']) ?>">
                </div>
                <div class="form-field">
                    <label for="middle_name">Middle Name</label>
                    <input type="text" id="middle_name" name="middle_name"
                           value="<?= htmlspecialchars($old['middle_name']) ?>">
                </div>
                <div class="form-field">
                    <label for="last_name">Last Name <span class="req">*</span></label>
                    <input type="text" id="last_name" name="last_name" required
                           value="<?= htmlspecialchars($old['last_name']) ?>">
                </div>
                <div class="form-field">
                    <label for="contact_no">Contact Number</label>
                    <input type="text" id="contact_no" name="contact_no"
                           value="<?= htmlspecialchars($old['contact_no']) ?>" placeholder="09XXXXXXXXX">
                </div>
                <div class="form-field form-field-full">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="2"><?= htmlspecialchars($old['address']) ?></textarea>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3><i class="fa-solid fa-graduation-cap"></i> Academic Information</h3>
            <div class="form-grid">
                <div class="form-field">
                    <label for="strand">SHS Strand <span class="req">*</span></label>
                    <input type="text" id="strand" name="strand" required
                           value="<?= htmlspecialchars($old['strand']) ?>" placeholder="e.g. STEM, ABM, HUMSS">
                </div>
                <div class="form-field">
                    <label for="high_school">High School</label>
                    <input type="text" id="high_school" name="high_school"
                           value="<?= htmlspecialchars($old['high_school']) ?>">
                </div>
                <div class="form-field">
                    <label for="graduation_year">Graduation Year</label>
                    <input type="text" id="graduation_year" name="graduation_year" maxlength="4"
                           value="<?= htmlspecialchars($old['graduation_year']) ?>" placeholder="e.g. 2026">
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= BASE_URL ?>admin_students.php" class="action-btn action-btn-secondary">
                <i class="fa-solid fa-xmark"></i> Cancel
            </a>
            <button type="submit" class="action-btn action-btn-success">
                <i class="fa-solid fa-floppy-disk"></i> Save Student
            </button>
        </div>
    </form>

    <div class="admin-footer">
        <p>© 2026 AI College Planner | Admin Panel</p>
    </div>
</div>

</body>
</html>