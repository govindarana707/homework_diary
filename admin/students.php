<?php
require_once '../includes/auth.php';
require_role('admin');

$page_title = 'Manage Students';
include '../includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = sanitize($_POST['name']);
                $email = sanitize($_POST['email']);
                $class_id = (int) $_POST['class_id'];
                $roll_number = sanitize($_POST['roll_number']);
                $parent_id = !empty($_POST['parent_id']) ? (int) $_POST['parent_id'] : null;
                $admission_date = sanitize($_POST['admission_date']);
                $password = hash_password($_POST['password']);

                // Insert user
                $sql = "INSERT INTO users (name, email, password, role, status) 
                        VALUES ('$name', '$email', '$password', 'student', 'active')";
                if (query($sql)) {
                    $user_id = last_insert_id();

                    // Insert student
                    $parent_sql = $parent_id ? "'$parent_id'" : "NULL";
                    $sql = "INSERT INTO students (user_id, class_id, roll_number, parent_id, admission_date) 
                            VALUES ($user_id, $class_id, '$roll_number', $parent_sql, '$admission_date')";
                    query($sql);

                    $success = 'Student added successfully';
                } else {
                    $error = 'Failed to add student. Email may already exist.';
                }
                break;

            case 'edit':
                $student_id = (int) $_POST['student_id'];
                $name = sanitize($_POST['name']);
                $email = sanitize($_POST['email']);
                $class_id = (int) $_POST['class_id'];
                $roll_number = sanitize($_POST['roll_number']);
                $parent_id = !empty($_POST['parent_id']) ? (int) $_POST['parent_id'] : null;
                $admission_date = sanitize($_POST['admission_date']);

                // Get user_id
                $student = fetch_single("SELECT user_id FROM students WHERE student_id = $student_id");
                $user_id = $student['user_id'];

                // Update user
                $sql = "UPDATE users SET name = '$name', email = '$email' WHERE user_id = $user_id";
                query($sql);

                // Update student
                $parent_sql = $parent_id ? "'$parent_id'" : "NULL";
                $sql = "UPDATE students SET class_id = $class_id, roll_number = '$roll_number', 
                        parent_id = $parent_sql, admission_date = '$admission_date' 
                        WHERE student_id = $student_id";
                query($sql);

                $success = 'Student updated successfully';
                break;

            case 'delete':
                $student_id = (int) $_POST['student_id'];
                $sql = "DELETE FROM users WHERE user_id = (SELECT user_id FROM students WHERE student_id = $student_id)";
                if (query($sql)) {
                    $success = 'Student deleted successfully';
                } else {
                    $error = 'Failed to delete student';
                }
                break;

            case 'toggle_status':
                $student_id = (int) $_POST['student_id'];
                $student = fetch_single("SELECT user_id FROM students WHERE student_id = $student_id");
                $user_id = $student['user_id'];

                $sql = "UPDATE users SET status = IF(status = 'active', 'inactive', 'active') WHERE user_id = $user_id";
                query($sql);
                $success = 'Student status updated successfully';
                break;

            case 'bulk_delete':
                if (!empty($_POST['student_ids'])) {
                    $ids = implode(',', array_map('intval', $_POST['student_ids']));
                    $sql = "DELETE FROM users WHERE user_id IN (SELECT user_id FROM students WHERE student_id IN ($ids))";
                    query($sql);
                    $success = 'Selected students deleted successfully';
                }
                break;
        }
    }
}

// Get filter parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$class_filter = isset($_GET['class']) ? (int) $_GET['class'] : 0;
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Build WHERE clause
$where = [];
if ($search) {
    $where[] = "(u.name LIKE '%$search%' OR u.email LIKE '%$search%' OR s.roll_number LIKE '%$search%')";
}
if ($class_filter) {
    $where[] = "s.class_id = $class_filter";
}
if ($status_filter) {
    $where[] = "u.status = '$status_filter'";
}
$where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$count_sql = "SELECT COUNT(*) as count FROM students s 
              JOIN users u ON s.user_id = u.user_id 
              $where_sql";
$total = fetch_single($count_sql)['count'];
$total_pages = ceil($total / $per_page);

