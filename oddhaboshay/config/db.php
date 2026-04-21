<?php
// ============================================================
//  Database Configuration
//  Edit DB_USER and DB_PASS to match your MySQL setup
// ============================================================

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'oddhaboshay');

// Security headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Never expose PHP errors to browser
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Create connection using MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection — never expose internal details to the user
if ($conn->connect_error) {
    error_log('Database connection failed: ' . $conn->connect_error);
    die('<p style="font-family:sans-serif;padding:20px;color:red;">A database error occurred. Please try again later.</p>');
}

// Set charset for proper Unicode support
$conn->set_charset('utf8mb4');

require_once __DIR__ . '/csrf.php';
