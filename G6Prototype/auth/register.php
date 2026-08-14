<?php
/**
 * ============================================
 * FuturePath - Student Registration
 * Bulacan Polytechnic College
 * 
 * Only Students can self-register.
 * Counselors and Admins are added by Administrators.
 * ============================================
 */

// Load config (session, DB, functions)
require_once __DIR__ . '/../config/config.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    redirectByRole($_SESSION['role_name']);
}

// Initialize variables
$form_data = [
    'first_name'   => '',
    'middle_name'  => '',
    'last_name'    => '',
    'email'        => '',
    'contact_no'   => '',
    'address'      => '',
    'strand'       => '',
    'high_school'  => '',
    'graduation_year' => '',
    'birth_date'   => ''
];
$error = '';
$success = '';

// Available SHS strands
$strands = [
    'STEM', 'ABM', 'HUMSS', 'GAS', 
    'TVL-ICT', 'TVL-HE', 'TVL-IA', 'TVL-EIM',
    'Sports Track', 'Arts and Design Track'
];

// ===========================
// PROCESS REGISTRATION
// ===========================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize inputs
    $form_data['first_name']   = clean($_POST['first_name'] ?? '');
    $form_data['middle_name']  = clean($_POST['middle_name'] ?? '');
    $form_data['last_name']    = clean($_POST['last_name'] ?? '');
    $form_data['email']        = clean($_POST['email'] ?? '');
    $password                  = $_POST['password'] ?? '';
    $confirm_password          = $_POST['confirm_password'] ?? '';
    $form_data['contact_no']   = clean($_POST['contact_no'] ?? '');
    $form_data['address']      = clean($_POST['address'] ?? '');
    $form_data['strand']       = clean($_POST['strand'] ?? '');
    $form_data['high_school']  = clean($_POST['high_school'] ?? '');
    $form_data['graduation_year'] = clean($_POST['graduation_year'] ?? '');
    $form_data['birth_date']   = clean($_POST['birth_date'] ?? '');
    
    // ===========================
    // VALIDATION
    // ===========================
    if (empty($form_data['first_name']) || empty($form_data['last_name'])) {
        $error = 'First name and last name are required.';
    } elseif (empty($form_data['email']) || !isValidEmail($form_data['email'])) {
        $error = 'Please enter a valid email address.';
    } elseif (empty($password) || !isValidPassword($password)) {
        $error = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (empty($form_data['birth_date'])) {
        $error = 'Please enter your birth date.';
    } elseif (empty($form_data['strand'])) {
        $error = 'Please select your SHS strand.';
    } elseif (empty($form_data['graduation_year']) || $form_data['graduation_year'] < 2000 || $form_data['graduation_year'] > date('Y') + 1) {
        $error = 'Please enter a valid graduation year.';
    } else {
        try {
            // Check if email already exists
            $stmt = $conn->prepare("SELECT user_id FROM Users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $form_data['email']]);
            
            if ($stmt->fetch()) {
                $error = 'This email is already registered. Please use another email or login.';
            } else {
                // ===========================
                // BEGIN TRANSACTION
                // ===========================
                $conn->beginTransaction();
                
                try {
                    // Step 1: Get Student role ID
                    $stmt = $conn->prepare("SELECT role_id FROM Roles WHERE role_name = 'Student' LIMIT 1");
                    $stmt->execute();
                    $role = $stmt->fetch();
                    
                    if (!$role) {
                        throw new Exception('Student role not found. Please contact administrator.');
                    }
                    $student_role_id = $role['role_id'];
                    
                    // Step 2: Insert into Users
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO Users (role_id, email, password_hash, status) 
                                            VALUES (:role_id, :email, :password, 'Active')");
                    $stmt->execute([
                        ':role_id'  => $student_role_id,
                        ':email'    => $form_data['email'],
                        ':password' => $hashed_password
                    ]);
                    $user_id = $conn->lastInsertId();
                    
                    // Step 3: Generate unique student number
                    $student_number = generateStudentNumber($form_data['graduation_year']);
                    
                    // Ensure unique student number
                    $check_num = $conn->prepare("SELECT student_id FROM Student_Profiles WHERE student_number = :num");
                    $check_num->execute([':num' => $student_number]);
                    while ($check_num->fetch()) {
                        $student_number = generateStudentNumber($form_data['graduation_year']);
                        $check_num->execute([':num' => $student_number]);
                    }
                    
                    // Step 4: Insert into Student_Profiles
                    $stmt = $conn->prepare("INSERT INTO Student_Profiles 
                        (user_id, student_number, first_name, middle_name, last_name, 
                         birth_date, contact_no, address, strand, high_school, graduation_year) 
                        VALUES 
                        (:user_id, :student_number, :first_name, :middle_name, :last_name, 
                         :birth_date, :contact_no, :address, :strand, :high_school, :graduation_year)");
                    
                    $stmt->execute([
                        ':user_id'         => $user_id,
                        ':student_number'  => $student_number,
                        ':first_name'      => $form_data['first_name'],
                        ':middle_name'     => !empty($form_data['middle_name']) ? $form_data['middle_name'] : null,
                        ':last_name'       => $form_data['last_name'],
                        ':birth_date'      => $form_data['birth_date'],
                        ':contact_no'      => !empty($form_data['contact_no']) ? $form_data['contact_no'] : null,
                        ':address'         => !empty($form_data['address']) ? $form_data['address'] : null,
                        ':strand'          => $form_data['strand'],
                        ':high_school'     => !empty($form_data['high_school']) ? $form_data['high_school'] : null,
                        ':graduation_year' => (int)$form_data['graduation_year']
                    ]);
                    
                    // Commit transaction
                    $conn->commit();
                    
                    // Log activity
                    logActivity($conn, $user_id, 'New student registered: ' . $form_data['email']);
                    
                    // Set success and redirect to login
                    setSuccess('Registration successful! Your Student Number is: ' . $student_number . '. Please login to continue.');
                    redirect(BASE_URL . 'auth/login.php');
                    
                } catch (Exception $e) {
                    $conn->rollBack();
                    $error = 'Registration failed: ' . $e->getMessage();
                    error_log("Registration error: " . $e->getMessage());
                }
            }
        } catch (PDOException $e) {
            $error = 'A system error occurred. Please try again later.';
            error_log("Registration DB error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | FuturePath - BPC</title>
    
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/register.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<div class="container">

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="left-content">
            <img src="<?= BASE_URL ?>assets/images/bpclogo.png" class="logo" alt="BPC Logo">
            <h1>FuturePath</h1>
            <h2>Create Your Account</h2>
            <p>
                Join FuturePath and discover the
                bachelor's degree program that best
                matches your skills, interests,
                personality, and future career goals.
            </p>
            
        </div>
        <div class="wave">
            <svg viewBox="0 0 500 150" preserveAspectRatio="none">
                <path d="M0.00,49.98 C150.00,150.00 349.20,-50.00 500.00,49.98 L500.00,150.00 L0.00,150.00 Z" style="fill:#B8E986;"></path>
                <path d="M0.00,80.00 C150.00,180.00 349.20,10.00 500.00,80.00 L500.00,150.00 L0.00,150.00 Z" style="fill:#7ED957;"></path>
                <path d="M0.00,100.00 C180.00,170.00 320.00,40.00 500.00,110.00 L500.00,150.00 L0.00,150.00 Z" style="fill:#2E7D32;"></path>
            </svg>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <div class="overlay"></div>
        <div class="register-card">
            
            <h1><i class="fa-solid fa-user-plus"></i> Create Account</h1>
            <p>Register to start your FuturePath journey.</p>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-xmark"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?= showAlert() ?>
            
            <form action="" method="POST" autocomplete="on" novalidate id="registerForm">
                
                <!-- Personal Information -->
                <div class="form-section">
                    <h3><i class="fa-solid fa-user"></i> Personal Information</h3>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" 
                               placeholder="Juan" 
                               value="<?= htmlspecialchars($form_data['first_name']) ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="middle_name">Middle Name</label>
                        <input type="text" id="middle_name" name="middle_name" 
                               placeholder="Dela" 
                               value="<?= htmlspecialchars($form_data['middle_name']) ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" 
                               placeholder="Cruz" 
                               value="<?= htmlspecialchars($form_data['last_name']) ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="birth_date">Birth Date *</label>
                        <input type="date" id="birth_date" name="birth_date" 
                               value="<?= htmlspecialchars($form_data['birth_date']) ?>" 
                               required>
                    </div>
                </div>
                
                <!-- Account Information -->
                <div class="form-section">
                    <h3><i class="fa-solid fa-key"></i> Account Information</h3>
                </div>
                
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" 
                       placeholder="juandelacruz@email.com" 
                       value="<?= htmlspecialchars($form_data['email']) ?>" 
                       required>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password *</label>
                        <div class="password-box">
                            <input type="password" id="password" name="password" 
                                   placeholder="Min. <?= PASSWORD_MIN_LENGTH ?> characters" 
                                   minlength="<?= PASSWORD_MIN_LENGTH ?>" 
                                   required>
                            <i class="fa-solid fa-eye" id="togglePassword"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <div class="password-box">
                            <input type="password" id="confirm_password" name="confirm_password" 
                                   placeholder="Re-enter password" 
                                   minlength="<?= PASSWORD_MIN_LENGTH ?>" 
                                   required>
                            <i class="fa-solid fa-eye" id="toggleConfirm"></i>
                        </div>
                    </div>
                </div>
                
                <div class="password-strength" id="passwordStrength"></div>
                
                <!-- Academic Information -->
                <div class="form-section">
                    <h3><i class="fa-solid fa-graduation-cap"></i> Academic Information</h3>
                </div>
                
                <label for="strand">SHS Strand *</label>
                <select id="strand" name="strand" required>
                    <option value="">-- Select your strand --</option>
                    <?php foreach ($strands as $s): ?>
                        <option value="<?= htmlspecialchars($s) ?>" 
                                <?= $form_data['strand'] === $s ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="high_school">High School</label>
                        <input type="text" id="high_school" name="high_school" 
                               placeholder="Your high school" 
                               value="<?= htmlspecialchars($form_data['high_school']) ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="graduation_year">Graduation Year *</label>
                        <input type="number" id="graduation_year" name="graduation_year" 
                               min="2000" max="<?= date('Y') + 1 ?>" 
                               value="<?= htmlspecialchars($form_data['graduation_year'] ?: date('Y')) ?>" 
                               required>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div class="form-section">
                    <h3><i class="fa-solid fa-phone"></i> Contact Information <small>(Optional)</small></h3>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_no">Contact Number</label>
                        <input type="tel" id="contact_no" name="contact_no" 
                               placeholder="0917-XXX-XXXX" 
                               value="<?= htmlspecialchars($form_data['contact_no']) ?>">
                    </div>
                </div>
                
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="2" 
                          placeholder="Your complete address"><?= htmlspecialchars($form_data['address']) ?></textarea>
                
                <button type="submit">
                    <i class="fa-solid fa-user-plus"></i> Create Account
                </button>
            </form>
            
            <hr>
            
            <div class="login-link">
                Already have an account?
                <a href="<?= BASE_URL ?>auth/login.php">Login Here</a>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/js/register.js"></script>

</body>
</html>