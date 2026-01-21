<?php
require_once '../includes/auth.php';
require_role('student');

$page_title = 'Student Dashboard';
include '../includes/header.php';

$student_id = get_role_id();
$user = get_user_data();

// Get student info
$student_info = fetch_single("
    SELECT s.*, c.class_name, c.section
    FROM students s
    JOIN classes c ON s.class_id = c.class_id
    WHERE s.student_id = $student_id
");

// Handle case where student info is not found
if (!$student_info) {
    // Try to get student info from user_id
    $user_id = get_user_id();
    $student_info = fetch_single("
        SELECT s.*, c.class_name, c.section
        FROM students s
        JOIN classes c ON s.class_id = c.class_id
        WHERE s.user_id = $user_id
    ");
}

$class_id = $student_info ? $student_info['class_id'] : 0;

// Get statistics (only if we have class_id)
if ($class_id > 0) {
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
} else {
    $stats = [
        'total_homework' => 0,
        'submitted' => 0,
        'pending' => 0,
        'reviewed' => 0,
    ];
}

// Get recent homework
$recent_homework = [];
if ($class_id > 0) {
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
}

?>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h3 class="sidebar-title">Student Panel</h3>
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
                    <span>My Submissions</span>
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
                <h2>Student Dashboard</h2>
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
                            <?php 
                            if ($student_info) {
                                echo htmlspecialchars($student_info['class_name'] . ' ' . ($student_info['section'] ?? '')) . ' - Roll: ' . htmlspecialchars($student_info['roll_number'] ?? 'N/A');
                            } else {
                                echo 'Student information not found';
                            }
                            ?>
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

            <!-- My Homework -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks"></i>
                        My Homework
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
                                    <th>Actions</th>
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
                                                <a href="homework.php?view=<?php echo $hw['homework_id']; ?>"
                                                    class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if (!$hw['submission_id']): ?>
                                                    <a href="homework.php?submit=<?php echo $hw['homework_id']; ?>"
                                                        class="btn btn-sm btn-success">
                                                        <i class="fas fa-upload"></i>
                                                    </a>
                                                <?php endif; ?>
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