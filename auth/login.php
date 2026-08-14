<?php
/**
 * ============================================
 * FuturePath - Login Page
 * Bulacan Polytechnic College
 * ============================================
 */

// ✅ FIXED PATH - No "/../" because login.php is in root
// Line 10 - Use this exact line
require_once __DIR__ . '/../config/config.php';


// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    redirectByRole($_SESSION['role_name']);
}

$email = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } elseif (!isValidEmail($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $stmt = $conn->prepare("
                SELECT u.user_id, u.email, u.password_hash, u.status, 
                       r.role_name
                FROM Users u
                INNER JOIN Roles r ON u.role_id = r.role_id
                WHERE u.email = :email
                LIMIT 1
            ");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();
            
            if (!$user) {
                $error = 'Email not found.';
            } elseif ($user['status'] !== 'Active') {
                $error = 'Your account is ' . htmlspecialchars($user['status']) . '. Please contact the administrator.';
            } elseif (!password_verify($password, $user['password_hash'])) {
                $error = 'Incorrect password.';
                if (isset($user['user_id'])) {
                    logActivity($conn, $user['user_id'], 'Failed login attempt');
                }
            } else {
                session_regenerate_id(true);
                
                $_SESSION['user_id']    = $user['user_id'];
                $_SESSION['email']      = $user['email'];
                $_SESSION['role_name']  = $user['role_name'];
                $_SESSION['logged_in']  = true;
                $_SESSION['login_time'] = time();
                $_SESSION['last_activity'] = time();
                
                // Get fullname
                $tables = [
                    'Student' => 'Student_Profiles',
                    'Guidance Counselor' => 'Guidance_Counselors',
                    'Administrator' => 'Administrators'
                ];
                $table = $tables[$user['role_name']] ?? null;
                $_SESSION['fullname'] = 'User';
                
                if ($table) {
                    $stmt2 = $conn->prepare("SELECT first_name, middle_name, last_name FROM $table WHERE user_id = :uid");
                    $stmt2->execute([':uid' => $user['user_id']]);
                    $profile = $stmt2->fetch();
                    if ($profile) {
                        $_SESSION['fullname'] = trim($profile['first_name'] . ' ' . 
                                                     ($profile['middle_name'] ? $profile['middle_name'] . ' ' : '') . 
                                                     $profile['last_name']);
                    }
                }
                
                $updateStmt = $conn->prepare("UPDATE Users SET last_login = NOW() WHERE user_id = :uid");
                $updateStmt->execute([':uid' => $user['user_id']]);
                
                logActivity($conn, $user['user_id'], 'Successful login');
                
                setSuccess('Welcome back, ' . $_SESSION['fullname'] . '!');
                redirectByRole($user['role_name']);
            }
            
        } catch (PDOException $e) {
            $error = 'A system error occurred. Please try again later.';
            error_log("Login error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | FuturePath - BPC</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>

<div class="container">

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="left-content">
            <img src="<?= BASE_URL ?>assets/images/bpclogo.png" class="logo" alt="BPC Logo">
            <h1>AI College Planner</h1>
            <h2>Your Future, Our Guidance</h2>
            <p>
                An AI-powered decision support system that helps
                senior high school students plan their college
                and career path.
            </p>
        </div>
        <div class="wave">
            <svg viewBox="0 0 500 150" preserveAspectRatio="none">
                <path d="M0.00,49.98 C150.00,150.00 349.20,-50.00 500.00,49.98 L500.00,150.00 L0.00,150.00 Z" style="stroke:none; fill:#B8E986;"></path>
                <path d="M0.00,80.00 C150.00,180.00 349.20,10.00 500.00,80.00 L500.00,150.00 L0.00,150.00 Z" style="stroke:none; fill:#6CC04A;"></path>
                <path d="M0.00,100.00 C180.00,170.00 320.00,40.00 500.00,110.00 L500.00,150.00 L0.00,150.00 Z" style="stroke:none; fill:#2E7D32;"></path>
            </svg>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <div class="overlay"></div>
        <div class="login-card">
            
            <h1>Welcome BPCians!</h1>
            <p>Login to continue your journey.</p>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <?= showAlert() ?>
            
            <form method="POST" autocomplete="on" novalidate>
                
                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    placeholder="Enter your Email" 
                    value="<?= htmlspecialchars($email) ?>"
                    required
                    autofocus>
                
                <label for="password">Password</label>
                <div class="password-box">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Enter your Password" 
                        required>
                    <i class="fa-solid fa-eye" id="togglePassword"></i>
                </div>
                
                <div class="forgot">
                    <a href="<?= BASE_URL ?>auth/forgot_password.php">Forgot Password?</a>
                </div>
                
                <button type="submit">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </button>
            </form>
            
            <hr>
            
            <div class="register">
                Don't have an account?
                <a href="<?= BASE_URL ?>auth/register.php">Sign Up Here</a>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/js/login.js"></script>

</body>
</html>
