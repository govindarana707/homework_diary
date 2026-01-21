<?php
require_once '../includes/auth.php';
require_role('parent');

$page_title = 'Parent Dashboard';
include '../includes/header.php';

$parent_id = get_role_id();
$user = get_user_data();

// Get children
$children = fetch_all("
    SELECT s.*, u.name, c.class_name, c.section
    FROM students s
    JOIN users u ON s.user_id = u.user_id
    JOIN classes c ON s.class_id = c.class_id
    WHERE s.parent_id = $parent_id
");

// Get first child for overview (can be enhanced to select specific child)
$selected_student = $children[0] ?? null;

if ($selected_student) {
    $student_id = $selected_student['student_id'];
    $class_id = $selected_student['class_id'];

    // Get statistics for selected child
    $stats = [
        'total_homework' => fetch_single("SELECT COUNT(*) as count FROM homework WHERE class_id = $class_id AND status = 'active'")['count'],
        'submitted' => fetch_single("SELECT COUNT(*) as count FROM submissions WHERE student_id = $student_id AND status IN ('submitted', 'reviewed')")['count'],
        'pending' => fetch_single("
            SELECT COUNT(*) as count FROM homework h
            LEFT JOIN submissions s ON h.homework_id = s.homework_id AND s.student_id = $student_id
            WHERE h.class_id = $class_id AND h.status = 'active' AND s.submission_id IS NULL
        ")['count'],
        'reviewed' => fetch_single("SELECT COUNT(*) as count FROM submissions WHERE student_id = $student_id AND status = 'reviewed'")['count'],
    ];

    // Get recent homework
    $recent_homework = fetch_all("
        SELECT h.*, s.subject_name,
               sub.submission_id, sub.status as submission_status, sub.submitted_at, sub.grade, sub.remarks
        FROM homework h
        JOIN subjects s ON h.subject_id = s.subject_id
        LEFT JOIN submissions sub ON h.homework_id = sub.homework_id AND sub.student_id = $student_id
        WHERE h.class_id = $class_id AND h.status = 'active'
        ORDER BY h.due_date ASC
        LIMIT 10
    ");
} else {
    $stats = ['total_homework' => 0, 'submitted' => 0, 'pending' => 0, 'reviewed' => 0];
    $recent_homework = [];
}
?>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="sidebar-title">Parent Panel</h3>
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
                    <span>Child's Homework</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="progress.php" class="nav-link">
                    <i class="fas fa-chart-line"></i>
                    <span>Progress Report</span>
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
                <h2>Parent Dashboard</h2>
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
            <?php if (empty($children)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    No children linked to your account. Please contact the administrator.
                </div>
            <?php else: ?>
                <!-- Children Cards -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-child"></i>
                            My Children
                        </h3>
                    </div>
                    <div class="card-body">
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem;">
                            <?php foreach ($children as $child): ?>
                                <div
                                    style="background: var(--light); padding: 1.5rem; border-radius: var(--radius-lg); text-align: center;">
                                    <div
                                        style="width: 60px; height: 60px; border-radius: 50%; background: var(--gradient-success); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white; font-size: 1.5rem; font-weight: 700;">
                                        <?php echo strtoupper(substr($child['name'], 0, 1)); ?>
                                    </div>
                                    <h4 style="margin: 0.5rem 0;">
                                        <?php echo htmlspecialchars($child['name']); ?>
                                    </h4>
                                    <p style="color: var(--gray); margin: 0;">
                                        <?php echo htmlspecialchars($child['class_name']); ?>
                                    </p>
                                    <p style="color: var(--gray); margin: 0; font-size: 0.9rem;">Roll:
                                        <?php echo htmlspecialchars($child['roll_number']); ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <?php if ($selected_student): ?>
                    <!-- Statistics for Selected Child -->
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
                                    <?php echo $stats['submitted']; ?>
                                </h3>
                                <p>Submitted</p>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-details">
                                <h3>
                                    <?php echo $stats['pending']; ?>
                                </h3>
                                <p>Pending</p>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon danger">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="stat-details">
                                <h3>
                                    <?php echo $stats['reviewed']; ?>
                                </h3>
                                <p>Reviewed</p>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Homework -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-tasks"></i>
                                Recent Homework -
                                <?php echo htmlspecialchars($selected_student['name']); ?>
                            </h3>
                            <a href="homework.php" class="btn btn-sm btn-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Subject</th>
                                            <th>Due Date</th>
                                            <th>Status</th>
                                            <th>Grade</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($recent_homework)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center">No homework found</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($recent_homework as $hw): ?>
                                                <tr>
                                                    <td>
                                                        <?php echo htmlspecialchars($hw['title']); ?>
                                                    </td>
                                                    <td>
                                                        <?php echo htmlspecialchars($hw['subject_name']); ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $due_date = strtotime($hw['due_date']);
                                                        $is_overdue = $due_date < time() && !$hw['submission_id'];
                                                        echo date('M d, Y', $due_date);
                                                        if ($is_overdue) {
                                                            echo ' <span class="badge badge-danger">Overdue</span>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($hw['submission_id']): ?>
                                                            <span class="badge badge-<?php
                                                            echo $hw['submission_status'] === 'reviewed' ? 'info' : 'success';
                                                            ?>">
                                                                <?php echo ucfirst($hw['submission_status']); ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge badge-warning">Not Submitted</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $hw['grade'] ? htmlspecialchars($hw['grade']) : '-'; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $hw['remarks'] ? htmlspecialchars(substr($hw['remarks'], 0, 50)) . '...' : '-'; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php include '../includes/footer.php'; ?>