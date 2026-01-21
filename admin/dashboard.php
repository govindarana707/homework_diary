<?php
require_once '../includes/auth.php';
require_role('admin');

$page_title = 'Admin Dashboard';
include '../includes/header.php';

// Get statistics
$stats = [
    'total_teachers' => fetch_single("SELECT COUNT(*) as count FROM teachers")['count'],
    'total_students' => fetch_single("SELECT COUNT(*) as count FROM students")['count'],
    'total_parents' => fetch_single("SELECT COUNT(*) as count FROM parents")['count'],
    'total_homework' => fetch_single("SELECT COUNT(*) as count FROM homework WHERE status = 'active'")['count'],
    'total_classes' => fetch_single("SELECT COUNT(*) as count FROM classes")['count'],
    'total_subjects' => fetch_single("SELECT COUNT(*) as count FROM subjects")['count'],
];

// Get recent homework
$recent_homework = fetch_all("
    SELECT h.*, t.name as teacher_name, c.class_name, s.subject_name
    FROM homework h
    JOIN teachers te ON h.teacher_id = te.teacher_id
    JOIN users t ON te.user_id = t.user_id
    JOIN classes c ON h.class_id = c.class_id
    JOIN subjects s ON h.subject_id = s.subject_id
    ORDER BY h.created_at DESC
    LIMIT 5
");

// Get recent submissions
$recent_submissions = fetch_all("
    SELECT sub.*, h.title as homework_title, u.name as student_name
    FROM submissions sub
    JOIN homework h ON sub.homework_id = h.homework_id
    JOIN students st ON sub.student_id = st.student_id
    JOIN users u ON st.user_id = u.user_id
    ORDER BY sub.submitted_at DESC
    LIMIT 5
");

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
                <a href="dashboard.php" class="nav-link active">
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
                <a href="homework.php" class="nav-link">
                    <i class="fas fa-tasks"></i>
                    <span>All Homework</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="reports.php" class="nav-link">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="settings.php" class="nav-link">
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
                <button class="sidebar-toggle"
                    style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--dark); margin-right: 1rem;">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>Dashboard Overview</h2>
            </div>
            <div class="topbar-right">
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <h4>
                            <?php echo htmlspecialchars($user['name']); ?>
                        </h4>
                        <p>
                            <?php echo ucfirst($user['role']); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-details">
                        <h3>
                            <?php echo $stats['total_teachers']; ?>
                        </h3>
                        <p>Total Teachers</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-details">
                        <h3>
                            <?php echo $stats['total_students']; ?>
                        </h3>
                        <p>Total Students</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-details">
                        <h3>
                            <?php echo $stats['total_parents']; ?>
                        </h3>
                        <p>Total Parents</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon danger">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-details">
                        <h3>
                            <?php echo $stats['total_homework']; ?>
                        </h3>
                        <p>Active Homework</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="stat-details">
                        <h3>
                            <?php echo $stats['total_classes']; ?>
                        </h3>
                        <p>Total Classes</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-details">
                        <h3>
                            <?php echo $stats['total_subjects']; ?>
                        </h3>
                        <p>Total Subjects</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 1.5rem;">
                <!-- Recent Homework -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-tasks"></i>
                            Recent Homework
                        </h3>
                        <a href="homework.php" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Class</th>
                                        <th>Subject</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($recent_homework)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center">No homework found</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($recent_homework as $hw): ?>
                                            <tr>
                                                <td>
                                                    <?php echo htmlspecialchars($hw['title']); ?>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($hw['class_name']); ?>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($hw['subject_name']); ?>
                                                </td>
                                                <td>
                                                    <?php echo date('M d, Y', strtotime($hw['due_date'])); ?>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-<?php echo $hw['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                        <?php echo ucfirst($hw['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Submissions -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-file-alt"></i>
                            Recent Submissions
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Homework</th>
                                        <th>Submitted</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($recent_submissions)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">No submissions found</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($recent_submissions as $sub): ?>
                                            <tr>
                                                <td>
                                                    <?php echo htmlspecialchars($sub['student_name']); ?>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($sub['homework_title']); ?>
                                                </td>
                                                <td>
                                                    <?php echo $sub['submitted_at'] ? date('M d, Y', strtotime($sub['submitted_at'])) : 'Not submitted'; ?>
                                                </td>
                                                <td>
                                                    <span class="badge badge-<?php
                                                    echo $sub['status'] === 'submitted' ? 'success' :
                                                        ($sub['status'] === 'reviewed' ? 'info' : 'warning');
                                                    ?>">
                                                        <?php echo ucfirst($sub['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>