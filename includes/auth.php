<?php
session_start();
require_once 'db.php';

// Function to handle user login
function login_user($username, $password) {
    $conn = get_db_connection();
    $username = escape_string($username);
    
    $sql = "SELECT id, username, password, role, full_name FROM users WHERE username = '$username'";
    $user = fetch_one($sql);

    if ($user && password_verify($password, $user['password'])) {
        // Password is correct, start a session
        $_SESSION['loggedin'] = true;
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        return true;
    }
    return false;
}

// Function to check if a user is logged in
function is_logged_in() {
    return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
}

// Function to check if the logged-in user has a specific role
function has_role($role) {
    return is_logged_in() && $_SESSION['role'] === $role;
}

// Function to redirect users based on role
function redirect_by_role() {
    if (has_role('admin')) {
        header("location: admin/dashboard.php");
        exit;
    } elseif (has_role('staff')) {
        header("location: staff/dashboard.php");
        exit;
    }
}

// Function to require a specific role to access a page
function require_role($required_role) {
    if (!is_logged_in() || $_SESSION['role'] !== $required_role) {
        header("location: ../login.php?error=unauthorized");
        exit;
    }
}

// Function to handle user logout
function logout_user() {
    $_SESSION = array();
    session_destroy();
    header("location: login.php");
    exit;
}
?>
