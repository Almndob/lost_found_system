<?php
require_once __DIR__ . '/../config.php';

// Function to get database connection
function get_db_connection() {
    global $link;
    return $link;
}

// Execute query
function execute_query($sql) {
    $conn = get_db_connection();
    return mysqli_query($conn, $sql);
}

// Fetch all rows
function fetch_all($sql) {
    $conn = get_db_connection();
    $result = mysqli_query($conn, $sql);
    $data = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

// Fetch a single row
function fetch_one($sql) {
    $conn = get_db_connection();
    $result = mysqli_query($conn, $sql);
    $row = false;
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        mysqli_free_result($result);
    }
    return $row;
}

// Escape string safely
function escape_string($string) {
    $conn = get_db_connection();
    return mysqli_real_escape_string($conn, $string);
}

// Get last inserted ID
function last_insert_id() {
    $conn = get_db_connection();
    return mysqli_insert_id($conn);
}

// Load settings from database
$settings_list = fetch_all("SELECT setting_key, setting_value FROM settings");
$settings = array_column($settings_list, 'setting_value', 'setting_key');

// Define site constants
define('SITE_TITLE', $settings['airport_name'] ?? 'Airport Lost & Found System');
define('PRIMARY_COLOR', $settings['primary_color'] ?? '#0052cc');
define('ACCENT_COLOR', $settings['accent_color'] ?? '#ffb400');
define('ROLES', ['admin', 'staff']);
?>