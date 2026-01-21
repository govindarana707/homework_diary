<?php
require_once '../includes/auth.php';
require_role('teacher');

$page_title = 'Teacher Dashboard';
include '../includes/header.php';

$teacher_id = get_role_id();
$user = get_user_data();

// Get statistics
$stats = [
    'total_homework' => fetch_single("SELECT COUNT(*) as count FROM homework WHERE teacher_id = $teacher_id")['count'],
    'active_homework' => fetch_single("SELECT COUNT(*) as count FROM homework WHERE teacher_id = $teacher_id AND status = 'active'")['count'],
    'total_submissions' => fetch_single("
        SELECT COUNT(*) as count FROM submissions s
        JOIN homework h ON s.homework_id = h.homework_id
        WHERE h.teacher_id = $teacher_id
    ")['count'],
    'pending_reviews' => fetch_single("
        SELECT COUNT(*) as count FROM submissions s
        JOIN homework h ON s.homework_id = h.homework_id
        WHERE h.teacher_id = $teacher_id AND s.status = 'submitted'
    ")['count'],
];

// Get my classes
$my_classes = fetch_all("
    SELECT DISTINCT c.class_id, c.class_name, c.section
    FROM teacher_classes tc
    JOIN classes c ON tc.class_id = c.class_id
    WHERE tc.teacher_id = $teacher_id
");

// Get recent homework
$recent_homework = fetch_all("
    SELECT h.*, c.class_name, s.subject_name,
           (SELECT COUNT(*) FROM submissions WHERE homework_id = h.homework_id) as total_submissions
    FROM homework h
    JOIN classes c ON h.class_id = c.class_id
    JOIN subjects s ON h.subject_id = s.subject_id
    WHERE h.teacher_id = $teacher_id
    ORDER BY h.created_at DESC
    LIMIT 5
");
?>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <h3 class="sidebar-title">Teacher Panel</h3>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="homework.php" class="nav-link">
                    <i class="fas fa-tasks"></i>
                    <span>My Homework</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="submissions.php" class="nav-link">
                    <i class="fas fa-file-alt"></i>
                    <span>Submissions</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="classes.php" class="nav-link">
                    <i class="fas fa-school"></i>
                    <span>My Classes</span>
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
                <h2>Teacher Dashboard</h2>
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
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-details">
                        <h3>
                            <?php echo $stats['total_homework']; ?>
                        </h3>
                        <p>Total Homework</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3>
                            <?php echo $stats['active_homework']; ?>
                        </h3>
                        <p>Active Homework</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-details">
                        <h3>
                            <?php echo $stats['total_submissions']; ?>
                        </h3>
                        <p>Total Submissions</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon danger">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-details">
                        <h3>
                            <?php echo $stats['pending_reviews']; ?>
                        </h3>
                        <p>Pending Reviews</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt"></i>
                        Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <a href="homework.php?action=create" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Create Homework
                        </a>
                        <a href="submissions.php" class="btn btn-warning">
                            <i class="fas fa-eye"></i>
                            Review Submissions
                        </a>
                        <a href="classes.php" class="btn btn-info">
                            <i class="fas fa-school"></i>
                            View Classes
                        </a>
                    </div>
                </div>
            </div>

            <!-- My Classes -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-school"></i>
                        My Classes
                    </h3>
                </div>
                <div class="card-body">
                    <div
                        style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                        <?php foreach ($my_classes as $class): ?>
                            <div
                                style="background: var(--light); padding: 1.5rem; border-radius: var(--radius-lg); text-align: center;">
                                <i class="fas fa-school"
                                    style="font-size: 2rem; color: var(--primary); margin-bottom: 0.5rem;"></i>
                                <h4 style="margin: 0.5rem 0;">
                                    <?php echo htmlspecialchars($class['class_name']); ?>
                                </h4>
                                <p style="color: var(--gray); margin: 0;">Section
                                    <?php echo htmlspecialchars($class['section']); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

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
                                    <th>Submissions</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recent_homework)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No homework found</td>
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
                                                <?php echo $hw['total_submissions']; ?>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge badge-<?php echo $hw['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                    <?php echo ucfirst($hw['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="homework.php?view=<?php echo $hw['homework_id']; ?>"
                                                    class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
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
    </main>
</div>

<?php include '../includes/footer.php'; ?>