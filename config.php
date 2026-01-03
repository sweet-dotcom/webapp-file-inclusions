<?php
/**
 * Application Configuration File
 * Contains database settings and application-wide constants
 */

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/error.log');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'octagon_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'Octagon');
define('APP_URL', 'http://localhost/octagon');
define('APP_VERSION', '1.0.0');

// Session Configuration
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds

// Security
define('HASH_ALGO', PASSWORD_DEFAULT);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate or retrieve session ID for cart
if (!isset($_SESSION['cart_session_id'])) {
    $_SESSION['cart_session_id'] = session_id();
}

// Autoload classes
spl_autoload_register(function ($class) {
    $classFile = __DIR__ . '/classes/' . $class . '.php';
    if (file_exists($classFile)) {
        require_once $classFile;
    }
});

/**
 * Helper function to check if user is logged in
 * 
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Helper function to get current user ID
 * 
 * @return int|null
 */
function getCurrentUserId() {
    return isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;
}

/**
 * Helper function to get current user name
 * 
 * @return string
 */
function getCurrentUserName() {
    return isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
}

/**
 * Helper function for JSON response
 * 
 * @param bool $success
 * @param string $message
 * @param array $data
 */
function jsonResponse($success, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $data));
    exit;
}

/**
 * Helper function to redirect with message
 * 
 * @param string $url
 * @param string $message
 * @param string $type (success, error, warning, info)
 */
function redirect($url, $message = '', $type = 'info') {
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header("Location: $url");
    exit;
}

/**
 * Helper function to display flash message
 * 
 * @return string HTML for flash message
 */
function displayFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = htmlspecialchars($_SESSION['flash_message']);
        $type = $_SESSION['flash_type'] ?? 'info';
        
        $bgColor = match($type) {
            'success' => 'bg-green-100 border-green-500 text-green-700',
            'error' => 'bg-red-100 border-red-500 text-red-700',
            'warning' => 'bg-yellow-100 border-yellow-500 text-yellow-700',
            default => 'bg-blue-100 border-blue-500 text-blue-700'
        };
        
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        
        return "<div class='border-l-4 p-4 mb-4 $bgColor' role='alert'>
                    <p>$message</p>
                </div>";
    }
    return '';
}
?>
