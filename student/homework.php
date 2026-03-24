<?php
require_once '../includes/auth.php';
require_role('student');

$page_title = 'My Homework';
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

if (!$student_info) {
    $user_id = get_user_id();
    $student_info = fetch_single("
        SELECT s.*, c.class_name, c.section
        FROM students s
        JOIN classes c ON s.class_id = c.class_id
        WHERE s.user_id = $user_id
    ");
}

$class_id = $student_info ? $student_info['class_id'] : 0;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrf_token)) {
        die('Invalid CSRF token');
    }

    if (isset($_POST['submit_homework'])) {
        $homework_id = (int)$_POST['homework_id'];
        $submission_text = sanitize($_POST['submission_text'] ?? '');
        
        // Check if already submitted
        $existing = fetch_single("SELECT submission_id FROM submissions WHERE homework_id = $homework_id AND student_id = $student_id");
        
        if (!$existing) {
            // Handle file upload
            $file_path = null;
            if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] === UPLOAD_ERR_OK) {
                $allowed_types = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'txt'];
                $max_size = 5 * 1024 * 1024; // 5MB
                
                $file_info = pathinfo($_FILES['submission_file']['name']);
                $file_ext = strtolower($file_info['extension']);
                
                if (in_array($file_ext, $allowed_types) && $_FILES['submission_file']['size'] <= $max_size) {
                    $upload_dir = '../uploads/submissions/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $filename = 'hw_' . $homework_id . '_stu_' . $student_id . '_' . time() . '.' . $file_ext;
                    $file_path = $upload_dir . $filename;
                    
                    if (move_uploaded_file($_FILES['submission_file']['tmp_name'], $file_path)) {
                        $file_path = str_replace('../', '/', $file_path);
                    }
                }
            }
            
            // Insert submission
            $sql = "INSERT INTO submissions (homework_id, student_id, submission_text, file_path, status, submitted_at) 
                    VALUES ($homework_id, $student_id, '$submission_text', '$file_path', 'submitted', NOW())";
            query($sql);
            
            // Add notification
            $homework = fetch_single("SELECT title FROM homework WHERE homework_id = $homework_id");
            $notif_sql = "INSERT INTO notifications (user_id, title, message, type) 
                         VALUES ($user_id, 'Homework Submitted', 'You have submitted: " . $homework['title'] . "', 'submission')";
            query($notif_sql);
            
            header('Location: homework.php?success=1');
            exit();
        }
    }
}

// Get filters
$filter_status = $_GET['status'] ?? 'all';
$filter_subject = $_GET['subject'] ?? 'all';
$filter_priority = $_GET['priority'] ?? 'all';
$search = $_GET['search'] ?? '';

// Build query
$where_conditions = ["h.class_id = $class_id", "h.status = 'active'"];
$params = [];

if ($filter_status !== 'all') {
    if ($filter_status === 'submitted') {
        $where_conditions[] = "s.submission_id IS NOT NULL";
    } elseif ($filter_status === 'not_submitted') {
        $where_conditions[] = "s.submission_id IS NULL";
    } elseif ($filter_status === 'overdue') {
        $where_conditions[][] = "h.due_date < CURDATE() AND s.submission_id IS NULL";
    }
}

if ($filter_subject !== 'all') {
    $where_conditions[] = "h.subject_id = " . (int)$filter_subject;
}

if ($filter_priority !== 'all') {
    $where_conditions[] = "h.priority = '$filter_priority'";
}

if (!empty($search)) {
    $search_term = sanitize($search);
    $where_conditions[] = "(h.title LIKE '%$search_term%' OR h.description LIKE '%$search_term%' OR sub.subject_name LIKE '%$search_term%')";
}

$where_clause = implode(' AND ', $where_conditions);

