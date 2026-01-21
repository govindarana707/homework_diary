<?php
require_once 'includes/db.php';

// Hash the password
$password = 'diamond';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Adding Diamond Teacher Account</h2>";

// Insert user record
$sql = "INSERT INTO users (name, email, password, role, status) VALUES 
        ('Diamond Teacher', 'diamond@homework.com', '$hashed_password', 'teacher', 'active')";

if (query($sql)) {
    $user_id = last_insert_id();
    echo "<p style='color: green;'>✓ User created successfully with ID: $user_id</p>";
    
    // Insert teacher record
    $teacher_sql = "INSERT INTO teachers (user_id, phone, qualification, specialization) VALUES 
                    ($user_id, '9876543215', 'M.Ed', 'General Teaching')";
    
    if (query($teacher_sql)) {
        $teacher_id = last_insert_id();
        echo "<p style='color: green;'>✓ Teacher record created successfully with ID: $teacher_id</p>";
        
        // Assign to a class and subject (Class 1, Mathematics)
        $assignment_sql = "INSERT INTO teacher_classes (teacher_id, class_id, subject_id) VALUES 
                          ($teacher_id, 1, 1)";
        
        if (query($assignment_sql)) {
            echo "<p style='color: green;'>✓ Teacher assigned to Class 1 - Mathematics successfully</p>";
        } else {
            echo "<p style='color: orange;'>⚠ Teacher created but not assigned to class</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Failed to create teacher record</p>";
    }
    
    echo "<hr>";
    echo "<h3>Login Credentials:</h3>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td><strong>Email:</strong></td><td>diamond@homework.com</td></tr>";
    echo "<tr><td><strong>Password:</strong></td><td>diamond</td></tr>";
    echo "<tr><td><strong>Name:</strong></td><td>Diamond Teacher</td></tr>";
    echo "<tr><td><strong>Role:</strong></td><td>Teacher</td></tr>";
    echo "<tr><td><strong>Assigned Class:</strong></td><td>Class 1</td></tr>";
    echo "<tr><td><strong>Assigned Subject:</strong></td><td>Mathematics</td></tr>";
    echo "</table>";
    
    echo "<hr>";
    echo "<h3>Test Login:</h3>";
    echo "<p>You can now login at: <a href='login.php'>http://localhost/homework/login.php</a></p>";
    echo "<p><strong>Email:</strong> diamond@homework.com</p>";
    echo "<p><strong>Password:</strong> diamond</p>";
    
    // Test the login
    require_once 'includes/auth.php';
    if (login_user('diamond@homework.com', 'diamond')) {
        echo "<p style='color: green;'>✓ Login test successful!</p>";
    } else {
        echo "<p style='color: red;'>✗ Login test failed</p>";
    }
    
} else {
    echo "<p style='color: red;'>✗ Failed to create user. Email might already exist.</p>";
    
    // Check if user already exists
    $existing = fetch_single("SELECT * FROM users WHERE email = 'diamond@homework.com'");
    if ($existing) {
        echo "<p>User already exists:</p>";
        echo "<ul>";
        echo "<li>Name: " . htmlspecialchars($existing['name']) . "</li>";
        echo "<li>Email: " . htmlspecialchars($existing['email']) . "</li>";
        echo "<li>Role: " . htmlspecialchars($existing['role']) . "</li>";
        echo "<li>Status: " . htmlspecialchars($existing['status']) . "</li>";
        echo "</ul>";
        
        // Test if existing password works
        if (password_verify('diamond', $existing['password'])) {
            echo "<p style='color: green;'>✓ Existing account password is correct. You can login!</p>";
        } else {
            echo "<p style='color: red;'>✗ Existing account has different password</p>";
        }
    }
}

echo "<hr>";
echo "<p><a href='login.php'>Go to Login Page</a></p>";
?>