// Get students with pagination
$students = fetch_all("
    SELECT s.*, u.name, u.email, u.status, c.class_name, 
           p.name as parent_name, pu.email as parent_email
    FROM students s
    JOIN users u ON s.user_id = u.user_id
    JOIN classes c ON s.class_id = c.class_id
    LEFT JOIN parents par ON s.parent_id = par.parent_id
    LEFT JOIN users p ON par.user_id = p.user_id
    LEFT JOIN users pu ON par.user_id = pu.user_id
    $where_sql
    ORDER BY u.name ASC
    LIMIT $per_page OFFSET $offset
");

// Get all classes for dropdown
$classes = fetch_all("SELECT * FROM classes ORDER BY class_name ASC");

// Get all parents for dropdown
$parents = fetch_all("
    SELECT p.parent_id, u.name, u.email 
    FROM parents p 
    JOIN users u ON p.user_id = u.user_id 
    WHERE u.status = 'active'
    ORDER BY u.name ASC
");

// Get statistics
$stats = [
    'total' => fetch_single("SELECT COUNT(*) as count FROM students")['count'],
    'active' => fetch_single("SELECT COUNT(*) as count FROM students s JOIN users u ON s.user_id = u.user_id WHERE u.status = 'active'")['count'],
    'inactive' => fetch_single("SELECT COUNT(*) as count FROM students s JOIN users u ON s.user_id = u.user_id WHERE u.status = 'inactive'")['count'],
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

    .action-bar {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .student-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--gradient-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .student-details {
        display: flex;
        flex-direction: column;
    }

    .student-name {
        font-weight: 600;
        color: var(--dark);
    }

    .student-email {
        font-size: 0.85rem;
        color: var(--gray);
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

    .stats-mini {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-mini {
        flex: 1;
        background: white;
        padding: 1rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        text-align: center;
        transition: var(--transition);
    }

    .stat-mini:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .stat-mini h4 {
        margin: 0;
        font-size: 1.75rem;
        color: var(--primary);
    }

    .stat-mini p {
        margin: 0.25rem 0 0;
        color: var(--gray);
        font-size: 0.9rem;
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
    }

    .checkbox-cell {
        width: 40px;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #64748b 0%, #475569 100%);
        color: white;
    }

    .btn-export {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .detail-modal .modal-content {
        max-width: 700px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .detail-label {
        font-size: 0.85rem;
        color: var(--gray);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 1rem;
        color: var(--dark);
        font-weight: 500;
    }

    .topbar-left {
        display: flex;
        align-items: center;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    @media (max-width: 768px) {
        .filter-bar {
            flex-direction: column;
        }

        .filter-group {
            width: 100%;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .stats-mini {
            flex-direction: column;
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
                <a href="students.php" class="nav-link active">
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
                <h2>Manage Students</h2>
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
            <div class="stats-mini">
                <div class="stat-mini">
                    <h4>
                        <?php echo $stats['total']; ?>
                    </h4>
                    <p>Total Students</p>
                </div>
                <div class="stat-mini">
                    <h4>
                        <?php echo $stats['active']; ?>
                    </h4>
                    <p>Active Students</p>
                </div>
                <div class="stat-mini">
                    <h4>
                        <?php echo $stats['inactive']; ?>
                    </h4>
                    <p>Inactive Students</p>
                </div>
            </div>

            <!-- Filter Bar -->
            <form method="GET" class="filter-bar">
                <div class="filter-group">
                    <label>Search</label>
                    <input type="text" name="search" placeholder="Search by name, email, or roll number..."
                        value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="filter-group">
                    <label>Class</label>
                    <select name="class">
                        <option value="">All Classes</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['class_id']; ?>" <?php echo $class_filter == $class['class_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($class['class_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All Status</option>
                        <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active
                        </option>
                        <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive
                        </option>
                    </select>
                </div>
                <div class="filter-group" style="min-width: auto;">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        Filter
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

            <!-- Students Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-graduate"></i>
                        All Students (
                        <?php echo $total; ?>)
                    </h3>
                    <div class="action-bar">
                        <button class="btn btn-sm btn-export" onclick="exportToCSV()">
                            <i class="fas fa-file-export"></i>
                            Export CSV
                        </button>
                        <button class="btn btn-primary modal-trigger" data-target="#addStudentModal">
                            <i class="fas fa-plus"></i>
                            Add Student
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <form id="bulkForm" method="POST">
                            <input type="hidden" name="action" value="bulk_delete">
                            <table id="studentsTable">
                                <thead>
                                    <tr>
                                        <th class="checkbox-cell">
                                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                                        </th>
                                        <th>Student</th>
                                        <th>Roll Number</th>
                                        <th>Class</th>
                                        <th>Parent</th>
                                        <th>Admission Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($students)): ?>
                                        <tr>
                                            <td colspan="8" class="text-center">No students found</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($students as $student): ?>
                                            <tr>
                                                <td class="checkbox-cell">
                                                    <input type="checkbox" name="student_ids[]" class="student-checkbox"
                                                        value="<?php echo $student['student_id']; ?>"
                                                        onchange="updateBulkActions()">
                                                </td>
                                                <td>
                                                    <div class="student-info">
                                                        <div class="student-avatar">
                                                            <?php echo strtoupper(substr($student['name'], 0, 1)); ?>
                                                        </div>
                                                        <div class="student-details">
                                                            <span class="student-name">
                                                                <?php echo htmlspecialchars($student['name']); ?>
                                                            </span>
                                                            <span class="student-email">
                                                                <?php echo htmlspecialchars($student['email']); ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($student['roll_number'] ?? 'N/A'); ?>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($student['class_name']); ?>
                                                </td>
                                                <td>
                                                    <?php if ($student['parent_name']): ?>
                                                        <div style="display: flex; flex-direction: column;">
                                                            <span style="font-weight: 600;">
                                                                <?php echo htmlspecialchars($student['parent_name']); ?>
                                                            </span>
                                                            <span style="font-size: 0.85rem; color: var(--gray);">
                                                                <?php echo htmlspecialchars($student['parent_email']); ?>
                                                            </span>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="badge badge-warning">Not Assigned</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php echo $student['admission_date'] ? date('M d, Y', strtotime($student['admission_date'])) : 'N/A'; ?>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-<?php echo $student['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                        <?php echo ucfirst($student['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="action-bar">
                                                        <button type="button" class="btn btn-sm btn-info btn-icon"
                                                            onclick="viewStudent(<?php echo htmlspecialchars(json_encode($student)); ?>)"
                                                            title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-primary btn-icon"
                                                            onclick="editStudent(<?php echo htmlspecialchars(json_encode($student)); ?>)"
                                                            title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <form method="POST" style="display: inline;"
                                                            onsubmit="return confirm('Toggle student status?')">
                                                            <input type="hidden" name="action" value="toggle_status">
                                                            <input type="hidden" name="student_id"
                                                                value="<?php echo $student['student_id']; ?>">
                                                            <button type="submit" class="btn btn-sm btn-warning btn-icon"
                                                                title="Toggle Status">
                                                                <i class="fas fa-toggle-on"></i>
                                                            </button>
                                                        </form>
                                                        <form method="POST" style="display: inline;"
                                                            onsubmit="return confirm('Are you sure you want to delete this student?')">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="student_id"
                                                                value="<?php echo $student['student_id']; ?>">
                                                            <button type="submit" class="btn btn-sm btn-danger btn-icon"
                                                                title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </form>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a
                                    href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&class=<?php echo $class_filter; ?>&status=<?php echo $status_filter; ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            <?php endif; ?>

                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&class=<?php echo $class_filter; ?>&status=<?php echo $status_filter; ?>"
                                    class="<?php echo $i === $page ? 'active' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <a
                                    href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&class=<?php echo $class_filter; ?>&status=<?php echo $status_filter; ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Student Modal -->
<div id="addStudentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Add New Student</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="add">

                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>

                <div class="form-group">
                    <label class="form-label">Class *</label>
                    <select name="class_id" class="form-control" required>
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['class_id']; ?>">
                                <?php echo htmlspecialchars($class['class_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Roll Number</label>
                    <input type="text" name="roll_number" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Parent</label>
                    <select name="parent_id" class="form-control">
                        <option value="">No Parent Assigned</option>
                        <?php foreach ($parents as $parent): ?>
                            <option value="<?php echo $parent['parent_id']; ?>">
                                <?php echo htmlspecialchars($parent['name']) . ' (' . htmlspecialchars($parent['email']) . ')'; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Admission Date</label>
                    <input type="date" name="admission_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Save Student
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Student Modal -->
<div id="editStudentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Edit Student</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="student_id" id="edit_student_id">

                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" id="edit_email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Class *</label>
                    <select name="class_id" id="edit_class_id" class="form-control" required>
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['class_id']; ?>">
                                <?php echo htmlspecialchars($class['class_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Roll Number</label>
                    <input type="text" name="roll_number" id="edit_roll_number" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Parent</label>
                    <select name="parent_id" id="edit_parent_id" class="form-control">
                        <option value="">No Parent Assigned</option>
                        <?php foreach ($parents as $parent): ?>
                            <option value="<?php echo $parent['parent_id']; ?>">
                                <?php echo htmlspecialchars($parent['name']) . ' (' . htmlspecialchars($parent['email']) . ')'; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Admission Date</label>
                    <input type="date" name="admission_date" id="edit_admission_date" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Student
                </button>
            </div>
        </form>
    </div>
</div>

<!-- View Student Modal -->
<div id="viewStudentModal" class="modal detail-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Student Details</h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Full Name</span>
                    <span class="detail-value" id="view_name"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value" id="view_email"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Roll Number</span>
                    <span class="detail-value" id="view_roll_number"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Class</span>
                    <span class="detail-value" id="view_class"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Parent Name</span>
                    <span class="detail-value" id="view_parent_name"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Parent Email</span>
                    <span class="detail-value" id="view_parent_email"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Admission Date</span>
                    <span class="detail-value" id="view_admission_date"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value" id="view_status"></span>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary modal-close">Close</button>
        </div>
    </div>
</div>

<script>
    // Modal functionality
    document.querySelectorAll('.modal-trigger').forEach(trigger => {
        trigger.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            document.querySelector(targetId).classList.add('active');
        });
    });

    document.querySelectorAll('.modal-close').forEach(closeBtn => {
        closeBtn.addEventListener('click', function () {
            this.closest('.modal').classList.remove('active');
        });
    });

    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function (e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });
    });

    // Edit student function
    function editStudent(student) {
        document.getElementById('edit_student_id').value = student.student_id;
        document.getElementById('edit_name').value = student.name;
        document.getElementById('edit_email').value = student.email;
        document.getElementById('edit_class_id').value = student.class_id;
        document.getElementById('edit_roll_number').value = student.roll_number || '';
        document.getElementById('edit_parent_id').value = student.parent_id || '';
        document.getElementById('edit_admission_date').value = student.admission_date || '';
        document.getElementById('editStudentModal').classList.add('active');
    }

    // View student function
    function viewStudent(student) {
        document.getElementById('view_name').textContent = student.name;
        document.getElementById('view_email').textContent = student.email;
        document.getElementById('view_roll_number').textContent = student.roll_number || 'N/A';
        document.getElementById('view_class').textContent = student.class_name;
        document.getElementById('view_parent_name').textContent = student.parent_name || 'Not Assigned';
        document.getElementById('view_parent_email').textContent = student.parent_email || 'N/A';
        document.getElementById('view_admission_date').textContent = student.admission_date ?
            new Date(student.admission_date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            }) : 'N/A';
        document.getElementById('view_status').innerHTML =
            `<span class="badge badge-${student.status === 'active' ? 'success' : 'danger'}">${student.status.toUpperCase()}</span>`;
        document.getElementById('viewStudentModal').classList.add('active');
    }

    // Bulk actions
    function toggleSelectAll(checkbox) {
        document.querySelectorAll('.student-checkbox').forEach(cb => {
            cb.checked = checkbox.checked;
        });
        updateBulkActions();
    }

    function updateBulkActions() {
        const checkedBoxes = document.querySelectorAll('.student-checkbox:checked');
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');

        if (checkedBoxes.length > 0) {
            bulkActions.classList.add('active');
            selectedCount.textContent = `${checkedBoxes.length} selected`;
        } else {
            bulkActions.classList.remove('active');
            document.getElementById('selectAll').checked = false;
        }
    }

    function clearSelection() {
        document.querySelectorAll('.student-checkbox').forEach(cb => {
            cb.checked = false;
        });
        document.getElementById('selectAll').checked = false;
        updateBulkActions();
    }

    function bulkDelete() {
        if (confirm('Are you sure you want to delete selected students?')) {
            document.getElementById('bulkForm').submit();
        }
    }

    // Export to CSV
    function exportToCSV() {
        const table = document.getElementById('studentsTable');
        let csv = [];
        const rows = table.querySelectorAll('tr');

        // Get headers (skip checkbox column)
        const headers = [];
        rows[0].querySelectorAll('th').forEach((th, index) => {
            if (index > 0 && index < rows[0].querySelectorAll('th').length - 1) {
                headers.push(th.textContent.trim());
            }
        });
        csv.push(headers.join(','));

        // Get data rows
        for (let i = 1; i < rows.length; i++) {
            const row = [];
            const cols = rows[i].querySelectorAll('td');

            if (cols.length > 1) {
                // Student name and email
                const studentInfo = cols[1].querySelector('.student-details');
                if (studentInfo) {
                    const name = studentInfo.querySelector('.student-name').textContent.trim();
                    const email = studentInfo.querySelector('.student-email').textContent.trim();
                    row.push(`"${name}"`);
                    row.push(`"${email}"`);
                }

                // Roll number
                row.push(`"${cols[2].textContent.trim()}"`);

                // Class
                row.push(`"${cols[3].textContent.trim()}"`);

                // Parent
                const parentCell = cols[4];
                const parentName = parentCell.querySelector('span[style*="font-weight"]');
                if (parentName) {
                    row.push(`"${parentName.textContent.trim()}"`);
                } else {
                    row.push(`"${parentCell.textContent.trim()}"`);
                }

                // Admission date
                row.push(`"${cols[5].textContent.trim()}"`);

                // Status
                row.push(`"${cols[6].textContent.trim()}"`);

                csv.push(row.join(','));
            }
        }

        // Download CSV
        const csvContent = csv.join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `students_${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    }

    // Sidebar toggle
    document.querySelector('.sidebar-toggle').addEventListener('click', function () {
        document.querySelector('.sidebar').classList.toggle('active');
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>

<?php include '../includes/footer.php'; ?>