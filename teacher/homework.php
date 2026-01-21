<?php
require_once '../includes/auth.php';
require_role('teacher');

$page_title = 'Manage Homework';
include '../includes/header.php';

$teacher_id = get_role_id();
$user = get_user_data();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create') {
        $class_id = (int) $_POST['class_id'];
        $subject_id = (int) $_POST['subject_id'];
        $title = sanitize($_POST['title']);
        $description = sanitize($_POST['description']);
        $due_date = sanitize($_POST['due_date']);
        $priority = sanitize($_POST['priority']);

        // Handle file upload
        $file_path = null;
        if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
            $upload_dir = '../uploads/homework/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_name = time() . '_' . basename($_FILES['file']['name']);
            $target_file = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
                $file_path = 'uploads/homework/' . $file_name;
            }
        }

        $sql = "INSERT INTO homework (teacher_id, class_id, subject_id, title, description, file_path, due_date, priority, status) 
                VALUES ($teacher_id, $class_id, $subject_id, '$title', '$description', " .
            ($file_path ? "'$file_path'" : "NULL") . ", '$due_date', '$priority', 'active')";

        if (query($sql)) {
            $success = 'Homework created successfully';
        } else {
            $error = 'Failed to create homework';
        }
    }
}

// Get my classes and subjects
$my_assignments = fetch_all("
    SELECT tc.*, c.class_name, s.subject_name
    FROM teacher_classes tc
    JOIN classes c ON tc.class_id = c.class_id
    JOIN subjects s ON tc.subject_id = s.subject_id
    WHERE tc.teacher_id = $teacher_id
");

// Get all homework
$homework_list = fetch_all("
    SELECT h.*, c.class_name, s.subject_name,
           (SELECT COUNT(*) FROM submissions WHERE homework_id = h.homework_id) as total_submissions,
           (SELECT COUNT(*) FROM submissions WHERE homework_id = h.homework_id AND status = 'submitted') as pending_reviews
    FROM homework h
    JOIN classes c ON h.class_id = c.class_id
    JOIN subjects s ON h.subject_id = s.subject_id
    WHERE h.teacher_id = $teacher_id
    ORDER BY h.created_at DESC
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
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="homework.php" class="nav-link active">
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
                <h2>Manage Homework</h2>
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

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks"></i>
                        All Homework
                    </h3>
                    <button class="btn btn-primary modal-trigger" data-target="#createHomeworkModal">
                        <i class="fas fa-plus"></i>
                        Create Homework
                    </button>
                </div>
                <div class="card-body">
                    <div style="margin-bottom: 1rem;">
                        <input type="text" id="tableSearch" class="form-control" placeholder="Search homework..."
                            style="max-width: 300px;">
                    </div>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Due Date</th>
                                    <th>Priority</th>
                                    <th>Submissions</th>
                                    <th>Pending</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($homework_list)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No homework found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($homework_list as $hw): ?>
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
                                                <span class="badge badge-<?php
                                                echo $hw['priority'] === 'high' ? 'danger' :
                                                    ($hw['priority'] === 'medium' ? 'warning' : 'info');
                                                ?>">
                                                    <?php echo ucfirst($hw['priority']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php echo $hw['total_submissions']; ?>
                                            </td>
                                            <td>
                                                <?php echo $hw['pending_reviews']; ?>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge badge-<?php echo $hw['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                    <?php echo ucfirst($hw['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="submissions.php?homework_id=<?php echo $hw['homework_id']; ?>"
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

<!-- Create Homework Modal -->
<div id="createHomeworkModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Create New Homework</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <div class="modal-body">
                <input type="hidden" name="action" value="create">

                <div class="form-group">
                    <label class="form-label">Class & Subject *</label>
                    <select name="class_id" class="form-control" required id="classSelect">
                        <option value="">Select Class</option>
                        <?php foreach ($my_assignments as $assignment): ?>
                            <option value="<?php echo $assignment['class_id']; ?>"
                                data-subject="<?php echo $assignment['subject_id']; ?>">
                                <?php echo htmlspecialchars($assignment['class_name'] . ' - ' . $assignment['subject_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="subject_id" id="subjectId">
                </div>

                <div class="form-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" required
                        placeholder="e.g., Chapter 5 Exercises">
                </div>

                <div class="form-group">
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-control" rows="4" required
                        placeholder="Detailed homework instructions..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Due Date *</label>
                    <input type="date" name="due_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Priority *</label>
                    <select name="priority" class="form-control" required>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Attachment (Optional)</label>
                    <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small style="color: var(--gray);">Max 5MB. Allowed: PDF, DOC, DOCX, JPG, PNG</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Create Homework
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('classSelect').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const subjectId = selectedOption.getAttribute('data-subject');
        document.getElementById('subjectId').value = subjectId;
    });
</script>

<?php include '../includes/footer.php'; ?>