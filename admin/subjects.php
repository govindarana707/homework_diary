<?php
require_once '../includes/auth.php';
require_role('admin');

$page_title = 'Manage Subjects';
include '../includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $subject_name = sanitize($_POST['subject_name']);
                $subject_code = sanitize($_POST['subject_code']);
                $class_id = (int) $_POST['class_id'];
                $description = sanitize($_POST['description']);
                
                // Validate required fields
                if (empty($subject_name) || empty($class_id)) {
                    $error = 'Subject name and class are required';
                } else {
                    // Check if subject already exists for this class
                    $existing = fetch_single("SELECT subject_id FROM subjects WHERE subject_name = '$subject_name' AND class_id = $class_id");
                    if ($existing) {
                        $error = 'Subject already exists for this class';
                    } else {
                        $sql = "INSERT INTO subjects (subject_name, subject_code, class_id) 
                                VALUES ('$subject_name', '$subject_code', $class_id)";
                        if (query($sql)) {
                            $success = 'Subject added successfully';
                        } else {
                            $error = 'Failed to add subject';
                        }
                    }
                }
                break;

            case 'edit':
                $subject_id = (int) $_POST['subject_id'];
                $subject_name = sanitize($_POST['subject_name']);
                $subject_code = sanitize($_POST['subject_code']);
                $class_id = (int) $_POST['class_id'];
                
                // Validate required fields
                if (empty($subject_name) || empty($class_id)) {
                    $error = 'Subject name and class are required';
                } else {
                    // Check if subject already exists for this class (excluding current subject)
                    $existing = fetch_single("SELECT subject_id FROM subjects WHERE subject_name = '$subject_name' AND class_id = $class_id AND subject_id != $subject_id");
                    if ($existing) {
                        $error = 'Subject already exists for this class';
                    } else {
                        $sql = "UPDATE subjects SET 
                                subject_name = '$subject_name', 
                                subject_code = '$subject_code', 
                                class_id = $class_id 
                                WHERE subject_id = $subject_id";
                        if (query($sql)) {
                            $success = 'Subject updated successfully';
                        } else {
                            $error = 'Failed to update subject';
                        }
                    }
                }
                break;

            case 'delete':
                $subject_id = (int) $_POST['subject_id'];
                
                // Check if subject is being used in homework
                $homework_count = fetch_single("SELECT COUNT(*) as count FROM homework WHERE subject_id = $subject_id")['count'];
                if ($homework_count > 0) {
                    $error = 'Cannot delete subject. It is being used in ' . $homework_count . ' homework assignments.';
                } else {
                    $sql = "DELETE FROM subjects WHERE subject_id = $subject_id";
                    if (query($sql)) {
                        $success = 'Subject deleted successfully';
                    } else {
                        $error = 'Failed to delete subject';
                    }
                }
                break;
        }
    }
}

// Get filter parameters
$search = sanitize($_GET['search'] ?? '');
$class_filter = (int) ($_GET['class_filter'] ?? 0);

