<?php
require_once '../includes/auth.php';
require_role('admin');

$page_title = 'Homework Submissions';
include '../includes/header.php';

// Get homework ID
$homework_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$homework_id) {
    header('Location: homework.php');
    exit;
}

// Get homework details
$homework = fetch_single("
    SELECT h.*, t.name as teacher_name, c.class_name, s.subject_name
    FROM homework h
    JOIN teachers te ON h.teacher_id = te.teacher_id
    JOIN users t ON te.user_id = t.user_id
    JOIN classes c ON h.class_id = c.class_id
    JOIN subjects s ON h.subject_id = s.subject_id
    WHERE h.homework_id = $homework_id
");

if (!$homework) {
    header('Location: homework.php');
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'grade_submission':
                $submission_id = (int)$_POST['submission_id'];
                $grade = sanitize($_POST['grade']);
                $remarks = sanitize($_POST['remarks']);
                
                $sql = "UPDATE submissions SET 
                        grade = '$grade', 
                        remarks = '$remarks', 
                        status = 'reviewed', 
                        reviewed_at = NOW() 
                        WHERE submission_id = $submission_id";
                
                if (query($sql)) {
                    $success = "Submission graded successfully!";
                } else {
                    $error = "Failed to grade submission.";
                }
                break;
                
            case 'bulk_grade':
                $submission_ids = $_POST['submission_ids'];
                $grade = sanitize($_POST['bulk_grade']);
                $remarks = sanitize($_POST['bulk_remarks']);
                
                foreach ($submission_ids as $submission_id) {
                    $submission_id = (int)$submission_id;
                    $sql = "UPDATE submissions SET 
                            grade = '$grade', 
                            remarks = '$remarks', 
                            status = 'reviewed', 
                            reviewed_at = NOW() 
                            WHERE submission_id = $submission_id";
                    query($sql);
                }
                
                $success = "Bulk grading completed successfully!";
                break;
        }
    }
}

