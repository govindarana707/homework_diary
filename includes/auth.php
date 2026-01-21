<?php
/**
 * Authentication & Session Management
 * Online Homework Diary System
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

/**
 * Get current user ID
 */
function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 */
function get_user_role() {
    return $_SESSION['role'] ?? null;
}

/**
 * Get current user data
 */
function get_user_data() {
    if (!is_logged_in()) {
        return null;
    }
    
    $user_id = get_user_id();
    $sql = "SELECT * FROM users WHERE user_id = $user_id";
    return fetch_single($sql);
}

/**
 * Require login - redirect if not logged in
 */
function require_login() {
    if (!is_logged_in()) {
        header('Location: /homework/login.php');
        exit();
    }
}

/**
 * Require specific role
 */
function require_role($role) {
    require_login();
    if (get_user_role() !== $role) {
        header('Location: /homework/dashboard.php');
        exit();
    }
}

/**
 * Login user
 */
function login_user($email, $password) {
    $email = sanitize($email);
    
    $sql = "SELECT * FROM users WHERE email = '$email' AND status = 'active'";
    $user = fetch_single($sql);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        return true;
    }
    
    return false;
}

/**
 * Logout user
 */
function logout_user() {
    session_unset();
    session_destroy();
    header('Location: /homework/login.php');
    exit();
}

/**
 * Get role-specific ID (teacher_id, student_id, parent_id)
 */
function get_role_id() {
    $user_id = get_user_id();
    $role = get_user_role();
    
    switch ($role) {
        case 'teacher':
            $sql = "SELECT teacher_id FROM teachers WHERE user_id = $user_id";
            $result = fetch_single($sql);
            return $result['teacher_id'] ?? null;
            
        case 'student':
            $sql = "SELECT student_id FROM students WHERE user_id = $user_id";
            $result = fetch_single($sql);
            return $result['student_id'] ?? null;
            
        case 'parent':
            $sql = "SELECT parent_id FROM parents WHERE user_id = $user_id";
            $result = fetch_single($sql);
            return $result['parent_id'] ?? null;
            
        default:
            return null;
    }
}

/**
 * Hash password
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