// Get homework list
$homework_list = fetch_all("
    SELECT h.*, sub.subject_name,
           s.submission_id, s.status as submission_status, s.submitted_at, s.grade, s.remarks, s.file_path as submission_file
    FROM homework h
    JOIN subjects sub ON h.subject_id = sub.subject_id
    LEFT JOIN submissions s ON h.homework_id = s.homework_id AND s.student_id = $student_id
    WHERE $where_clause
    ORDER BY h.due_date ASC, h.priority DESC
");

// Get subjects for filter
$subjects = fetch_all("SELECT s.subject_id, s.subject_name FROM subjects s WHERE s.class_id = $class_id ORDER BY s.subject_name");

// Get statistics
$stats = [
    'total' => count($homework_list),
    'submitted' => count(array_filter($homework_list, fn($hw) => $hw['submission_id'])),
    'pending' => count(array_filter($homework_list, fn($hw) => !$hw['submission_id'] && strtotime($hw['due_date']) >= time())),
    'overdue' => count(array_filter($homework_list, fn($hw) => !$hw['submission_id'] && strtotime($hw['due_date']) < time())),
];

// Handle view modal
$view_homework = null;
if (isset($_GET['view'])) {
    $homework_id = (int)$_GET['view'];
    $view_homework = fetch_single("
        SELECT h.*, sub.subject_name, u.name as teacher_name
        FROM homework h
        JOIN subjects sub ON h.subject_id = sub.subject_id
        JOIN teachers t ON h.teacher_id = t.teacher_id
        JOIN users u ON t.user_id = u.user_id
        WHERE h.homework_id = $homework_id AND h.class_id = $class_id
    ");
    
    if ($view_homework) {
        $submission = fetch_single("
            SELECT * FROM submissions 
            WHERE homework_id = $homework_id AND student_id = $student_id
        ");
        $view_homework['submission'] = $submission;
    }
}

// Handle submit modal
$submit_homework = null;
if (isset($_GET['submit'])) {
    $homework_id = (int)$_GET['submit'];
    $submit_homework = fetch_single("
        SELECT h.*, sub.subject_name
        FROM homework h
        JOIN subjects sub ON h.subject_id = sub.subject_id
        WHERE h.homework_id = $homework_id AND h.class_id = $class_id
    ");
}
// Handle AJAX requests BEFORE any HTML output
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    if (isset($_GET['view']) && $view_homework) {
        echo json_encode($view_homework);
        exit;
    }
    
    if (isset($_GET['submit']) && $submit_homework) {
        echo json_encode($submit_homework);
        exit;
    }
    // Return empty if no data found
    echo json_encode(['error' => 'No data found']);
    exit;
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
                <button class="sidebar-toggle" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--dark); margin-right: 1rem;">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>My Homework</h2>
            </div>
            <div class="topbar-right">
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p><?php echo htmlspecialchars($student_info['class_name'] . ' ' . ($student_info['section'] ?? '')); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Success Message -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    Homework submitted successfully!
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['total']; ?></h3>
                        <p>Total Homework</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['submitted']; ?></h3>
                        <p>Submitted</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['pending']; ?></h3>
                        <p>Pending</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon danger">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['overdue']; ?></h3>
                        <p>Overdue</p>
                    </div>
                </div>
            </div>

            <!-- Filters and Search -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter"></i>
                        Filters & Search
                    </h3>
                </div>
                <div class="card-body">
                    <form method="GET" class="filter-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Search</label>
                                <input type="text" name="search" placeholder="Search homework..." value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status">
                                    <option value="all" <?php echo $filter_status === 'all' ? 'selected' : ''; ?>>All Status</option>
                                    <option value="not_submitted" <?php echo $filter_status === 'not_submitted' ? 'selected' : ''; ?>>Not Submitted</option>
                                    <option value="submitted" <?php echo $filter_status === 'submitted' ? 'selected' : ''; ?>>Submitted</option>
                                    <option value="overdue" <?php echo $filter_status === 'overdue' ? 'selected' : ''; ?>>Overdue</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Subject</label>
                                <select name="subject">
                                    <option value="all">All Subjects</option>
                                    <?php foreach ($subjects as $subject): ?>
                                        <option value="<?php echo $subject['subject_id']; ?>" <?php echo $filter_subject == $subject['subject_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($subject['subject_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Priority</label>
                                <select name="priority">
                                    <option value="all">All Priority</option>
                                    <option value="high" <?php echo $filter_priority === 'high' ? 'selected' : ''; ?>>High</option>
                                    <option value="medium" <?php echo $filter_priority === 'medium' ? 'selected' : ''; ?>>Medium</option>
                                    <option value="low" <?php echo $filter_priority === 'low' ? 'selected' : ''; ?>>Low</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="homework.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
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
                        <span class="text-muted">
                            <?php echo count($homework_list); ?> homework found
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="homework-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Subject</th>
                                    <th>Due Date</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Grade</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($homework_list)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No homework found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($homework_list as $hw): ?>
                                        <?php
                                        $due_date = strtotime($hw['due_date']);
                                        $is_overdue = $due_date < time() && !$hw['submission_id'];
                                        $days_left = ceil(($due_date - time()) / (60 * 60 * 24));
                                        ?>
                                        <tr class="<?php echo $is_overdue ? 'overdue-row' : ''; ?>">
                                            <td>
                                                <div class="homework-title">
                                                    <strong><?php echo htmlspecialchars($hw['title']); ?></strong>
                                                    <?php if ($hw['file_path']): ?>
                                                        <a href="<?php echo htmlspecialchars($hw['file_path']); ?>" target="_blank" class="attachment-link">
                                                            <i class="fas fa-paperclip"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="subject-badge"><?php echo htmlspecialchars($hw['subject_name']); ?></span>
                                            </td>
                                            <td>
                                                <div class="due-date">
                                                    <?php echo date('M d, Y', $due_date); ?>
                                                    <small class="text-muted">
                                                        <?php if ($days_left > 0): ?>
                                                            (<?php echo $days_left; ?> days left)
                                                        <?php elseif ($days_left === 0): ?>
                                                            (Due today)
                                                        <?php else: ?>
                                                            (<?php echo abs($days_left); ?> days overdue)
                                                        <?php endif; ?>
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="priority-badge priority-<?php echo $hw['priority']; ?>">
                                                    <?php echo ucfirst($hw['priority']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($hw['submission_id']): ?>
                                                    <span class="status-badge status-<?php echo $hw['submission_status']; ?>">
                                                        <?php 
                                                        if ($hw['submission_status'] === 'submitted') echo 'Submitted';
                                                        elseif ($hw['submission_status'] === 'reviewed') echo 'Reviewed';
                                                        else echo ucfirst($hw['submission_status']);
                                                        ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="status-badge status-pending">
                                                        Not Submitted
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($hw['grade']): ?>
                                                    <span class="grade-badge"><?php echo htmlspecialchars($hw['grade']); ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button onclick="viewHomework(<?php echo $hw['homework_id']; ?>)" 
                                                            class="btn btn-sm btn-info" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    
                                                    <?php if (!$hw['submission_id'] && $due_date >= time()): ?>
                                                        <button onclick="submitHomework(<?php echo $hw['homework_id']; ?>)" 
                                                                class="btn btn-sm btn-success" title="Submit Homework">
                                                            <i class="fas fa-upload"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($hw['submission_id']): ?>
                                                        <button onclick="viewSubmission(<?php echo $hw['homework_id']; ?>)" 
                                                                class="btn btn-sm btn-warning" title="View Submission">
                                                            <i class="fas fa-file-alt"></i>
                                                        </button>
                                                    <?php endif; ?>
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

<!-- View Homework Modal -->
<div id="viewModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Homework Details</h3>
            <button class="close-btn" onclick="closeModal('viewModal')">&times;</button>
        </div>
        <div class="modal-body" id="viewModalBody">
            <!-- Content will be loaded via JavaScript -->
        </div>
    </div>
</div>

<!-- Submit Homework Modal -->
<div id="submitModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Submit Homework</h3>
            <button class="close-btn" onclick="closeModal('submitModal')">&times;</button>
        </div>
        <form method="POST" enctype="multipart/form-data" id="submitForm">
            <div class="modal-body">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <input type="hidden" name="homework_id" id="submitHomeworkId">
                <input type="hidden" name="submit_homework" value="1">
                
                <div id="submitModalBody">
                    <!-- Content will be loaded via JavaScript -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('submitModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Submit Homework
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Homework Table Styles */
.homework-table {
    width: 100%;
    border-collapse: collapse;
}

.homework-table th {
    background: var(--light);
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    border-bottom: 2px solid var(--gray-light);
}

.homework-table td {
    padding: 1rem;
    border-bottom: 1px solid var(--gray-light);
}

.homework-table tr:hover {
    background: var(--light);
}

.overdue-row {
    background: rgba(239, 68, 68, 0.05);
}

.homework-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.attachment-link {
    color: var(--primary);
    text-decoration: none;
}

.attachment-link:hover {
    color: var(--primary-dark);
}

.subject-badge {
    background: var(--info);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.875rem;
    font-weight: 500;
}

.priority-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 0.25rem;
    font-size: 0.875rem;
    font-weight: 500;
}

.priority-high {
    background: var(--danger);
    color: white;
}

.priority-medium {
    background: var(--warning);
    color: white;
}

.priority-low {
    background: var(--success);
    color: white;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 0.25rem;
    font-size: 0.875rem;
    font-weight: 500;
}

.status-pending {
    background: var(--warning);
    color: white;
}

.status-submitted {
    background: var(--info);
    color: white;
}

.status-reviewed {
    background: var(--success);
    color: white;
}

.grade-badge {
    background: var(--primary);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    font-weight: 600;
}

.due-date {
    display: flex;
    flex-direction: column;
}

.action-buttons {
    display: flex;
    gap: 0.25rem;
}

/* Filter Form Styles */
.filter-form {
    margin: 0;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    align-items: end;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    font-weight: 500;
    color: var(--dark);
}

.form-group input,
.form-group select {
    padding: 0.5rem;
    border: 1px solid var(--gray-light);
    border-radius: 0.375rem;
    font-size: 0.875rem;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1000;
}

.modal-content {
    position: relative;
    background: white;
    margin: 2rem auto;
    padding: 0;
    width: 90%;
    max-width: 600px;
    border-radius: 0.5rem;
    box-shadow: var(--shadow-xl);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid var(--gray-light);
}

.modal-header h3 {
    margin: 0;
    color: var(--dark);
}

.close-btn {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: var(--gray);
}

.close-btn:hover {
    color: var(--dark);
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 0.5rem;
    padding: 1.5rem;
    border-top: 1px solid var(--gray-light);
}

/* Alert Styles */
.alert {
    padding: 1rem;
    border-radius: 0.5rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.alert-success {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success);
    border: 1px solid rgba(16, 185, 129, 0.2);
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .homework-table {
        font-size: 0.875rem;
    }
    
    .homework-table th,
    .homework-table td {
        padding: 0.5rem;
    }
}
</style>

<script>
// View Homework Details
function viewHomework(homeworkId) {
    fetch(`homework.php?view=${homeworkId}`)
        .then(response => response.text())
        .then(html => {
            // Extract the homework details from the response
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Create modal content
            const modalBody = document.getElementById('viewModalBody');
            modalBody.innerHTML = `
                <div class="homework-details">
                    <h4>Loading...</h4>
                </div>
            `;
            
            // Show modal
            document.getElementById('viewModal').style.display = 'block';
            
            // Load actual content via AJAX
            fetch(`homework.php?view=${homeworkId}&ajax=1`)
                .then(response => response.json())
                .then(data => {
                    modalBody.innerHTML = `
                        <div class="homework-details">
                            <h4>${data.title}</h4>
                            <p><strong>Subject:</strong> ${data.subject_name}</p>
                            <p><strong>Teacher:</strong> ${data.teacher_name}</p>
                            <p><strong>Due Date:</strong> ${new Date(data.due_date).toLocaleDateString()}</p>
                            <p><strong>Priority:</strong> <span class="priority-badge priority-${data.priority}">${data.priority}</span></p>
                            <div class="description">
                                <strong>Description:</strong>
                                <p>${data.description}</p>
                            </div>
                            ${data.file_path ? `<p><strong>Attachment:</strong> <a href="${data.file_path}" target="_blank">View File</a></p>` : ''}
                            ${data.submission ? `
                                <div class="submission-info">
                                    <h5>Your Submission</h5>
                                    <p><strong>Status:</strong> ${data.submission.status}</p>
                                    <p><strong>Submitted:</strong> ${new Date(data.submission.submitted_at).toLocaleDateString()}</p>
                                    ${data.submission.submission_text ? `<p><strong>Text:</strong> ${data.submission.submission_text}</p>` : ''}
                                    ${data.submission.file_path ? `<p><strong>File:</strong> <a href="${data.submission.file_path}" target="_blank">View File</a></p>` : ''}
                                    ${data.submission.grade ? `<p><strong>Grade:</strong> ${data.submission.grade}</p>` : ''}
                                    ${data.submission.remarks ? `<p><strong>Remarks:</strong> ${data.submission.remarks}</p>` : ''}
                                </div>
                            ` : ''}
                        </div>
                    `;
                });
        });
}

// Submit Homework
function submitHomework(homeworkId) {
    document.getElementById('submitHomeworkId').value = homeworkId;
    
    const modalBody = document.getElementById('submitModalBody');
    modalBody.innerHTML = `
        <div class="submit-form">
            <p>Loading homework details...</p>
        </div>
    `;
    
    document.getElementById('submitModal').style.display = 'block';
    
    // Load homework details
    fetch(`homework.php?submit=${homeworkId}&ajax=1`)
        .then(response => response.json())
        .then(data => {
            modalBody.innerHTML = `
                <div class="submit-form">
                    <h4>${data.title}</h4>
                    <p><strong>Subject:</strong> ${data.subject_name}</p>
                    <p><strong>Due Date:</strong> ${new Date(data.due_date).toLocaleDateString()}</p>
                    
                    <div class="form-group">
                        <label for="submission_text">Submission Text (Optional)</label>
                        <textarea name="submission_text" id="submission_text" rows="4" placeholder="Enter your submission text here..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="submission_file">Upload File (Optional)</label>
                        <input type="file" name="submission_file" id="submission_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt">
                        <small>Allowed formats: PDF, DOC, DOCX, JPG, PNG, TXT (Max: 5MB)</small>
                    </div>
                </div>
            `;
        });
}

// View Submission
function viewSubmission(homeworkId) {
    // Similar to viewHomework but focused on submission details
    viewHomework(homeworkId);
}

// Close Modal
function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}

// Sidebar Toggle
document.querySelector('.sidebar-toggle').addEventListener('click', function() {
    document.querySelector('.sidebar').classList.toggle('collapsed');
});
</script>

<?php include '../includes/footer.php'; ?>