// Get submissions
$submissions = fetch_all("
    SELECT s.*, st.roll_number, u.name as student_name, u.email as student_email
    FROM submissions s
    JOIN students st ON s.student_id = st.student_id
    JOIN users u ON st.user_id = u.user_id
    WHERE s.homework_id = $homework_id
    ORDER BY u.name
");

// Get all students for the class
$class_students = fetch_all("
    SELECT st.student_id, st.roll_number, u.name as student_name, u.email as student_email
    FROM students st
    JOIN users u ON st.user_id = u.user_id
    WHERE st.class_id = {$homework['class_id']}
    ORDER BY u.name
");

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
                <h2>Homework Submissions</h2>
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

            <!-- Homework Details -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tasks"></i>
                        <?php echo htmlspecialchars($homework['title']); ?>
                    </h3>
                    <a href="homework.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Back to Homework
                    </a>
                </div>
                <div class="card-body">
                    <div class="homework-details">
                        <div class="detail-row">
                            <strong>Class:</strong> <?php echo htmlspecialchars($homework['class_name']); ?>
                        </div>
                        <div class="detail-row">
                            <strong>Subject:</strong> <?php echo htmlspecialchars($homework['subject_name']); ?>
                        </div>
                        <div class="detail-row">
                            <strong>Teacher:</strong> <?php echo htmlspecialchars($homework['teacher_name']); ?>
                        </div>
                        <div class="detail-row">
                            <strong>Due Date:</strong> <?php echo date('M d, Y', strtotime($homework['due_date'])); ?>
                        </div>
                        <div class="detail-row">
                            <strong>Priority:</strong> 
                            <span class="badge badge-<?php 
                                echo $homework['priority'] === 'high' ? 'danger' : 
                                    ($homework['priority'] === 'medium' ? 'warning' : 'info'); 
                            ?>">
                                <?php echo ucfirst($homework['priority']); ?>
                            </span>
                        </div>
                        <div class="detail-row">
                            <strong>Description:</strong>
                            <p><?php echo nl2br(htmlspecialchars($homework['description'])); ?></p>
                        </div>
                        <?php if ($homework['file_path']): ?>
                            <div class="detail-row">
                                <strong>Attachment:</strong>
                                <a href="/homework/<?php echo $homework['file_path']; ?>" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fas fa-download"></i>
                                    Download File
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon info">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo count($class_students); ?></h3>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo count(array_filter($submissions, fn($s) => $s['status'] === 'submitted' || $s['status'] === 'reviewed')); ?></h3>
                        <p>Submitted</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo count(array_filter($submissions, fn($s) => $s['status'] === 'pending')); ?></h3>
                        <p>Pending</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo count(array_filter($submissions, fn($s) => $s['grade'])); ?></h3>
                        <p>Graded</p>
                    </div>
                </div>
            </div>

            <!-- Bulk Actions -->
            <?php if (!empty($submissions)): ?>
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-magic"></i>
                            Bulk Actions
                        </h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="bulkForm">
                            <input type="hidden" name="action" value="bulk_grade">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Select Students</label>
                                    <button type="button" class="btn btn-sm btn-primary" onclick="selectAll()">Select All</button>
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="deselectAll()">Deselect All</button>
                                </div>
                                <div class="form-group">
                                    <label for="bulk_grade">Grade</label>
                                    <input type="text" id="bulk_grade" name="bulk_grade" placeholder="e.g., A+, B, C">
                                </div>
                                <div class="form-group">
                                    <label for="bulk_remarks">Remarks</label>
                                    <input type="text" id="bulk_remarks" name="bulk_remarks" placeholder="Optional remarks">
                                </div>
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check"></i>
                                        Apply Bulk Grade
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Submissions List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i>
                        Student Submissions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAllCheckbox" onchange="toggleAllCheckboxes()">
                                    </th>
                                    <th>Student</th>
                                    <th>Roll Number</th>
                                    <th>Submission Status</th>
                                    <th>Submitted Date</th>
                                    <th>File</th>
                                    <th>Grade</th>
                                    <th>Remarks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($class_students)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No students found in this class</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($class_students as $student): ?>
                                        <?php 
                                        $submission = null;
                                        foreach ($submissions as $sub) {
                                            if ($sub['student_id'] == $student['student_id']) {
                                                $submission = $sub;
                                                break;
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <?php if ($submission && $submission['status'] !== 'pending'): ?>
                                                    <input type="checkbox" name="submission_ids[]" value="<?php echo $submission['submission_id']; ?>" form="bulkForm">
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($student['student_name']); ?></strong>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($student['student_email']); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                            <td>
                                                <?php if ($submission): ?>
                                                    <span class="badge badge-<?php 
                                                        echo $submission['status'] === 'submitted' ? 'success' : 
                                                            ($submission['status'] === 'reviewed' ? 'info' : 'warning'); 
                                                    ?>">
                                                        <?php echo ucfirst($submission['status']); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Not Submitted</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($submission && $submission['submitted_at']): ?>
                                                    <?php echo date('M d, Y H:i', strtotime($submission['submitted_at'])); ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($submission && $submission['file_path']): ?>
                                                    <a href="/homework/<?php echo $submission['file_path']; ?>" target="_blank" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-download"></i>
                                                        Download
                                                    </a>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($submission && $submission['grade']): ?>
                                                    <span class="badge badge-primary"><?php echo htmlspecialchars($submission['grade']); ?></span>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($submission && $submission['remarks']): ?>
                                                    <small><?php echo htmlspecialchars($submission['remarks']); ?></small>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($submission): ?>
                                                    <button type="button" class="btn btn-sm btn-info" onclick="openGradeModal(<?php echo $submission['submission_id']; ?>, '<?php echo htmlspecialchars($submission['student_name']); ?>', '<?php echo htmlspecialchars($submission['grade'] ?? ''); ?>', '<?php echo htmlspecialchars($submission['remarks'] ?? ''); ?>')">
                                                        <i class="fas fa-edit"></i>
                                                        Grade
                                                    </button>
                                                <?php else: ?>
                                                    <span class="text-muted">No submission</span>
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

<!-- Grade Modal -->
<div id="gradeModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Grade Submission</h3>
            <span class="close" onclick="closeGradeModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form method="POST" id="gradeForm">
                <input type="hidden" name="action" value="grade_submission">
                <input type="hidden" id="modal_submission_id" name="submission_id">
                
                <div class="form-group">
                    <label>Student</label>
                    <input type="text" id="modal_student_name" readonly class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="modal_grade">Grade *</label>
                    <input type="text" id="modal_grade" name="grade" required placeholder="e.g., A+, B, C">
                </div>
                
                <div class="form-group">
                    <label for="modal_remarks">Remarks</label>
                    <textarea id="modal_remarks" name="remarks" rows="3" placeholder="Optional feedback for the student"></textarea>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Save Grade
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="closeGradeModal()">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: var(--white);
    margin: 5% auto;
    padding: 0;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    color: var(--dark);
}

.close {
    color: var(--gray);
    font-size: 1.5rem;
    font-weight: bold;
    cursor: pointer;
    line-height: 1;
}

.close:hover {
    color: var(--dark);
}

.modal-body {
    padding: 1.5rem;
}

.homework-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
}

.detail-row {
    padding: 0.5rem 0;
}

.detail-row strong {
    color: var(--dark);
    margin-right: 0.5rem;
}

.btn-group {
    display: flex;
    gap: 0.25rem;
    flex-wrap: wrap;
}

.btn-group form {
    display: inline;
}
</style>

<script>
function openGradeModal(submissionId, studentName, currentGrade, currentRemarks) {
    document.getElementById('modal_submission_id').value = submissionId;
    document.getElementById('modal_student_name').value = studentName;
    document.getElementById('modal_grade').value = currentGrade;
    document.getElementById('modal_remarks').value = currentRemarks;
    document.getElementById('gradeModal').style.display = 'block';
}

function closeGradeModal() {
    document.getElementById('gradeModal').style.display = 'none';
}

function toggleAllCheckboxes() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const checkboxes = document.querySelectorAll('input[name="submission_ids[]"]');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
}

function selectAll() {
    const checkboxes = document.querySelectorAll('input[name="submission_ids[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = true;
    });
    document.getElementById('selectAllCheckbox').checked = true;
}

function deselectAll() {
    const checkboxes = document.querySelectorAll('input[name="submission_ids[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    document.getElementById('selectAllCheckbox').checked = false;
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('gradeModal');
    if (event.target == modal) {
        closeGradeModal();
    }
}
</script>

<?php include '../includes/footer.php'; ?>
