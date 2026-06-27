<?php
// Database Configuration
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // ضع كلمة مرور MySQL إن وجدت
define('DB_NAME', 'lost_found_db');

// System Constants
define('BASE_URL', '/lost_found_system/'); // غيّرها إذا كان المسار مختلفًا

// Create a MySQL connection
$link = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($link->connect_error) {
    die("Database connection failed: " . $link->connect_error);
}
?>
