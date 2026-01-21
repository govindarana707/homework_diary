<?php
/**
 * Database Setup Script
 * Run this file once to set up the database
 */

// Database configuration
define('DB_HOST', 'localhost:3307');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'homework_diary');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully<br>";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db(DB_NAME);

// Read SQL file
$sql_file = file_get_contents('database.sql');

// Remove comments and split by semicolon
$sql_file = preg_replace('/--.*$/m', '', $sql_file);
$sql_file = preg_replace('/\/\*.*?\*\//s', '', $sql_file);
$queries = array_filter(array_map('trim', explode(';', $sql_file)));

// Execute each query
$success_count = 0;
$error_count = 0;

foreach ($queries as $query) {
    if (!empty($query)) {
        if ($conn->query($query) === TRUE) {
            $success_count++;
        } else {
            $error_count++;
            echo "Error: " . $conn->error . "<br>";
        }
    }
}

echo "<br><strong>Setup Complete!</strong><br>";
echo "Successful queries: $success_count<br>";
echo "Failed queries: $error_count<br>";
echo "<br><a href='login.php' style='display: inline-block; padding: 10px 20px; background: #6366f1; color: white; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";

$conn->close();
?>