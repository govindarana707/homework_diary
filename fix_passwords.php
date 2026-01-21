<?php
/**
 * Fix Password Hashes for Sample Data
 * 
 * This script updates all sample user passwords to use the correct PHP password_hash()
 */

require_once 'includes/db.php';

echo "<h2>Fixing Password Hashes for Sample Data</h2>\n";

try {
    // Get all users except admin (user_id = 1)
    $users = fetch_all("SELECT user_id, email, role FROM users WHERE user_id > 1");
    
    if (empty($users)) {
        echo "<p>No users found to update. Make sure sample data is installed first.</p>\n";
        echo "<p><a href='install_sample_data.php'>Install Sample Data</a></p>\n";
        exit;
    }
    
    echo "<h3>Updating passwords for " . count($users) . " users...</h3>\n";
    
    // Hash the password using your system's method
    $password = 'password';
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    echo "<p>Using password hash: " . substr($hashed_password, 0, 20) . "...</p>\n";
    
    // Update all users with the correct password hash
    $sql = "UPDATE users SET password = '$hashed_password' WHERE user_id > 1";
    
    if (query($sql)) {
        echo "<p class='success'>✓ All passwords updated successfully!</p>\n";
        
        echo "<h3>Updated Login Credentials:</h3>\n";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>\n";
        echo "<tr><th>Email</th><th>Role</th><th>Password</th></tr>\n";
        
        foreach ($users as $user) {
            echo "<tr>\n";
            echo "<td>" . htmlspecialchars($user['email']) . "</td>\n";
            echo "<td>" . htmlspecialchars($user['role']) . "</td>\n";
            echo "<td>password</td>\n";
            echo "</tr>\n";
        }
        echo "</table>\n";
        
        echo "<h3>Quick Test Logins:</h3>\n";
        echo "<ul>\n";
        echo "<li><strong>Student:</strong> emma.johnson@student.com / password</li>\n";
        echo "<li><strong>Teacher:</strong> sarah.williams@school.com / password</li>\n";
        echo "<li><strong>Parent:</strong> john.johnson@email.com / password</li>\n";
        echo "<li><strong>Admin:</strong> admin@homework.com / password</li>\n";
        echo "</ul>\n";
        
        echo "<p><a href='index.php'>Go to Login Page</a></p>\n";
        
    } else {
        echo "<p class='error'>✗ Failed to update passwords.</p>\n";
    }
    
} catch (Exception $e) {
    echo "<p class='error'>Error: " . $e->getMessage() . "</p>\n";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fix Password Hashes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        h3 { color: #27ae60; }
        table { background: #f8f9fa; margin: 10px 0; }
        th { background: #3498db; color: white; padding: 8px; }
        td { padding: 8px; border: 1px solid #ddd; }
        .success { color: #27ae60; background: #f0f9f4; padding: 10px; border-radius: 5px; }
        .error { color: #e74c3c; background: #fdf2f2; padding: 10px; border-radius: 5px; }
        ul { background: #f8f9fa; padding: 15px; border-radius: 5px; }
        li { margin: 5px 0; }
    </style>
</head>
<body>
</body>
</html>
