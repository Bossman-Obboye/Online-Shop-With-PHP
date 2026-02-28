<?php
// =============================================
// includes/auth.php — Authentication Middleware
// =============================================

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect unauthenticated users to login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash_error'] = 'Please log in to access that page.';
    header('Location: /online-shop/login.php');
    exit();
}
