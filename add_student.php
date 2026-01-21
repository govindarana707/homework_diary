<?php
/**
 * Add Diamond Student Account
 */

require_once 'includes/db.php';
require_once 'includes/auth.php';

// Student details
$name = 'Diamond';
$email = 'diamond@homework.com';
$password = hash_password('diamond');
$class_id = 1; // Class 1
$roll_number = 'STU002';

// Insert user
$sql = "INSERT INTO users (name, email, password, role, status) 
        VALUES ('$name', '$email', '$password', 'student', 'active')";

if (query($sql)) {
    $user_id = last_insert_id();
    echo "✓ User created successfully (ID: $user_id)<br>";

    // Insert student
    $sql = "INSERT INTO students (user_id, class_id, roll_number, admission_date) 
            VALUES ($user_id, $class_id, '$roll_number', CURDATE())";

    if (query($sql)) {
        $student_id = last_insert_id();
        echo "✓ Student record created successfully (ID: $student_id)<br>";
        echo "<br><strong>Student Account Created!</strong><br>";
        echo "Name: Diamond<br>";
        echo "Email: diamond@homework.com<br>";
        echo "Password: diamond<br>";
        echo "Class: Class 1<br>";
        echo "Roll Number: STU002<br>";
        echo "<br><a href='login.php' style='display: inline-block; padding: 10px 20px; background: #10b981; color: white; text-decoration: none; border-radius: 5px;'>Go to Login</a>";
    } else {
        echo "✗ Error creating student record: " . $conn->error;
    }
} else {
    echo "✗ Error creating user: " . $conn->error;
}
?>