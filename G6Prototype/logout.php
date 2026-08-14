<?php
require_once __DIR__ . '/config/config.php';

if (isLoggedIn()) {
    // Log the logout activity
    logActivity($conn, $_SESSION['user_id'], 'User logged out');
    
    // Destroy session
    session_unset();
    session_destroy();
}

// Redirect to login
header('Location: ' . BASE_URL . 'landing.php');
exit();
?>
