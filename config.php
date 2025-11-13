<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'accessories_shop');

// Create database connection
function getDBConnection() {
    static $conn = null;

    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($conn->connect_error) {
            die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
        }

        // Set charset to UTF8
        $conn->set_charset("utf8mb4");
    }

    return $conn;
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get or create session ID for cart
if (!isset($_SESSION['cart_session_id'])) {
    $_SESSION['cart_session_id'] = session_id();
}

// Website Settings
define('SITE_NAME', 'متجر الاكسسوارات');
define('SITE_URL', 'http://localhost');
define('CURRENCY', 'ر.س'); // Saudi Riyal or change to your currency

// Helper Functions
function formatPrice($price) {
    return number_format($price, 2) . ' ' . CURRENCY;
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function isAdmin() {
    return isset($_SESSION['user_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>
