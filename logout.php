<?php
/**
 * Admin Logout Handler
 * TechTrends Ltd - Kigali City
 */

require_once __DIR__ . '/includes/helpers.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Destroy the current session safely
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

session_destroy();

session_start();
set_flash_message('success', 'You have been successfully logged out.');
header('Location: index.php');
exit();
?>