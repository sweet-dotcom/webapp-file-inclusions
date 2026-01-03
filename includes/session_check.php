<?php
/**
 * Session Check - Protects pages that require authentication
 * Include this file at the top of protected pages
 * 
 * Usage: <?php require 'includes/session_check.php'; ?>
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Store the requested URL for redirect after login
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    
    // User is not logged in, redirect to login page
    header('Location: login.php?error=' . urlencode('Please login to access this page'));
    exit();
}

// Optional: Check session timeout (30 minutes)
$session_timeout = 1800; // 30 minutes in seconds

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $session_timeout)) {
    // Session has expired
    session_unset();
    session_destroy();
    
    header('Location: login.php?error=' . urlencode('Your session has expired. Please login again.'));
    exit();
}

// Update last activity timestamp
$_SESSION['last_activity'] = time();
?>
