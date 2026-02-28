<?php
// =============================================
// logout.php — Session Destruction & Redirect
// =============================================
session_start();

// Unset all session variables
$_SESSION = [];

// Destroy the session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Destroy the session
session_destroy();

// Start new session for flash message
session_start();
$_SESSION['flash_success'] = 'You have been successfully logged out.';

header('Location: /online-shop/login.php');
exit();
