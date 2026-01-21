<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Online Homework Diary System</title>
    <meta name="description"
        content="Secure login portal for Online Homework Diary System - Teachers, Students, Parents, and Administrators">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h1 class="login-title">Welcome Back</h1>
                <p class="login-subtitle">Online Homework Diary System</p>
            </div>

            <?php
            session_start();
            require_once 'includes/db.php';
            require_once 'includes/auth.php';

            // Redirect if already logged in
            if (is_logged_in()) {
                header('Location: dashboard.php');
                exit();
            }

            $error = '';
            $success = '';

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $email = sanitize($_POST['email']);
                $password = $_POST['password'];

                if (empty($email) || empty($password)) {
                    $error = 'Please enter both email and password';
                } else {
                    if (login_user($email, $password)) {
                        header('Location: dashboard.php');
                        exit();
                    } else {
                        $error = 'Invalid email or password';
                    }
                }
            }

            if (isset($_GET['logout'])) {
                $success = 'You have been logged out successfully';
            }
            ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="loginForm">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email"
                            required autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Enter your password" required autocomplete="current-password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </button>
            </form>

            <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px solid var(--light);">
                <p style="text-align: center; color: var(--gray); font-size: 0.9rem; margin-bottom: 1rem;">
                    <strong>Demo Accounts:</strong>
                </p>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.5rem; font-size: 0.85rem;">
                    <div style="background: #f8fafc; padding: 0.75rem; border-radius: var(--radius);">
                        <strong style="color: var(--admin-color);">Admin:</strong><br>
                        admin@homework.com
                    </div>
                    <div style="background: #f8fafc; padding: 0.75rem; border-radius: var(--radius);">
                        <strong style="color: var(--teacher-color);">Teacher:</strong><br>
                        teacher@homework.com
                    </div>
                    <div style="background: #f8fafc; padding: 0.75rem; border-radius: var(--radius);">
                        <strong style="color: var(--student-color);">Student:</strong><br>
                        student@homework.com
                    </div>
                    <div style="background: #f8fafc; padding: 0.75rem; border-radius: var(--radius);">
                        <strong style="color: var(--parent-color);">Parent:</strong><br>
                        parent@homework.com
                    </div>
                </div>
                <p style="text-align: center; color: var(--gray); font-size: 0.85rem; margin-top: 0.75rem;">
                    All passwords: <code
                        style="background: #e2e8f0; padding: 0.25rem 0.5rem; border-radius: 4px;">admin123</code>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Add loading state to form
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            const btn = this.querySelector('button[type="submit"]');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing in...';
            btn.disabled = true;
        });
    </script>
</body>

</html>