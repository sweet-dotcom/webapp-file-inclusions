<?php
/**
 * Logout Page - Session Destruction
 * Demonstrates session_destroy() to log out users
 */

require_once 'config.php';

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login page with success message
header('Location: login.php?success=' . urlencode('You have been logged out successfully.'));
exit;
?>
