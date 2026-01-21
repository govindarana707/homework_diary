<?php
// Test database connection and check users
require_once 'includes/db.php';

echo "<h2>Database Connection Test</h2>";

// Test connection
if ($conn->connect_error) {
    die("<p style='color: red;'>Connection failed: " . $conn->connect_error . "</p>");
} else {
    echo "<p style='color: green;'>✓ Database connection successful</p>";
}

// Check if users table exists and has data
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✓ Users table exists</p>";
    
    // Check users in database
    $users = $conn->query("SELECT user_id, name, email, role, status FROM users");
    if ($users->num_rows > 0) {
        echo "<h3>Users in Database:</h3>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr>";
        
        while ($user = $users->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $user['user_id'] . "</td>";
            echo "<td>" . htmlspecialchars($user['name']) . "</td>";
            echo "<td>" . htmlspecialchars($user['email']) . "</td>";
            echo "<td>" . htmlspecialchars($user['role']) . "</td>";
            echo "<td>" . htmlspecialchars($user['status']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Test password verification
        echo "<h3>Password Test:</h3>";
        $test_user = $conn->query("SELECT * FROM users WHERE email = 'teacher@homework.com'")->fetch_assoc();
        if ($test_user) {
            echo "<p>Found teacher user: " . htmlspecialchars($test_user['name']) . "</p>";
            
            // Test password verification
            if (password_verify('teacher123', $test_user['password'])) {
                echo "<p style='color: green;'>✓ Password verification successful for 'teacher123'</p>";
            } else {
                echo "<p style='color: red;'>✗ Password verification failed for 'teacher123'</p>";
                echo "<p>Trying 'admin123'...</p>";
                if (password_verify('admin123', $test_user['password'])) {
                    echo "<p style='color: green;'>✓ Password verification successful for 'admin123'</p>";
                } else {
                    echo "<p style='color: red;'>✗ Password verification failed for 'admin123'</p>";
                }
            }
        } else {
            echo "<p style='color: red;'>✗ Teacher user not found</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ No users found in database</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Users table does not exist</p>";
}

// Check other important tables
$tables = ['teachers', 'students', 'classes', 'subjects'];
echo "<h3>Other Tables:</h3>";
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        $count = $conn->query("SELECT COUNT(*) as count FROM $table")->fetch_assoc()['count'];
        echo "<p style='color: green;'>✓ Table '$table' exists ($count records)</p>";
    } else {
        echo "<p style='color: red;'>✗ Table '$table' does not exist</p>";
    }
}

// Test login function
echo "<h3>Login Function Test:</h3>";
require_once 'includes/auth.php';

if (login_user('teacher@homework.com', 'teacher123')) {
    echo "<p style='color: green;'>✓ Login function works with teacher@homework.com / teacher123</p>";
} else {
    echo "<p style='color: red;'>✗ Login function failed with teacher@homework.com / teacher123</p>";
}

if (login_user('admin@homework.com', 'admin123')) {
    echo "<p style='color: green;'>✓ Login function works with admin@homework.com / admin123</p>";
} else {
    echo "<p style='color: red;'>✗ Login function failed with admin@homework.com / admin123</p>";
}

echo "<hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li>1. Make sure XAMPP MySQL is running</li>";
echo "<li>2. Import the database.sql file if not done</li>";
echo "<li>3. Check the database credentials in includes/db.php</li>";
echo "<li>4. Try the credentials shown in the table above</li>";
echo "</ul>";
?>
