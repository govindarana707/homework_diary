<?php
require_once '../includes/auth.php';
require_role('admin');

$page_title = 'Homework Management';
include '../includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_homework':
                $title = sanitize($_POST['title']);
                $description = sanitize($_POST['description']);
                $teacher_id = (int)$_POST['teacher_id'];
                $class_id = (int)$_POST['class_id'];
                $subject_id = (int)$_POST['subject_id'];
                $due_date = sanitize($_POST['due_date']);
                $priority = sanitize($_POST['priority']);
                
                // Handle file upload
                $file_path = null;
                if (isset($_FILES['file_path']) && $_FILES['file_path']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../uploads/homework/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_name = time() . '_' . basename($_FILES['file_path']['name']);
                    $target_path = $upload_dir . $file_name;
                    
                    if (move_uploaded_file($_FILES['file_path']['tmp_name'], $target_path)) {
                        $file_path = 'uploads/homework/' . $file_name;
                    }
                }
                
                $sql = "INSERT INTO homework (teacher_id, class_id, subject_id, title, description, file_path, due_date, priority) 
                        VALUES ($teacher_id, $class_id, $subject_id, '$title', '$description', '$file_path', '$due_date', '$priority')";
                
                if (query($sql)) {
                    $success = "Homework added successfully!";
                } else {
                    $error = "Failed to add homework.";
                }
                break;
                
            case 'edit_homework':
                $homework_id = (int)$_POST['homework_id'];
                $title = sanitize($_POST['title']);
                $description = sanitize($_POST['description']);
                $teacher_id = (int)$_POST['teacher_id'];
                $class_id = (int)$_POST['class_id'];
                $subject_id = (int)$_POST['subject_id'];
                $due_date = sanitize($_POST['due_date']);
                $priority = sanitize($_POST['priority']);
                $status = sanitize($_POST['status']);
                
                // Handle file upload
                $file_path = null;
                if (isset($_FILES['file_path']) && $_FILES['file_path']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../uploads/homework/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_name = time() . '_' . basename($_FILES['file_path']['name']);
                    $target_path = $upload_dir . $file_name;
                    
                    if (move_uploaded_file($_FILES['file_path']['tmp_name'], $target_path)) {
                        $file_path = 'uploads/homework/' . $file_name;
                    }
                }
                
                $sql = "UPDATE homework SET 
                        teacher_id = $teacher_id, 
                        class_id = $class_id, 
                        subject_id = $subject_id, 
                        title = '$title', 
                        description = '$description', 
                        due_date = '$due_date', 
                        priority = '$priority', 
                        status = '$status'";
                
                if ($file_path) {
                    $sql .= ", file_path = '$file_path'";
                }
                
                $sql .= " WHERE homework_id = $homework_id";
                
                if (query($sql)) {
                    $success = "Homework updated successfully!";
                } else {
                    $error = "Failed to update homework.";
                }
                break;
                
            case 'delete_homework':
                $homework_id = (int)$_POST['homework_id'];
                $sql = "DELETE FROM homework WHERE homework_id = $homework_id";
                
                if (query($sql)) {
                    $success = "Homework deleted successfully!";
                } else {
                    $error = "Failed to delete homework.";
                }
                break;
                
            case 'toggle_status':
                $homework_id = (int)$_POST['homework_id'];
                $new_status = sanitize($_POST['new_status']);
                $sql = "UPDATE homework SET status = '$new_status' WHERE homework_id = $homework_id";
                
                if (query($sql)) {
                    $success = "Homework status updated successfully!";
                } else {
                    $error = "Failed to update homework status.";
                }
                break;
        }
    }
}