// Build query
$where_conditions = [];
if (!empty($search)) {
    $where_conditions[] = "(s.subject_name LIKE '%$search%' OR s.subject_code LIKE '%$search%')";
}
if ($class_filter > 0) {
    $where_conditions[] = "s.class_id = $class_filter";
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get all subjects with filtering
$subjects = fetch_all("
    SELECT s.*, c.class_name, c.section,
           (SELECT COUNT(*) FROM homework h WHERE h.subject_id = s.subject_id) as homework_count
    FROM subjects s
    JOIN classes c ON s.class_id = c.class_id
    $where_clause
    ORDER BY c.class_name, s.subject_name ASC
");

// Get all classes for dropdown
$classes = fetch_all("SELECT * FROM classes ORDER BY class_name ASC");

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
                <a href="subjects.php" class="nav-link active">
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
                <h2>Manage Subjects</h2>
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
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo count($subjects); ?></h3>
                        <p>Total Subjects</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo count($classes); ?></h3>
                        <p>Total Classes</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo array_sum(array_column($subjects, 'homework_count')); ?></h3>
                        <p>Total Homework</p>
                    </div>
                </div>
            </div>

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

            <!-- Search and Filters -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter"></i>
                        Search & Filters
                    </h3>
                </div>
                <div class="card-body">
                    <form method="GET" class="filter-form">
                        <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 1rem; align-items: end;">
                            <div>
                                <label for="search">Search Subjects</label>
                                <input type="text" id="search" name="search" placeholder="Search by name or code..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div>
                                <label for="class_filter">Filter by Class</label>
                                <select id="class_filter" name="class_filter">
                                    <option value="0">All Classes</option>
                                    <?php foreach ($classes as $class): ?>
                                        <option value="<?php echo $class['class_id']; ?>" 
                                                <?php echo $class_filter == $class['class_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($class['class_name'] . ' ' . $class['section']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                    Search
                                </button>
                                <a href="subjects.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i>
                                    Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Add Subject Button -->
            <div style="margin-bottom: 1.5rem;">
                <button class="btn btn-primary" onclick="showAddModal()">
                    <i class="fas fa-plus"></i>
                    Add New Subject
                </button>
            </div>

            <!-- Subjects Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i>
                        Subjects List
                    </h3>
                    <div class="card-actions">
                        <span class="text-muted">
                            <?php echo count($subjects); ?> subjects found
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Subject Name</th>
                                    <th>Subject Code</th>
                                    <th>Class</th>
                                    <th>Homework Count</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($subjects)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <i class="fas fa-inbox" style="font-size: 2rem; color: var(--gray); margin-bottom: 0.5rem;"></i>
                                            <p>No subjects found</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($subjects as $subject): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($subject['subject_name']); ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge badge-info">
                                                    <?php echo htmlspecialchars($subject['subject_code'] ?: 'N/A'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($subject['class_name'] . ' ' . $subject['section']); ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo $subject['homework_count'] > 0 ? 'success' : 'secondary'; ?>">
                                                    <?php echo $subject['homework_count']; ?> assignments
                                                </span>
                                            </td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($subject['created_at'])); ?>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-info" onclick="showEditModal(<?php echo $subject['subject_id']; ?>)" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?php echo $subject['subject_id']; ?>, '<?php echo htmlspecialchars($subject['subject_name']); ?>')" title="Delete" 
                                                            <?php echo $subject['homework_count'] > 0 ? 'disabled' : ''; ?>>
                                                        <i class="fas fa-trash"></i>
                                                    </button>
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

<!-- Add Subject Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add New Subject</h3>
            <button class="close-btn" onclick="closeModal('addModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label for="subject_name">Subject Name *</label>
                    <input type="text" id="subject_name" name="subject_name" required>
                </div>
                <div class="form-group">
                    <label for="subject_code">Subject Code</label>
                    <input type="text" id="subject_code" name="subject_code" placeholder="e.g., MATH101">
                </div>
                <div class="form-group">
                    <label for="class_id">Class *</label>
                    <select id="class_id" name="class_id" required>
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['class_id']; ?>">
                                <?php echo htmlspecialchars($class['class_name'] . ' ' . $class['section']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Add Subject
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Subject Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Subject</h3>
            <button class="close-btn" onclick="closeModal('editModal')">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" id="edit_subject_id" name="subject_id">
            <div class="modal-body">
                <div class="form-group">
                    <label for="edit_subject_name">Subject Name *</label>
                    <input type="text" id="edit_subject_name" name="subject_name" required>
                </div>
                <div class="form-group">
                    <label for="edit_subject_code">Subject Code</label>
                    <input type="text" id="edit_subject_code" name="subject_code">
                </div>
                <div class="form-group">
                    <label for="edit_class_id">Class *</label>
                    <select id="edit_class_id" name="class_id" required>
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['class_id']; ?>">
                                <?php echo htmlspecialchars($class['class_name'] . ' ' . $class['section']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Subject
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirm Delete</h3>
            <button class="close-btn" onclick="closeModal('deleteModal')">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete the subject "<strong id="delete_subject_name"></strong>"?</p>
            <p class="text-danger">This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" id="delete_subject_id" name="subject_id">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i>
                    Delete Subject
                </button>
            </form>
        </div>
    </div>
</div>

<style>
/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    animation: fadeIn 0.3s;
}

.modal-content {
    background-color: var(--white);
    margin: 5% auto;
    padding: 0;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    animation: slideIn 0.3s;
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--gray);
    display: flex;
    justify-content: space-between;
    align-items: center;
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
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.close-btn:hover {
    background-color: var(--light);
    color: var(--danger);
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    padding: 1.5rem;
    border-top: 1px solid var(--gray);
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}

/* Form Styles */
.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--dark);
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid var(--gray);
    border-radius: 4px;
    font-size: 0.95rem;
    transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
}

/* Filter Form */
.filter-form {
    margin: 0;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.5rem;
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .modal-content {
        width: 95%;
        margin: 10% auto;
    }
    
    .filter-form > div {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
// Subject data for editing
const subjects = <?php echo json_encode($subjects); ?>;

// Show Add Modal
function showAddModal() {
    document.getElementById('addModal').style.display = 'block';
}

// Show Edit Modal
function showEditModal(subjectId) {
    const subject = subjects.find(s => s.subject_id === subjectId);
    if (subject) {
        document.getElementById('edit_subject_id').value = subject.subject_id;
        document.getElementById('edit_subject_name').value = subject.subject_name;
        document.getElementById('edit_subject_code').value = subject.subject_code || '';
        document.getElementById('edit_class_id').value = subject.class_id;
        document.getElementById('editModal').style.display = 'block';
    }
}

// Confirm Delete
function confirmDelete(subjectId, subjectName) {
    document.getElementById('delete_subject_id').value = subjectId;
    document.getElementById('delete_subject_name').textContent = subjectName;
    document.getElementById('deleteModal').style.display = 'block';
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

// Form validation
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.style.borderColor = 'var(--danger)';
            } else {
                field.style.borderColor = 'var(--gray)';
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
});

// Search functionality
document.getElementById('search').addEventListener('input', function() {
    if (this.value.length > 2 || this.value.length === 0) {
        // Optional: Implement live search
    }
});
</script>

<?php include '../includes/footer.php'; ?>
