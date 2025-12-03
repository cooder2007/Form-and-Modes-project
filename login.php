<?php
/**
 * login.php
 * Checks submitted domain credentials and redirects to dashboard.php on success.
 * Uses PHP sessions to keep the admin logged in.
 *
 * WARNING: Hardcoded credentials are used because you requested them.
 * For production, use a secure user store and password hashing.
 */

session_start();

// Hardcoded domain credentials (as requested)
$DOMAIN_ID = 'Admin2007';
$DOMAIN_PASS = 'Ak2007';

// Accept only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$provided_id = isset($_POST['domain_id']) ? trim($_POST['domain_id']) : '';
$provided_pass = isset($_POST['domain_pass']) ? trim($_POST['domain_pass']) : '';

// Simple auth check
if ($provided_id === $DOMAIN_ID && $provided_pass === $DOMAIN_PASS) {
    // Auth success: set a session flag and redirect to dashboard
    $_SESSION['is_admin'] = true;

    // You can also store when the login happened
    $_SESSION['admin_logged_at'] = time();

    header('Location: dashboard.php');
    exit;
} else {
    // Auth failed
    // Simple approach: redirect back with a query parameter
    header('Location: login.html?error=1');
    exit;
}
