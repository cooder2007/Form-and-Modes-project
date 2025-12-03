<?php
/**
 * submit.php
 * Receives POST data from index.html, validates lightly, inserts into `submissions` table,
 * and redirects back to the form with a success message.
 *
 * This file uses prepared statements (PDO) to avoid SQL injection.
 */

require_once 'config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Fetch and sanitize inputs (basic)
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email_name = isset($_POST['email_name']) ? trim($_POST['email_name']) : '';
$email_domain = isset($_POST['email_domain']) ? trim($_POST['email_domain']) : '';
$vanity = isset($_POST['vanity_url']) ? trim($_POST['vanity_url']) : null;
$amount = isset($_POST['amount']) ? trim($_POST['amount']) : null;
$server_user = isset($_POST['server_user']) ? trim($_POST['server_user']) : null;
$server_host = isset($_POST['server_host']) ? trim($_POST['server_host']) : null;
$description = isset($_POST['description']) ? trim($_POST['description']) : null;

// Basic validation
$errors = [];
if (empty($username)) $errors[] = 'Username is required';
if (empty($email_name)) $errors[] = 'Email local part is required';

// Compose full email
$email = htmlspecialchars($email_name . $email_domain, ENT_QUOTES, 'UTF-8');

// If validation fails, redirect back with an error (simple approach)
if (!empty($errors)) {
    // In production, you'd better keep old input and display errors properly.
    header('Location: index.html');
    exit;
}

try {
    $pdo = getPDO();

    // Insert using prepared statement (prevents SQL injection)
    $stmt = $pdo->prepare("
        INSERT INTO submissions
        (username, email, vanity_url, amount, server_user, server_host, description)
        VALUES (:username, :email, :vanity, :amount, :server_user, :server_host, :description)
    ");

    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':vanity' => $vanity,
        ':amount' => $amount,
        ':server_user' => $server_user,
        ':server_host' => $server_host,
        ':description' => $description
    ]);

    // Redirect back to form with a simple success query param (front-end could show message)
    header('Location: index.html?success=1');
    exit;
} catch (Exception $e) {
    // For debugging, show error — in production log this instead
    error_log("DB Insert Error: " . $e->getMessage());
    http_response_code(500);
    echo "An error occurred while saving your data.";
    exit;
}
