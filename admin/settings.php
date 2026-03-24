<?php
require_once '../includes/auth.php';
require_role('admin');

$page_title = 'Settings';
include '../includes/header.php';

$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'general':
                // General settings
                $school_name = sanitize($_POST['school_name'] ?? '');
                $school_email = sanitize($_POST['school_email'] ?? '');
                $school_phone = sanitize($_POST['school_phone'] ?? '');
                $school_address = sanitize($_POST['school_address'] ?? '');
                $timezone = sanitize($_POST['timezone'] ?? 'Asia/Kathmandu');
                
                // Store settings in session for demo (in production, use database)
                $_SESSION['settings'] = [
                    'school_name' => $school_name,
                    'school_email' => $school_email,
                    'school_phone' => $school_phone,
                    'school_address' => $school_address,
                    'timezone' => $timezone
                ];
                
                $success = 'General settings updated successfully';
                break;
                
            case 'notifications':
                $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
                $sms_notifications = isset($_POST['sms_notifications']) ? 1 : 0;
                $homework_reminders = isset($_POST['homework_reminders']) ? 1 : 0;
                
                $_SESSION['notification_settings'] = [
                    'email_notifications' => $email_notifications,
                    'sms_notifications' => $sms_notifications,
                    'homework_reminders' => $homework_reminders
                ];
                
                $success = 'Notification settings updated successfully';
                break;
                
            case 'security':
                $current_password = $_POST['current_password'] ?? '';
                $new_password = $_POST['new_password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';
                
                if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                    $error = 'All password fields are required';
                } elseif ($new_password !== $confirm_password) {
                    $error = 'New password and confirmation do not match';
                } elseif (strlen($new_password) < 6) {
                    $error = 'New password must be at least 6 characters';
                } else {
                    // Verify current password
                    $user_id = get_user_id();
                    $user = fetch_single("SELECT password FROM users WHERE user_id = $user_id");
                    
                    if ($user && password_verify($current_password, $user['password'])) {
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        query("UPDATE users SET password = '$hashed_password' WHERE user_id = $user_id");
                        $success = 'Password changed successfully';
                    } else {
                        $error = 'Current password is incorrect';
                    }
                }
                break;
        }
    }
}

// Get current settings
$settings = $_SESSION['settings'] ?? [
    'school_name' => 'Online Homework Diary System',
    'school_email' => 'admin@school.com',
    'school_phone' => '01-4567890',
    'school_address' => 'Kathmandu, Nepal',
    'timezone' => 'Asia/Kathmandu'
];

$notification_settings = $_SESSION['notification_settings'] ?? [
    'email_notifications' => 1,
    'sms_notifications' => 0,
    'homework_reminders' => 1
];

$user = get_user_data();
?>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h3 class="sidebar-title">Admin Panel</h3>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="teachers.php" class="nav-link">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>Teachers</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="students.php" class="nav-link">
                    <i class="fas fa-user-graduate"></i>
                    <span>Students</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="parents.php" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Parents</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="classes.php" class="nav-link">
                    <i class="fas fa-school"></i>
                    <span>Classes</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="subjects.php" class="nav-link">
                    <i class="fas fa-book"></i>
                    <span>Subjects</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="settings.php" class="nav-link active">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="/homework/logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--dark); margin-right: 1rem;">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>Settings</h2>
            </div>
            <div class="topbar-right">
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p><?php echo ucfirst($user['role']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Settings Grid -->
            <div class="settings-grid">
                <!-- General Settings -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle"></i>
                            General Settings
                        </h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="general">
                            
                            <div class="form-group">
                                <label class="form-label">School Name</label>
                                <input type="text" name="school_name" class="form-control" 
                                    value="<?php echo htmlspecialchars($settings['school_name']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">School Email</label>
                                <input type="email" name="school_email" class="form-control" 
                                    value="<?php echo htmlspecialchars($settings['school_email']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">School Phone</label>
                                <input type="text" name="school_phone" class="form-control" 
                                    value="<?php echo htmlspecialchars($settings['school_phone']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">School Address</label>
                                <textarea name="school_address" class="form-control" rows="2"><?php echo htmlspecialchars($settings['school_address']); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Timezone</label>
                                <select name="timezone" class="form-control">
                                    <option value="Asia/Kathmandu" <?php echo $settings['timezone'] === 'Asia/Kathmandu' ? 'selected' : ''; ?>>Asia/Kathmandu (Nepal)</option>
                                    <option value="Asia/Delhi" <?php echo $settings['timezone'] === 'Asia/Delhi' ? 'selected' : ''; ?>>Asia/Delhi (India)</option>
                                    <option value="Asia/Dhaka" <?php echo $settings['timezone'] === 'Asia/Dhaka' ? 'selected' : ''; ?>>Asia/Dhaka (Bangladesh)</option>
                                    <option value="UTC" <?php echo $settings['timezone'] === 'UTC' ? 'selected' : ''; ?>>UTC</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Save General Settings
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Notification Settings -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-bell"></i>
                            Notifications
                        </h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="notifications">

                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="email_notifications" 
                                        <?php echo $notification_settings['email_notifications'] ? 'checked' : ''; ?>>
                                    <span>Enable Email Notifications</span>
                                </label>
                            </div>

                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="sms_notifications" 
                                        <?php echo $notification_settings['sms_notifications'] ? 'checked' : ''; ?>>
                                    <span>Enable SMS Notifications</span>
                                </label>
                            </div>

                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="homework_reminders" 
                                        <?php echo $notification_settings['homework_reminders'] ? 'checked' : ''; ?>>
                                    <span>Send Homework Reminders</span>
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Save Notification Settings
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Change Password -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-lock"></i>
                            Security
                        </h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="security">

                            <div class="form-group">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-key"></i>
                                Change Password
                            </button>
                        </form>
                    </div>
                </div>

                <!-- System Info -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-server"></i>
                            System Information
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">PHP Version</span>
                                <span class="info-value"><?php echo phpversion(); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">MySQL Version</span>
                                <span class="info-value">
                                    <?php 
                                    $mysql_ver = fetch_single("SELECT VERSION() as version");
                                    echo $mysql_ver['version'] ?? 'Unknown';
                                    ?>
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Server Time</span>
                                <span class="info-value"><?php echo date('Y-m-d H:i:s'); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Timezone</span>
                                <span class="info-value"><?php echo date_default_timezone_get(); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
.settings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 1.5rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    padding: 0.5rem 0;
}

.checkbox-label input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.info-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--gray-light);
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    color: var(--gray);
    font-weight: 500;
}

.info-value {
    color: var(--dark);
    font-weight: 600;
}

@media (max-width: 768px) {
    .settings-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.querySelector('.sidebar-toggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('collapsed');
});
</script>

<?php include '../includes/footer.php'; ?>
