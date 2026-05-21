<?php
/**
 * Helper Functions File
 * TechTrends Ltd - Kigali City
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Sanitize user input for form validation
 * 
 * @param string $data
 * @return string
 */
function sanitize_input($data) {
    if ($data === null) return '';
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

/**
 * Escape output to prevent XSS (Cross-Site Scripting) attacks
 * 
 * @param string $data
 * @return string
 */
function escape_output($data) {
    if ($data === null) return '';
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF Token to prevent CSRF attacks
 * 
 * @return string
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF Token
 * 
 * @param string $token
 * @return bool
 */
function validate_csrf_token($token) {
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    return false;
}

/**
 * Check if admin is logged in
 * 
 * @return bool
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

/**
 * Redirect if admin is not logged in
 */
function require_admin_login() {
    if (!is_admin_logged_in()) {
        $_SESSION['error_message'] = "Please log in to access this page.";
        header("Location: login.php");
        exit();
    }
}

/**
 * Sets a flash message in the session
 * 
 * @param string $type ('success', 'error', 'info', 'warning')
 * @param string $message
 */
function set_flash_message($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Displays flash message if set
 */
function display_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        $type = $flash['type'];
        $message = $flash['message'];
        
        // Map types to proper CSS classes
        $css_class = 'alert-info';
        if ($type === 'success') {
            $css_class = 'alert-success';
        } elseif ($type === 'error' || $type === 'danger') {
            $css_class = 'alert-danger';
        } elseif ($type === 'warning') {
            $css_class = 'alert-warning';
        }
        
        echo "<div class='alert {$css_class}' role='alert'>
                " . escape_output($message) . "
                <span class='close-alert' onclick='this.parentElement.style.display=\"none\";'>&times;</span>
              </div>";
        
        unset($_SESSION['flash_message']);
    }
}
?>
