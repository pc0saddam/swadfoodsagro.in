<?php
// Turn on error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'swad_foods_db');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");

// Base URL - Change this to your domain
define('BASE_URL', 'http://localhost/swad-foods');

// Site Name
define('SITE_NAME', 'SWAD FOODS AGRO PRODUCTS');

// Admin Session Check
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Escape function
function escape($data) {
    global $conn;
    return htmlspecialchars(mysqli_real_escape_string($conn, trim($data)), ENT_QUOTES, 'UTF-8');
}

// Message display function
function displayMessage($msg, $type = 'success') {
    $alertClass = $type === 'success' ? 'alert-success' : 'alert-danger';
    return '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">
                ' . $msg . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}
?>