// Get filters
$class_filter = isset($_GET['class']) ? (int)$_GET['class'] : '';
$subject_filter = isset($_GET['subject']) ? (int)$_GET['subject'] : '';
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build WHERE clause
$where_conditions = [];
if ($class_filter) {
    $where_conditions[] = "h.class_id = $class_filter";
}
if ($subject_filter) {
    $where_conditions[] = "h.subject_id = $subject_filter";
}
if ($status_filter) {
    $where_conditions[] = "h.status = '$status_filter'";
}
if ($search) {
    $where_conditions[] = "(h.title LIKE '%$search%' OR h.description LIKE '%$search%')";
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get homework list
$homework_list = fetch_all("
    SELECT h.*, t.name as teacher_name, c.class_name, s.subject_name, u.email as teacher_email
    FROM homework h
    JOIN teachers te ON h.teacher_id = te.teacher_id
    JOIN users t ON te.user_id = t.user_id
    JOIN classes c ON h.class_id = c.class_id
    JOIN subjects s ON h.subject_id = s.subject_id
    JOIN users u ON te.user_id = u.user_id
    $where_clause
    ORDER BY h.created_at DESC
");

// Get filters data
$classes = fetch_all("SELECT * FROM classes ORDER BY class_name");
$subjects = fetch_all("SELECT * FROM subjects ORDER BY subject_name");
$teachers = fetch_all("
    SELECT t.*, u.name, u.email 
    FROM teachers t 
    JOIN users u ON t.user_id = u.user_id 
    WHERE u.status = 'active'
    ORDER BY u.name
");

// Get homework for editing
$edit_homework = null;
if (isset($_GET['edit'])) {
    $homework_id = (int)$_GET['edit'];
    $edit_homework = fetch_single("
        SELECT * FROM homework WHERE homework_id = $homework_id
    ");
}

$user = get_user_data();
?>

<div class="dashboard-wrapper">
    <!-- Floating Orbs Background -->
    <div class="floating-orbs">
        <div class="orb"></div>
        <div class="orb"></div>
        <div class="orb"></div>
        <div class="orb"></div>
    </div>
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
                <a href="homework.php" class="nav-link active">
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
                <h2>Homework Management</h2>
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
            <!-- Alerts -->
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

            <!-- Add/Edit Homework Form -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-<?php echo $edit_homework ? 'edit' : 'plus'; ?>"></i>
                        <?php echo $edit_homework ? 'Edit Homework' : 'Add New Homework'; ?>
                    </h3>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data" class="form-grid fade-in">
                        <input type="hidden" name="action" value="<?php echo $edit_homework ? 'edit_homework' : 'add_homework'; ?>">
                        <?php if ($edit_homework): ?>
                            <input type="hidden" name="homework_id" value="<?php echo $edit_homework['homework_id']; ?>">
                        <?php endif; ?>

                        <div class="floating-label">
                            <input type="text" id="title" name="title" required placeholder=" "
                                value="<?php echo $edit_homework['title'] ?? ''; ?>">
                            <label for="title">Homework Title *</label>
                        </div>

                        <div class="floating-label">
                            <select id="teacher_id" name="teacher_id" required>
                                <option value="">Select Teacher</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['teacher_id']; ?>"
                                        <?php echo (isset($edit_homework['teacher_id']) && $edit_homework['teacher_id'] == $teacher['teacher_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($teacher['name']); ?> (<?php echo htmlspecialchars($teacher['email']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="teacher_id">Teacher *</label>
                        </div>

                        <div class="floating-label">
                            <select id="class_id" name="class_id" required>
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['class_id']; ?>"
                                        <?php echo (isset($edit_homework['class_id']) && $edit_homework['class_id'] == $class['class_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="class_id">Class *</label>
                        </div>

                        <div class="floating-label">
                            <select id="subject_id" name="subject_id" required>
                                <option value="">Select Subject</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject['subject_id']; ?>"
                                        <?php echo (isset($edit_homework['subject_id']) && $edit_homework['subject_id'] == $subject['subject_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($subject['subject_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="subject_id">Subject *</label>
                        </div>

                        <div class="floating-label">
                            <input type="date" id="due_date" name="due_date" required
                                value="<?php echo $edit_homework['due_date'] ?? ''; ?>">
                            <label for="due_date">Due Date *</label>
                        </div>

                        <div class="floating-label">
                            <select id="priority" name="priority">
                                <option value="low" <?php echo (isset($edit_homework['priority']) && $edit_homework['priority'] == 'low') ? 'selected' : ''; ?>>Low</option>
                                <option value="medium" <?php echo (isset($edit_homework['priority']) && $edit_homework['priority'] == 'medium') || !isset($edit_homework['priority']) ? 'selected' : ''; ?>>Medium</option>
                                <option value="high" <?php echo (isset($edit_homework['priority']) && $edit_homework['priority'] == 'high') ? 'selected' : ''; ?>>High</option>
                            </select>
                            <label for="priority">Priority</label>
                        </div>

                        <?php if ($edit_homework): ?>
                            <div class="floating-label">
                                <select id="status" name="status">
                                    <option value="active" <?php echo ($edit_homework['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="expired" <?php echo ($edit_homework['status'] == 'expired') ? 'selected' : ''; ?>>Expired</option>
                                    <option value="archived" <?php echo ($edit_homework['status'] == 'archived') ? 'selected' : ''; ?>>Archived</option>
                                </select>
                                <label for="status">Status</label>
                            </div>
                        <?php endif; ?>

                        <div class="form-group full-width">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" rows="4" required class="form-control"><?php echo $edit_homework['description'] ?? ''; ?></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="file_path">Attachment (Optional)</label>
                            <input type="file" id="file_path" name="file_path" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="form-control">
                            <?php if ($edit_homework && $edit_homework['file_path']): ?>
                                <small>Current file: <a href="/homework/<?php echo $edit_homework['file_path']; ?>" target="_blank">View File</a></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-group full-width">
                            <button type="submit" class="btn btn-primary hover-glow">
                                <i class="fas fa-save"></i>
                                <?php echo $edit_homework ? 'Update Homework' : 'Add Homework'; ?>
                            </button>
                            <?php if ($edit_homework): ?>
                                <a href="homework.php" class="btn btn-secondary hover-glow">
                                    <i class="fas fa-times"></i>
                                    Cancel
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Filters -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter"></i>
                        Filters
                    </h3>
                </div>
                <div class="card-body">
                    <form method="GET" class="form-row">
                        <div class="form-group">
                            <input type="text" name="search" placeholder="Search homework..." 
                                value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="form-group">
                            <select name="class">
                                <option value="">All Classes</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['class_id']; ?>"
                                        <?php echo ($class_filter == $class['class_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($class['class_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <select name="subject">
                                <option value="">All Subjects</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject['subject_id']; ?>"
                                        <?php echo ($subject_filter == $subject['subject_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($subject['subject_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <select name="status">
                                <option value="">All Status</option>
                                <option value="active" <?php echo ($status_filter == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="expired" <?php echo ($status_filter == 'expired') ? 'selected' : ''; ?>>Expired</option>
                                <option value="archived" <?php echo ($status_filter == 'archived') ? 'selected' : ''; ?>>Archived</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                            Filter
                        </button>
                        <a href="homework.php" class="btn btn-secondary">
                            <i class="fas fa-redo"></i>
                            Reset
                        </a>
                    </form>
                </div>
            </div>

            <!-- Homework List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i>
                        Homework List
                    </h3>
                    <div class="card-actions">
                        <span class="text-muted">Total: <?php echo count($homework_list); ?> homework</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Teacher</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Due Date</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($homework_list)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No homework found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($homework_list as $hw): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($hw['title']); ?></strong>
                                                <?php if ($hw['file_path']): ?>
                                                    <br><small><a href="/homework/<?php echo $hw['file_path']; ?>" target="_blank" class="text-primary">
                                                        <i class="fas fa-paperclip"></i> Attachment
                                                    </a></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($hw['teacher_name']); ?>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($hw['teacher_email']); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($hw['class_name']); ?></td>
                                            <td><?php echo htmlspecialchars($hw['subject_name']); ?></td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($hw['due_date'])); ?>
                                                <br><small class="<?php echo (strtotime($hw['due_date']) < time()) ? 'text-danger' : 'text-muted'; ?>">
                                                    <?php 
                                                    $days_left = ceil((strtotime($hw['due_date']) - time()) / (60 * 60 * 24));
                                                    if ($days_left < 0) {
                                                        echo 'Expired';
                                                    } elseif ($days_left == 0) {
                                                        echo 'Due today';
                                                    } elseif ($days_left == 1) {
                                                        echo 'Tomorrow';
                                                    } else {
                                                        echo $days_left . ' days left';
                                                    }
                                                    ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php 
                                                    echo $hw['priority'] === 'high' ? 'danger' : 
                                                        ($hw['priority'] === 'medium' ? 'warning' : 'info'); 
                                                ?>">
                                                    <?php echo ucfirst($hw['priority']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php 
                                                    echo $hw['status'] === 'active' ? 'success' : 
                                                        ($hw['status'] === 'expired' ? 'danger' : 'secondary'); 
                                                ?>">
                                                    <?php echo ucfirst($hw['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="?edit=<?php echo $hw['homework_id']; ?>" class="btn btn-sm btn-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <?php if ($hw['status'] === 'active'): ?>
                                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Archive this homework?');">
                                                            <input type="hidden" name="action" value="toggle_status">
                                                            <input type="hidden" name="homework_id" value="<?php echo $hw['homework_id']; ?>">
                                                            <input type="hidden" name="new_status" value="archived">
                                                            <button type="submit" class="btn btn-sm btn-warning" title="Archive">
                                                                <i class="fas fa-archive"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                    
                                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Delete this homework permanently?');">
                                                        <input type="hidden" name="action" value="delete_homework">
                                                        <input type="hidden" name="homework_id" value="<?php echo $hw['homework_id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                    
                                                    <a href="homework_submissions.php?id=<?php echo $hw['homework_id']; ?>" class="btn btn-sm btn-info" title="View Submissions">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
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
