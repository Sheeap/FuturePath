<?php
/**
 * ============================================================
 * FuturePath - System Configuration
 * Bulacan Polytechnic College
 * ============================================================
 */

// ===========================
// SESSION INITIALIZATION (FIRST!)
// ===========================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===========================
// SITE INFORMATION
// ===========================
define('SITE_NAME', 'FuturePath');
define('SITE_INSTITUTION', 'Bulacan Polytechnic College');
define('SITE_TAGLINE', 'AI-Powered Academic and Career Decision Support System');
define('SITE_VERSION', '1.0.0');
define('SITE_EMAIL', 'admissions@bpc.edu.ph');

// ===========================
// BASE URL
// ⚠️ CHANGE THIS for production
// ===========================
define('BASE_URL', 'http://localhost/G6Prototype/');

// ===========================
// FILE PATHS
// ===========================
define('ROOT_PATH', dirname(__DIR__) . '/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('CONFIG_PATH', ROOT_PATH . 'config/');
define('UPLOAD_PATH', ROOT_PATH . 'assets/uploads/');
define('MATERIAL_UPLOAD_PATH', ROOT_PATH . 'assets/uploads/materials/');
define('PROFILE_UPLOAD_PATH', ROOT_PATH . 'assets/uploads/profiles/');
define('REPORT_UPLOAD_PATH', ROOT_PATH . 'assets/uploads/reports/');

// ===========================
// FILE UPLOAD SETTINGS
// ===========================
define('MAX_UPLOAD_SIZE', 50 * 1024 * 1024);
define('ALLOWED_DOC_EXTENSIONS', ['pdf', 'docx', 'ppt', 'pptx', 'txt']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// ===========================
// PAGINATION
// ===========================
define('ITEMS_PER_PAGE', 10);

// ===========================
// SYSTEM SETTINGS
// ===========================
date_default_timezone_set('Asia/Manila');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===========================
// SECURITY
// ===========================
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);
define('SESSION_LIFETIME', 3600);
define('CSRF_TOKEN_LIFETIME', 1800);

// ===========================
// ASSESSMENT SETTINGS
// ===========================
define('ASSESSMENT_MIN_QUESTIONS', 10);
define('ASSESSMENT_PASSING_SCORE', 60.00);
define('RECOMMENDATION_TOP_N', 3);

// ===========================
// AI COMPANION SETTINGS
// ===========================
define('AI_MAX_MESSAGE_LENGTH', 5000);
define('AI_MAX_TOKENS_PER_RESPONSE', 1000);
define('AI_SESSION_TIMEOUT', 7200);

// ===========================
// ✅ LOAD DATABASE CONNECTION FIRST
// ===========================
require_once CONFIG_PATH . 'database.php';

// ===========================
// ✅ LOAD FUNCTIONS (BEFORE using any function!)
// ===========================
require_once INCLUDES_PATH . 'functions.php';

// ===========================
// CREATE REQUIRED DIRECTORIES
// ===========================
$required_directories = [
    UPLOAD_PATH,
    MATERIAL_UPLOAD_PATH,
    PROFILE_UPLOAD_PATH,
    REPORT_UPLOAD_PATH
];

foreach ($required_directories as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
        $htaccess = $dir . '.htaccess';
        if (!file_exists($htaccess)) {
            file_put_contents($htaccess, "php_flag engine off\n");
        }
    }
}

// ===========================
// SECURITY HEADERS
// ===========================
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');

// ===========================
// GLOBAL DB CONNECTION
// ===========================
global $conn;
if (!isset($conn)) {
    $conn = Database::getInstance()->getConnection();
}

// ===========================
// SESSION SECURITY (NOW SAFE - functions are loaded)
// ===========================
if (!isset($_SESSION['last_regeneration'])) {
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 300) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// ===========================
// CHECK SESSION EXPIRY
// ===========================
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
    if (isLoggedIn()) {
        // Log the user out
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['warning'] = 'Your session has expired. Please log in again.';
    }
}
$_SESSION['last_activity'] = time();

// ===========================
// DEBUG MODE
// ===========================
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}
