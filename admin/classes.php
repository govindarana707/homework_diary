<?php
require_once '../includes/auth.php';
require_role('admin');

$page_title = 'Manage Classes';
include '../includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $class_name = sanitize($_POST['class_name']);
                $section = sanitize($_POST['section']);
                $academic_year = sanitize($_POST['academic_year']);

                $sql = "INSERT INTO classes (class_name, section, academic_year) 
                        VALUES ('$class_name', '$section', '$academic_year')";
                if (query($sql)) {
                    $success = 'Class added successfully';
                } else {
                    $error = 'Failed to add class. Class name may already exist.';
                }
                break;

            case 'edit':
                $class_id = (int) $_POST['class_id'];
                $class_name = sanitize($_POST['class_name']);
                $section = sanitize($_POST['section']);
                $academic_year = sanitize($_POST['academic_year']);

                $sql = "UPDATE classes SET class_name = '$class_name', section = '$section', 
                        academic_year = '$academic_year' WHERE class_id = $class_id";
                if (query($sql)) {
                    $success = 'Class updated successfully';
                } else {
                    $error = 'Failed to update class';
                }
                break;

            case 'delete':
                $class_id = (int) $_POST['class_id'];
                
                // Check if class has students
                $student_check = fetch_single("SELECT COUNT(*) as count FROM students WHERE class_id = $class_id");
                if ($student_check['count'] > 0) {
                    $error = 'Cannot delete class. It has ' . $student_check['count'] . ' student(s) enrolled.';
                } else {
                    $sql = "DELETE FROM classes WHERE class_id = $class_id";
                    if (query($sql)) {
                        $success = 'Class deleted successfully';
                    } else {
                        $error = 'Failed to delete class';
                    }
                }
                break;

            case 'bulk_delete':
                if (!empty($_POST['class_ids'])) {
                    $ids = implode(',', array_map('intval', $_POST['class_ids']));
                    
                    // Check for students in any of these classes
                    $student_check = fetch_single("SELECT COUNT(*) as count FROM students WHERE class_id IN ($ids)");
                    if ($student_check['count'] > 0) {
                        $error = 'Cannot delete selected classes. Some have enrolled students.';
                    } else {
                        $sql = "DELETE FROM classes WHERE class_id IN ($ids)";
                        query($sql);
                        $success = 'Selected classes deleted successfully';
                    }
                }
                break;

            case 'add_subject':
                $class_id = (int) $_POST['class_id'];
                $subject_name = sanitize($_POST['subject_name']);
                $subject_code = sanitize($_POST['subject_code']);

                $sql = "INSERT INTO subjects (subject_name, subject_code, class_id) 
                        VALUES ('$subject_name', '$subject_code', $class_id)";
                if (query($sql)) {
                    $success = 'Subject added successfully';
                } else {
                    $error = 'Failed to add subject';
                }
                break;

            case 'delete_subject':
                $subject_id = (int) $_POST['subject_id'];
                $sql = "DELETE FROM subjects WHERE subject_id = $subject_id";
                if (query($sql)) {
                    $success = 'Subject deleted successfully';
                } else {
                    $error = 'Failed to delete subject';
                }
                break;
        }
    }
}

// Get filter parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$year_filter = isset($_GET['year']) ? sanitize($_GET['year']) : '';
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Build WHERE clause
$where = [];
if ($search) {
    $where[] = "(c.class_name LIKE '%$search%' OR c.section LIKE '%$search%')";
}
if ($year_filter) {
    $where[] = "c.academic_year = '$year_filter'";
}
$where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$count_sql = "SELECT COUNT(*) as count FROM classes c $where_sql";
$total = fetch_single($count_sql)['count'];
$total_pages = ceil($total / $per_page);

