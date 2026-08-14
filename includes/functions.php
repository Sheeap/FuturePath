<?php
/**
 * ============================================================
 * FuturePath - Helper Functions
 * Bulacan Polytechnic College
 * AI-Powered Academic and Career Decision Support System
 * Version: 1.0.0
 * ============================================================
 */

// ===========================
// AUTHENTICATION FUNCTIONS
// ===========================

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user has a specific role
 */
function hasRole($role_name) {
    return isset($_SESSION['role_name']) && $_SESSION['role_name'] === $role_name;
}

/**
 * Require login - redirect if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = 'Please log in to access this page.';
        header('Location: ' . BASE_URL . 'auth/login.php');
        exit();
    }
}

/**
 * Require specific role(s) - redirect if not authorized
 */
function requireRole($allowed_roles) {
    requireLogin();
    if (!is_array($allowed_roles)) {
        $allowed_roles = [$allowed_roles];
    }
    if (!in_array($_SESSION['role_name'], $allowed_roles)) {
        $_SESSION['error'] = 'You do not have permission to access this page.';
        header('Location: ' . BASE_URL . 'auth/login.php');
        exit();
    }
}

/**
 * Redirect user to their role-specific dashboard
 */
function redirectByRole($role_name) {
    switch ($role_name) {
        case 'Student':
            header('Location: ' . BASE_URL . 'student/dashboard.php');
            break;
        case 'Guidance Counselor':
            header('Location: ' . BASE_URL . 'counselor/dashboard.php');
            break;
        case 'Administrator':
            header('Location: ' . BASE_URL . 'admin_dashboard.php');
            break;
        default:
            header('Location: ' . BASE_URL . 'public/landing.php');
    }
    exit();
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 */
function getCurrentRole() {
    return $_SESSION['role_name'] ?? null;
}

// ===========================
// SANITIZATION FUNCTIONS
// ===========================

/**
 * Clean input data to prevent XSS
 */
function clean($data) {
    if (is_array($data)) {
        return array_map('clean', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Clean for database (no HTML encoding, just trim/slashes)
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

/**
 * Validate email format
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate password strength
 */
function isValidPassword($password) {
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        return false;
    }
    return true;
}

// ===========================
// FLASH MESSAGE FUNCTIONS
// ===========================

/**
 * Set flash message
 */
function setAlert($type, $message) {
    $_SESSION[$type] = $message;
}

/**
 * Set success message
 */
function setSuccess($message) {
    setAlert('success', $message);
}

/**
 * Set error message
 */
function setError($message) {
    setAlert('error', $message);
}

/**
 * Set warning message
 */
function setWarning($message) {
    setAlert('warning', $message);
}

/**
 * Set info message
 */
function setInfo($message) {
    setAlert('info', $message);
}

/**
 * Display all flash messages and clear them
 * Returns HTML for Bootstrap alerts
 */
function showAlert() {
    $output = '';
    $types = [
        'success' => ['fa-check-circle', '#155724', '#d4edda', '#c3e6cb'],
        'error'   => ['fa-circle-xmark', '#721c24', '#f8d7da', '#f5c6cb'],
        'warning' => ['fa-triangle-exclamation', '#856404', '#fff3cd', '#ffeeba'],
        'info'    => ['fa-circle-info', '#0c5460', '#d1ecf1', '#bee5eb']
    ];
    
    foreach ($types as $type => $style) {
        if (isset($_SESSION[$type])) {
            $output .= '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">';
            $output .= '<i class="fa-solid ' . $style[0] . '"></i> ' . htmlspecialchars($_SESSION[$type]);
            $output .= '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            $output .= '</div>';
            unset($_SESSION[$type]);
        }
    }
    return $output;
}

// ===========================
// DATABASE HELPER FUNCTIONS
// ===========================

/**
 * Get user by ID
 */
function getUserById($conn, $user_id) {
    try {
        $stmt = $conn->prepare("SELECT u.*, r.role_name 
                                FROM Users u 
                                JOIN Roles r ON u.role_id = r.role_id 
                                WHERE u.user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Get user by email
 */
function getUserByEmail($conn, $email) {
    try {
        $stmt = $conn->prepare("SELECT u.*, r.role_name 
                                FROM Users u 
                                JOIN Roles r ON u.role_id = r.role_id 
                                WHERE u.email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Get student profile by user ID
 */
function getStudentProfile($conn, $user_id) {
    try {
        $stmt = $conn->prepare("SELECT * FROM Student_Profiles WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Get student profile by student ID
 */
function getStudentById($conn, $student_id) {
    try {
        $stmt = $conn->prepare("SELECT sp.*, u.email, u.status, u.last_login
                                FROM Student_Profiles sp
                                JOIN Users u ON sp.user_id = u.user_id
                                WHERE sp.student_id = ?");
        $stmt->execute([$student_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Get role by name
 */
function getRoleByName($conn, $role_name) {
    try {
        $stmt = $conn->prepare("SELECT * FROM Roles WHERE role_name = ?");
        $stmt->execute([$role_name]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Get all active degree programs
 */
function getAllDegrees($conn) {
    try {
        $stmt = $conn->query("SELECT * FROM Degree_Programs WHERE is_active = 1 ORDER BY program_name");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get degree by ID
 */
function getDegreeById($conn, $program_id) {
    try {
        $stmt = $conn->prepare("SELECT * FROM Degree_Programs WHERE program_id = ?");
        $stmt->execute([$program_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return false;
    }
}

// ===========================
// ACTIVITY LOGGING
// ===========================

/**
 * Log user activity
 */
function logActivity($conn, $user_id, $activity) {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $device = substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 255);
        $stmt = $conn->prepare("INSERT INTO Activity_Logs (user_id, activity, ip_address, device_information) 
                                VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $activity, $ip, $device]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// ===========================
// DATE/TIME FUNCTIONS
// ===========================

/**
 * Format date
 */
function formatDate($date, $format = 'M d, Y') {
    if (empty($date) || $date === '0000-00-00') return 'N/A';
    return date($format, strtotime($date));
}

/**
 * Format datetime
 */
function formatDateTime($datetime, $format = 'M d, Y h:i A') {
    if (empty($datetime)) return 'N/A';
    return date($format, strtotime($datetime));
}

/**
 * Time ago function (e.g., "2 hours ago")
 */
function timeAgo($datetime) {
    if (empty($datetime)) return 'N/A';
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    if ($diff < 2592000) return floor($diff / 604800) . ' weeks ago';
    if ($diff < 31536000) return floor($diff / 2592000) . ' months ago';
    return floor($diff / 31536000) . ' years ago';
}

// ===========================
// UTILITY FUNCTIONS
// ===========================

/**
 * Get initials from name
 */
function getInitials($name) {
    $words = explode(' ', trim($name));
    $initials = '';
    foreach ($words as $word) {
        $initials .= strtoupper(substr($word, 0, 1));
        if (strlen($initials) >= 2) break;
    }
    return $initials;
}

/**
 * Truncate text
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . $suffix;
}

/**
 * Generate random string
 */
function generateRandomString($length = 10) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

/**
 * Generate student number
 */
function generateStudentNumber($year = null) {
    if ($year === null) $year = date('Y');
    return $year . '-' . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
}

/**
 * Generate employee number
 */
function generateEmployeeNumber($prefix = 'EMP') {
    return $prefix . '-' . date('Y') . '-' . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
}

/**
 * Check if request is POST
 */
function isPost() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Check if request is GET
 */
function isGet() {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Get POST value safely
 */
function post($key, $default = '') {
    return $_POST[$key] ?? $default;
}

/**
 * Get GET value safely
 */
function get($key, $default = '') {
    return $_GET[$key] ?? $default;
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header('Location: ' . $url);
    exit();
}

/**
 * Get base URL with path
 */
function url($path = '') {
    return BASE_URL . ltrim($path, '/');
}

/**
 * Calculate percentage
 */
function calculatePercentage($value, $total) {
    if ($total == 0) return 0;
    return round(($value / $total) * 100, 2);
}

/**
 * Get status badge HTML
 */
function statusBadge($status) {
    $badges = [
        'Active'        => 'success',
        'Inactive'      => 'secondary',
        'Pending'       => 'warning',
        'Archived'      => 'dark',
        'Not Started'   => 'secondary',
        'In Progress'   => 'info',
        'Completed'     => 'success',
        'Confirmed'     => 'success',
        'Changed'       => 'warning',
        'Highly Recommended' => 'success',
        'Recommended'   => 'primary',
        'Consider'      => 'warning',
        'Not Recommended' => 'danger'
    ];
    
    $color = $badges[$status] ?? 'secondary';
    return '<span class="badge bg-' . $color . '">' . htmlspecialchars($status) . '</span>';
}

// ===========================
// PAGINATION FUNCTION
// ===========================

/**
 * Generate pagination links
 */
function paginate($current_page, $total_pages, $base_url) {
    if ($total_pages <= 1) return '';
    
    $output = '<nav><ul class="pagination justify-content-center">';
    
    // Previous button
    if ($current_page > 1) {
        $output .= '<li class="page-item"><a class="page-link" href="' . $base_url . '&page=' . ($current_page - 1) . '">Previous</a></li>';
    } else {
        $output .= '<li class="page-item disabled"><span class="page-link">Previous</span></li>';
    }
    
    // Page numbers
    $start = max(1, $current_page - 2);
    $end = min($total_pages, $current_page + 2);
    
    if ($start > 1) {
        $output .= '<li class="page-item"><a class="page-link" href="' . $base_url . '&page=1">1</a></li>';
        if ($start > 2) $output .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
    }
    
    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $current_page ? 'active' : '';
        $output .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . $base_url . '&page=' . $i . '">' . $i . '</a></li>';
    }
    
    if ($end < $total_pages) {
        if ($end < $total_pages - 1) $output .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        $output .= '<li class="page-item"><a class="page-link" href="' . $base_url . '&page=' . $total_pages . '">' . $total_pages . '</a></li>';
    }
    
    // Next button
    if ($current_page < $total_pages) {
        $output .= '<li class="page-item"><a class="page-link" href="' . $base_url . '&page=' . ($current_page + 1) . '">Next</a></li>';
    } else {
        $output .= '<li class="page-item disabled"><span class="page-link">Next</span></li>';
    }
    
    $output .= '</ul></nav>';
    return $output;
}
