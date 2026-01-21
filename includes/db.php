<?php
/**
 * Database Connection Configuration
 * Online Homework Diary System
 */

// Database credentials
define('DB_HOST', 'localhost:3307');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'homework_diary');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Timezone
date_default_timezone_set('Asia/Kathmandu');

/**
 * Sanitize input data
 */
function sanitize($data)
{
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}

/**
 * Execute query and return result
 */
function query($sql)
{
    global $conn;
    return $conn->query($sql);
}

/**
 * Get single row
 */
function fetch_single($sql)
{
    $result = query($sql);
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Get all rows
 */
function fetch_all($sql)
{
    $result = query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Get last inserted ID
 */
function last_insert_id()
{
    global $conn;
    return $conn->insert_id;
}

/**
 * Check if query was successful
 */
function is_success($result)
{
    return $result === true;
}
?>