// Get classes with pagination and additional info
$classes = fetch_all("
    SELECT c.*, 
           COUNT(DISTINCT s.student_id) as student_count,
           COUNT(DISTINCT sub.subject_id) as subject_count,
           COUNT(DISTINCT tc.teacher_id) as teacher_count
    FROM classes c
    LEFT JOIN students s ON c.class_id = s.class_id
    LEFT JOIN subjects sub ON c.class_id = sub.class_id
    LEFT JOIN teacher_classes tc ON c.class_id = tc.class_id
    $where_sql
    GROUP BY c.class_id
    ORDER BY c.class_id DESC
    LIMIT $per_page OFFSET $offset
");

// Get all academic years for filter
$academic_years = fetch_all("SELECT DISTINCT academic_year FROM classes WHERE academic_year IS NOT NULL ORDER BY academic_year DESC");

// Get statistics
$stats = [
    'total' => fetch_single("SELECT COUNT(*) as count FROM classes")['count'],
    'total_students' => fetch_single("SELECT COUNT(*) as count FROM students")['count'],
    'total_subjects' => fetch_single("SELECT COUNT(*) as count FROM subjects")['count'],
    'current_year' => fetch_single("SELECT academic_year FROM classes ORDER BY class_id DESC LIMIT 1")['academic_year'] ?? date('Y') . '-' . (date('Y') + 1),
];

$user = get_user_data();
?>

<style>
    .filter-bar {
        background: white;
        padding: 1.5rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        margin-bottom: 1.5rem;
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: end;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--dark);
        font-size: 0.9rem;
    }

    .filter-group select,
    .filter-group input {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #e2e8f0;
        border-radius: var(--radius);
        font-size: 0.95rem;
        transition: var(--transition);
    }

    .filter-group select:focus,
    .filter-group input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--gradient-primary);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: var(--radius-lg);
        background: var(--gradient-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.75rem;
        margin-bottom: 1rem;
    }

    .stat-card.success .stat-icon {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .stat-card.warning .stat-icon {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .stat-card.info .stat-icon {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: var(--gray);
        font-size: 0.9rem;
        font-weight: 500;
    }

    .class-card {
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        transition: var(--transition);
        border-left: 4px solid transparent;
    }

    .class-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        border-left-color: var(--primary);
    }

    .class-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f1f5f9;
    }

    .class-title-section {
        flex: 1;
    }

    .class-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.25rem;
    }

    .class-meta {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        margin-top: 0.5rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--gray);
        font-size: 0.9rem;
    }

    .meta-item i {
        color: var(--primary);
    }

    .class-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .class-stat {
        text-align: center;
        padding: 0.75rem;
        background: #f8fafc;
        border-radius: var(--radius);
    }

    .class-stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary);
    }

    .class-stat-label {
        font-size: 0.85rem;
        color: var(--gray);
        margin-top: 0.25rem;
    }

    .class-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .subjects-list {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 2px solid #f1f5f9;
    }

    .subjects-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .subjects-title {
        font-weight: 600;
        color: var(--dark);
        font-size: 1rem;
    }

    .subject-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .subject-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        border-radius: var(--radius);
        font-size: 0.9rem;
        color: var(--dark);
        transition: var(--transition);
    }

    .subject-tag:hover {
        background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
    }

    .subject-code {
        font-size: 0.75rem;
        color: var(--gray);
        font-weight: 600;
    }

    .subject-delete {
        background: none;
        border: none;
        color: var(--danger);
        cursor: pointer;
        padding: 0;
        margin-left: 0.25rem;
        transition: var(--transition);
    }

    .subject-delete:hover {
        color: #dc2626;
        transform: scale(1.2);
    }

    .bulk-actions {
        background: white;
        padding: 1rem 1.5rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        margin-bottom: 1.5rem;
        display: none;
        align-items: center;
        gap: 1rem;
    }

    .bulk-actions.active {
        display: flex;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .checkbox-wrapper input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .pagination {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
        align-items: center;
        margin-top: 1.5rem;
    }

    .pagination a,
    .pagination span {
        padding: 0.5rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: var(--radius);
        text-decoration: none;
        color: var(--dark);
        transition: var(--transition);
    }

    .pagination a:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .pagination .active {
        background: var(--gradient-primary);
        color: white;
        border-color: transparent;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #64748b 0%, #475569 100%);
        color: white;
    }

    .btn-export {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .btn-info {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
    }

    .empty-state i {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        color: var(--dark);
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: var(--gray);
        margin-bottom: 1.5rem;
    }

    .topbar-left {
        display: flex;
        align-items: center;
    }

    @media (max-width: 768px) {
        .filter-bar {
            flex-direction: column;
        }

        .filter-group {
            width: 100%;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .class-stats {
            grid-template-columns: 1fr;
        }

        .class-header {
            flex-direction: column;
        }

        .class-actions {
            width: 100%;
            margin-top: 1rem;
        }
    }
</style>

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
                <a href="classes.php" class="nav-link active">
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
                <h2>Manage Classes</h2>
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
            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="stat-value">
                        <?php echo $stats['total']; ?>
                    </div>
                    <div class="stat-label">Total Classes</div>
                </div>
                <div class="stat-card success">
                    <div class="stat-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-value">
                        <?php echo $stats['total_students']; ?>
                    </div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-card warning">
                    <div class="stat-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-value">
                        <?php echo $stats['total_subjects']; ?>
                    </div>
                    <div class="stat-label">Total Subjects</div>
                </div>
                <div class="stat-card info">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-value" style="font-size: 1.5rem;">
                        <?php echo $stats['current_year']; ?>
                    </div>
                    <div class="stat-label">Current Academic Year</div>
                </div>
            </div>

            <!-- Filter Bar -->
            <form method="GET" class="filter-bar">
                <div class="filter-group">
                    <label>Search</label>
                    <input type="text" name="search" placeholder="Search by class name or section..."
                        value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="filter-group">
                    <label>Academic Year</label>
                    <select name="year">
                        <option value="">All Years</option>
                        <?php foreach ($academic_years as $year): ?>
                            <option value="<?php echo htmlspecialchars($year['academic_year']); ?>" 
                                <?php echo $year_filter === $year['academic_year'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($year['academic_year']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group" style="min-width: auto;">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        Filter
                    </button>
                </div>
                <div class="filter-group" style="min-width: auto;">
                    <label>&nbsp;</label>
                    <button type="button" class="btn btn-export" onclick="exportToCSV()">
                        <i class="fas fa-file-export"></i>
                        Export CSV
                    </button>
                </div>
                <div class="filter-group" style="min-width: auto;">
                    <label>&nbsp;</label>
                    <button type="button" class="btn btn-primary modal-trigger" data-target="#addClassModal">
                        <i class="fas fa-plus"></i>
                        Add Class
                    </button>
                </div>
            </form>

            <!-- Bulk Actions Bar -->
            <div class="bulk-actions" id="bulkActions">
                <span id="selectedCount">0 selected</span>
                <button type="button" class="btn btn-sm btn-danger" onclick="bulkDelete()">
                    <i class="fas fa-trash"></i>
                    Delete Selected
                </button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="clearSelection()">
                    <i class="fas fa-times"></i>
                    Clear Selection
                </button>
            </div>

            <!-- Classes List -->
            <?php if (empty($classes)): ?>
                <div class="empty-state">
                    <i class="fas fa-school"></i>
                    <h3>No Classes Found</h3>
                    <p>Start by adding your first class to the system.</p>
                    <button class="btn btn-primary modal-trigger" data-target="#addClassModal">
                        <i class="fas fa-plus"></i>
                        Add Your First Class
                    </button>
                </div>
            <?php else: ?>
                <form id="bulkForm" method="POST">
                    <input type="hidden" name="action" value="bulk_delete">
                    <?php foreach ($classes as $class): ?>
                        <div class="class-card">
                            <div class="class-header">
                                <div class="checkbox-wrapper">
                                    <input type="checkbox" name="class_ids[]" class="class-checkbox"
                                        value="<?php echo $class['class_id']; ?>"
                                        onchange="updateBulkActions()">
                                </div>
                                <div class="class-title-section">
                                    <div class="class-name">
                                        <?php echo htmlspecialchars($class['class_name']); ?>
                                        <?php if ($class['section']): ?>
                                            - Section <?php echo htmlspecialchars($class['section']); ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="class-meta">
                                        <div class="meta-item">
                                            <i class="fas fa-calendar-alt"></i>
                                            <span><?php echo htmlspecialchars($class['academic_year'] ?? 'N/A'); ?></span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="fas fa-clock"></i>
                                            <span>Created <?php echo date('M d, Y', strtotime($class['created_at'] ?? 'now')); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="class-stats">
                                <div class="class-stat">
                                    <div class="class-stat-value"><?php echo $class['student_count']; ?></div>
                                    <div class="class-stat-label">Students</div>
                                </div>
                                <div class="class-stat">
                                    <div class="class-stat-value"><?php echo $class['subject_count']; ?></div>
                                    <div class="class-stat-label">Subjects</div>
                                </div>
                                <div class="class-stat">
                                    <div class="class-stat-value"><?php echo $class['teacher_count']; ?></div>
                                    <div class="class-stat-label">Teachers</div>
                                </div>
                            </div>

                            <?php 
                            // Get subjects for this class
                            $subjects = fetch_all("SELECT * FROM subjects WHERE class_id = {$class['class_id']} ORDER BY subject_name ASC");
                            ?>
                            
                            <div class="subjects-list">
                                <div class="subjects-header">
                                    <span class="subjects-title">
                                        <i class="fas fa-book"></i>
                                        Subjects (<?php echo count($subjects); ?>)
                                    </span>
                                    <button type="button" class="btn btn-sm btn-primary" 
                                        onclick="addSubject(<?php echo $class['class_id']; ?>, '<?php echo htmlspecialchars($class['class_name']); ?>')">
                                        <i class="fas fa-plus"></i>
                                        Add Subject
                                    </button>
                                </div>
                                <?php if (!empty($subjects)): ?>
                                    <div class="subject-tags">
                                        <?php foreach ($subjects as $subject): ?>
                                            <div class="subject-tag">
                                                <span><?php echo htmlspecialchars($subject['subject_name']); ?></span>
                                                <span class="subject-code"><?php echo htmlspecialchars($subject['subject_code'] ?? ''); ?></span>
                                                <form method="POST" style="display: inline;" 
                                                    onsubmit="return confirm('Delete this subject?')">
                                                    <input type="hidden" name="action" value="delete_subject">
                                                    <input type="hidden" name="subject_id" value="<?php echo $subject['subject_id']; ?>">
                                                    <button type="submit" class="subject-delete">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <p style="color: var(--gray); font-size: 0.9rem; margin-top: 0.5rem;">
                                        No subjects added yet.
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="class-actions">
                                <button type="button" class="btn btn-sm btn-info" 
                                    onclick="viewClass(<?php echo htmlspecialchars(json_encode($class)); ?>)">
                                    <i class="fas fa-eye"></i>
                                    View Details
                                </button>
                                <button type="button" class="btn btn-sm btn-primary" 
                                    onclick="editClass(<?php echo htmlspecialchars(json_encode($class)); ?>)">
                                    <i class="fas fa-edit"></i>
                                    Edit Class
                                </button>
                                <form method="POST" style="display: inline;" 
                                    onsubmit="return confirm('Are you sure you want to delete this class?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="class_id" value="<?php echo $class['class_id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </form>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&year=<?php echo urlencode($year_filter); ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&year=<?php echo urlencode($year_filter); ?>"
                                class="<?php echo $i === $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&year=<?php echo urlencode($year_filter); ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Add Class Modal -->
<div id="addClassModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Add New Class</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="add">

                <div class="form-group">
                    <label class="form-label">Class Name *</label>
                    <input type="text" name="class_name" class="form-control" placeholder="e.g., Class 1, Grade 10" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Section</label>
                    <input type="text" name="section" class="form-control" placeholder="e.g., A, B, C">
                </div>

                <div class="form-group">
                    <label class="form-label">Academic Year *</label>
                    <input type="text" name="academic_year" class="form-control" 
                        value="<?php echo date('Y') . '-' . (date('Y') + 1); ?>" 
                        placeholder="e.g., 2024-2025" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Add Class
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Class Modal -->
<div id="editClassModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Edit Class</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="class_id" id="edit_class_id">

                <div class="form-group">
                    <label class="form-label">Class Name *</label>
                    <input type="text" name="class_name" id="edit_class_name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Section</label>
                    <input type="text" name="section" id="edit_section" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Academic Year *</label>
                    <input type="text" name="academic_year" id="edit_academic_year" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Class
                </button>
            </div>
        </form>
    </div>
</div>

<!-- View Class Modal -->
<div id="viewClassModal" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <div class="modal-header">
            <h3 class="modal-title">Class Details</h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                <div>
                    <div style="font-size: 0.85rem; color: var(--gray); font-weight: 600; margin-bottom: 0.25rem;">CLASS NAME</div>
                    <div id="view_class_name" style="font-size: 1rem; color: var(--dark); font-weight: 500;"></div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: var(--gray); font-weight: 600; margin-bottom: 0.25rem;">SECTION</div>
                    <div id="view_section" style="font-size: 1rem; color: var(--dark); font-weight: 500;"></div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: var(--gray); font-weight: 600; margin-bottom: 0.25rem;">ACADEMIC YEAR</div>
                    <div id="view_academic_year" style="font-size: 1rem; color: var(--dark); font-weight: 500;"></div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: var(--gray); font-weight: 600; margin-bottom: 0.25rem;">CREATED AT</div>
                    <div id="view_created_at" style="font-size: 1rem; color: var(--dark); font-weight: 500;"></div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: var(--gray); font-weight: 600; margin-bottom: 0.25rem;">TOTAL STUDENTS</div>
                    <div id="view_student_count" style="font-size: 1rem; color: var(--dark); font-weight: 500;"></div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: var(--gray); font-weight: 600; margin-bottom: 0.25rem;">TOTAL SUBJECTS</div>
                    <div id="view_subject_count" style="font-size: 1rem; color: var(--dark); font-weight: 500;"></div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: var(--gray); font-weight: 600; margin-bottom: 0.25rem;">ASSIGNED TEACHERS</div>
                    <div id="view_teacher_count" style="font-size: 1rem; color: var(--dark); font-weight: 500;"></div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary modal-close">Close</button>
        </div>
    </div>
</div>

<!-- Add Subject Modal -->
<div id="addSubjectModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Add Subject to <span id="subject_class_name"></span></h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="add_subject">
                <input type="hidden" name="class_id" id="subject_class_id">

                <div class="form-group">
                    <label class="form-label">Subject Name *</label>
                    <input type="text" name="subject_name" class="form-control" placeholder="e.g., Mathematics" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Subject Code</label>
                    <input type="text" name="subject_code" class="form-control" placeholder="e.g., MATH101">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Add Subject
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Edit class function
    function editClass(classData) {
        document.getElementById('edit_class_id').value = classData.class_id;
        document.getElementById('edit_class_name').value = classData.class_name;
        document.getElementById('edit_section').value = classData.section || '';
        document.getElementById('edit_academic_year').value = classData.academic_year || '';
        
        const modal = document.getElementById('editClassModal');
        modal.classList.add('active');
    }

    // View class function
    function viewClass(classData) {
        document.getElementById('view_class_name').textContent = classData.class_name;
        document.getElementById('view_section').textContent = classData.section || 'N/A';
        document.getElementById('view_academic_year').textContent = classData.academic_year || 'N/A';
        document.getElementById('view_created_at').textContent = new Date(classData.created_at || new Date()).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        document.getElementById('view_student_count').textContent = classData.student_count;
        document.getElementById('view_subject_count').textContent = classData.subject_count;
        document.getElementById('view_teacher_count').textContent = classData.teacher_count;
        
        const modal = document.getElementById('viewClassModal');
        modal.classList.add('active');
    }

    // Add subject function
    function addSubject(classId, className) {
        document.getElementById('subject_class_id').value = classId;
        document.getElementById('subject_class_name').textContent = className;
        
        const modal = document.getElementById('addSubjectModal');
        modal.classList.add('active');
    }

    // Bulk actions
    function updateBulkActions() {
        const checkboxes = document.querySelectorAll('.class-checkbox:checked');
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');
        
        if (checkboxes.length > 0) {
            bulkActions.classList.add('active');
            selectedCount.textContent = checkboxes.length + ' selected';
        } else {
            bulkActions.classList.remove('active');
        }
    }

    function bulkDelete() {
        if (confirm('Are you sure you want to delete the selected classes?')) {
            document.getElementById('bulkForm').submit();
        }
    }

    function clearSelection() {
        document.querySelectorAll('.class-checkbox').forEach(cb => cb.checked = false);
        updateBulkActions();
    }

    // Export to CSV
    function exportToCSV() {
        const rows = [
            ['Class ID', 'Class Name', 'Section', 'Academic Year', 'Students', 'Subjects', 'Teachers', 'Created At']
        ];

        <?php foreach ($classes as $class): ?>
        rows.push([
            '<?php echo $class['class_id']; ?>',
            '<?php echo addslashes($class['class_name']); ?>',
            '<?php echo addslashes($class['section'] ?? ''); ?>',
            '<?php echo addslashes($class['academic_year'] ?? ''); ?>',
            '<?php echo $class['student_count']; ?>',
            '<?php echo $class['subject_count']; ?>',
            '<?php echo $class['teacher_count']; ?>',
            '<?php echo date('Y-m-d H:i:s', strtotime($class['created_at'] ?? 'now')); ?>'
        ]);
        <?php endforeach; ?>

        let csvContent = rows.map(row => row.map(cell => `"${cell}"`).join(',')).join('\n');
        
        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'classes_' + new Date().toISOString().split('T')[0] + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    }

    // Sidebar toggle
    document.querySelector('.sidebar-toggle')?.addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('collapsed');
    });
</script>

<?php include '../includes/footer.php'; ?>
