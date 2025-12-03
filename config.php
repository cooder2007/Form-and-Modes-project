<?php
/**
 * config.php
 * Database configuration and helper.
 *
 * IMPORTANT:
 * - Put this file somewhere not web-accessible if possible, or at least restrict access.
 * - Update the DB credentials to match your environment.
 */

define('DB_HOST', '127.0.0.1');    // DB host
define('DB_NAME', 'form_app');     // DB name (as in database.sql)
define('DB_USER', 'root');         // DB username
define('DB_PASS', '');             // DB password

// PDO instance function for reuse
function getPDO() {
    $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Throw exceptions
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    return new PDO($dsn, DB_USER, DB_PASS, $options);
}
