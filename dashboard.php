<?php
require_once 'includes/auth.php';
require_login();

// Redirect to role-specific dashboard
$role = get_user_role();

switch ($role) {
    case 'admin':
        header('Location: admin/dashboard.php');
        break;
    case 'teacher':
        header('Location: teacher/dashboard.php');
        break;
    case 'student':
        header('Location: student/dashboard.php');
        break;
    case 'parent':
        header('Location: parent/dashboard.php');
        break;
    default:
        logout_user();
}
exit();
?>