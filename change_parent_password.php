<?php
/**
 * Change Parent Password to 'diamond'
 */

require_once 'includes/db.php';
require_once 'includes/auth.php';

// New password
$new_password = hash_password('diamond');

// Update parent password
$sql = "UPDATE users SET password = '$new_password' WHERE email = 'parent@homework.com' AND role = 'parent'";

if (query($sql)) {
    echo "<div style='font-family: Inter, sans-serif; max-width: 500px; margin: 50px auto; padding: 30px; background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);'>";
    echo "<div style='text-align: center; margin-bottom: 20px;'>";
    echo "<div style='width: 60px; height: 60px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 15px;'>";
    echo "<i class='fas fa-check' style='color: white; font-size: 24px;'></i>";
    echo "</div>";
    echo "<h2 style='color: #1e293b; margin: 0;'>Password Updated!</h2>";
    echo "</div>";
    echo "<div style='background: #f1f5f9; padding: 20px; border-radius: 10px; margin-bottom: 20px;'>";
    echo "<p style='margin: 0 0 10px 0; color: #64748b;'><strong>Account:</strong> Parent</p>";
    echo "<p style='margin: 0 0 10px 0; color: #64748b;'><strong>Email:</strong> parent@homework.com</p>";
    echo "<p style='margin: 0; color: #64748b;'><strong>New Password:</strong> diamond</p>";
    echo "</div>";
    echo "<a href='login.php' style='display: block; text-align: center; padding: 12px 20px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; text-decoration: none; border-radius: 8px; font-weight: 600;'>Go to Login</a>";
    echo "</div>";
    echo "<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>";
} else {
    echo "<div style='font-family: Inter, sans-serif; max-width: 500px; margin: 50px auto; padding: 30px; background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);'>";
    echo "<h2 style='color: #ef4444;'>Error!</h2>";
    echo "<p>Failed to update password: " . $conn->error . "</p>";
    echo "</div>";
}
?>
