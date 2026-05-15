<?php
/**
 * BWARAK SECURE - Database Configuration
 * Community Incident Reporting System
 *
 * USAGE: require_once 'config.php'; at the top of every PHP file that needs DB access.
 */

// ─── Error reporting (disable both lines in production) ──────────────────────
error_reporting(E_ALL);
ini_set('display_errors', 1); // Set to 0 before going live

// ─── Session (start once, safely) ────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => false,   // Set to TRUE on HTTPS (live server)
        'httponly' => true,    // Prevents JS from reading the session cookie
        'samesite' => 'Strict',
    ]);
    session_start();
}

// ─── App constants ────────────────────────────────────────────────────────────
define('APP_NAME', 'Bwarak Secure');
define('BASE_URL', 'http://localhost/bwarak-secure/'); // Change when going live

// ─── Security headers ─────────────────────────────────────────────────────────
// Only send headers if they haven't been sent yet (avoids warnings in includes)
if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

// ─── Database credentials ─────────────────────────────────────────────────────
define('DB_HOST',   'localhost');       // Change if using remote hosting
define('DB_NAME',   'bwarak_secure');   // Your database name
define('DB_USER',   'root');            // Your database username
define('DB_PASS',   '');               // Empty for local XAMPP; fill in for live server
define('DB_CHARSET','utf8mb4');

// ─── Connect via MySQLi ───────────────────────────────────────────────────────
// Using MySQLi OOP style (matches your original approach)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Throws exceptions on DB errors

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Set charset BEFORE any queries (prevents encoding issues)
    $conn->set_charset(DB_CHARSET);

    // Set timezone to Nigeria (West Africa Time = UTC+1)
    $conn->query("SET time_zone = '+01:00'");

} catch (mysqli_sql_exception $e) {
    // Log the real error server-side; never expose it to the browser
    error_log('[BwarakSecure] DB Connection Error: ' . $e->getMessage());

    // Show a safe message to the user
    http_response_code(503);
    exit('Sorry! We are experiencing technical difficulties. Please try again later.');
}

// ─── Optional: PDO connection (needed if other files use PDO) ────────────────
// Uncomment this block if api.php (which uses PDO) is included via this config.
/*
try {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec("SET time_zone = '+01:00'");
} catch (PDOException $e) {
    error_log('[BwarakSecure] PDO Connection Error: ' . $e->getMessage());
    http_response_code(503);
    exit('Sorry! We are experiencing technical difficulties. Please try again later.');
}
*/