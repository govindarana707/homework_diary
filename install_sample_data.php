<?php
/**
 * Sample Data Installer for Homework Management System
 * 
 * This script installs comprehensive sample data for testing and demonstration purposes.
 * Run this script once after setting up the database.
 */

// Include database configuration
require_once 'includes/db.php';

echo "<h2>Installing Sample Data for Homework Management System</h2>\n";
echo "<p>This will create comprehensive sample data for testing the system.</p>\n";

try {
    // Start transaction
    query("START TRANSACTION");
    
    echo "<h3>Step 1: Clearing existing sample data...</h3>\n";
    
    // Clear existing sample data (preserve admin user)
    $tables_to_clear = [
        'submissions',
        'notifications', 
        'teacher_classes',
        'students',
        'parents',
        'teachers',
        'subjects',
        'classes',
        'users'
    ];
    
    foreach ($tables_to_clear as $table) {
        if ($table === 'users') {
            query("DELETE FROM users WHERE user_id > 1");
            echo "Cleared sample users (preserving admin)<br>\n";
        } else {
            query("DELETE FROM $table");
            echo "Cleared table: $table<br>\n";
        }
    }
    
    echo "<h3>Step 2: Creating sample data...</h3>\n";
    
    // Read and execute sample data files
    $sample_files = [
        'sample_data.sql',
        'sample_data_part2.sql', 
        'sample_data_part3.sql',
        'sample_data_part4.sql'
    ];
    
    foreach ($sample_files as $file) {
        if (file_exists($file)) {
            echo "Processing file: $file<br>\n";
            
            $sql = file_get_contents($file);
            
            // Remove comments and split into statements
            $sql = preg_replace('/--.*$/m', '', $sql);
            $statements = preg_split('/;\s*\n/', $sql);
            
            foreach ($statements as $statement) {
                $statement = trim($statement);
                if (!empty($statement) && !preg_match('/^(USE|CREATE|DROP)/i', $statement)) {
                    if (query($statement)) {
                        // Success - continue
                    } else {
                        echo "Error executing: " . substr($statement, 0, 100) . "...<br>\n";
                    }
                }
            }
            echo "Completed: $file<br>\n";
        } else {
            echo "Warning: File $file not found<br>\n";
        }
    }
    
    // Commit transaction
    query("COMMIT");
    
    echo "<h3>Step 3: Verification...</h3>\n";
    
    // Display statistics
    $stats = fetch_all("
        SELECT 
            'Users' as table_name, COUNT(*) as record_count FROM users
        UNION ALL
        SELECT 
            'Classes', COUNT(*) FROM classes
        UNION ALL
        SELECT 
            'Subjects', COUNT(*) FROM subjects
        UNION ALL
        SELECT 
            'Teachers', COUNT(*) FROM teachers
        UNION ALL
        SELECT 
            'Parents', COUNT(*) FROM parents
        UNION ALL
        SELECT 
            'Students', COUNT(*) FROM students
        UNION ALL
        SELECT 
            'Teacher Assignments', COUNT(*) FROM teacher_classes
        UNION ALL
        SELECT 
            'Homework', COUNT(*) FROM homework
        UNION ALL
        SELECT 
            'Submissions', COUNT(*) FROM submissions
        UNION ALL
        SELECT 
            'Notifications', COUNT(*) FROM notifications
        UNION ALL
        SELECT 
            'Settings', COUNT(*) FROM settings
    ");
    
    echo "<table border='1' cellpadding='5' style='border-collapse: collapse; margin: 20px 0;'>\n";
    echo "<tr><th>Table</th><th>Records</th></tr>\n";
    foreach ($stats as $stat) {
        echo "<tr><td>{$stat['table_name']}</td><td>{$stat['record_count']}</td></tr>\n";
    }
    echo "</table>\n";
    
    echo "<h3>Sample Data Installation Complete!</h3>\n";
    echo "<p><strong>Login Credentials:</strong></p>\n";
    echo "<ul>\n";
    echo "<li><strong>Admin:</strong> admin@homework.com / password</li>\n";
    echo "<li><strong>Teacher:</strong> sarah.williams@school.com / password</li>\n";
    echo "<li><strong>Parent:</strong> john.johnson@email.com / password</li>\n";
    echo "<li><strong>Student:</strong> emma.johnson@student.com / password</li>\n";
    echo "</ul>\n";
    
    echo "<p><strong>System Features Created:</strong></p>\n";
    echo "<ul>\n";
    echo "<li>10 Classes (Grade 1-5, Sections A & B)</li>\n";
    echo "<li>60 Subjects across all classes</li>\n";
    echo "<li>8 Teachers with specializations</li>\n";
    echo "<li>20 Parents with diverse backgrounds</li>\n";
    echo "<li>40 Students distributed across classes</li>\n";
    echo "<li>25 Homework assignments with various subjects</li>\n";
    echo "<li>40 Submissions with different statuses</li>\n";
    echo "<li>30 Notifications for all user types</li>\n";
    echo "<li>Comprehensive system settings</li>\n";
    echo "</ul>\n";
    
    echo "<p><a href='index.php'>Go to Login Page</a></p>\n";
    
} catch (Exception $e) {
    query("ROLLBACK");
    echo "<h3>Error!</h3>\n";
    echo "<p>Failed to install sample data: " . $e->getMessage() . "</p>\n";
    echo "<p>Please check your database connection and try again.</p>\n";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sample Data Installer</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        h3 { color: #27ae60; }
        table { background: #f8f9fa; }
        th { background: #3498db; color: white; }
        td { padding: 8px; }
        ul { background: #f8f9fa; padding: 15px; border-radius: 5px; }
        li { margin: 5px 0; }
        .error { color: #e74c3c; background: #fdf2f2; padding: 10px; border-radius: 5px; }
        .success { color: #27ae60; background: #f0f9f4; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
</body>
</html>
