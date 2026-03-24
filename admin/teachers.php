<?php
require_once '../includes/auth.php';
require_role('admin');

// Handle AJAX requests for teacher data
if (isset($_GET['get_teacher'])) {
    $teacher_id = (int)$_GET['get_teacher'];
    $teacher = fetch_single("
        SELECT t.*, u.name, u.email, u.status, u.user_id
        FROM teachers t
        JOIN users u ON t.user_id = u.user_id
        WHERE t.teacher_id = $teacher_id
    ");
    
    if ($teacher) {
        // Get current assignments
        $assignments = fetch_all("
            SELECT CONCAT(class_id, '_', subject_id) as assignment_id
            FROM teacher_classes
            WHERE teacher_id = $teacher_id
        ");
        
        $teacher['assignments'] = array_column($assignments, 'assignment_id');
        
        header('Content-Type: application/json');
        echo json_encode($teacher);
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Teacher not found']);
        exit;
    }
}

$page_title = 'Manage Teachers';
include '../includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = sanitize($_POST['name']);
                $email = sanitize($_POST['email']);
                $phone = sanitize($_POST['phone']);
                $qualification = sanitize($_POST['qualification']);
                $specialization = sanitize($_POST['specialization']);
                $password = hash_password($_POST['password']);

                // Check if email already exists
                $existing = fetch_single("SELECT user_id FROM users WHERE email = '$email'");
                if ($existing) {
                    $error = 'Email already exists';
                } else {
                    // Insert user
                    $sql = "INSERT INTO users (name, email, password, role, status) 
                            VALUES ('$name', '$email', '$password', 'teacher', 'active')";
                    if (query($sql)) {
                        $user_id = last_insert_id();

                        // Insert teacher
                        $sql = "INSERT INTO teachers (user_id, phone, qualification, specialization) 
                                VALUES ($user_id, '$phone', '$qualification', '$specialization')";
                        query($sql);

                        // Handle class assignments
                        if (isset($_POST['class_assignments']) && is_array($_POST['class_assignments'])) {
                            $teacher_id = last_insert_id();
                            foreach ($_POST['class_assignments'] as $assignment) {
                                list($class_id, $subject_id) = explode('_', $assignment);
                                $assign_sql = "INSERT INTO teacher_classes (teacher_id, class_id, subject_id) 
                                             VALUES ($teacher_id, $class_id, $subject_id)";
                                query($assign_sql);
                            }
                        }

                        $success = 'Teacher added successfully';
                    } else {
                        $error = 'Failed to add teacher';
                    }
                }
                break;

            case 'update':
                $teacher_id = (int)$_POST['teacher_id'];
                $user_id = (int)$_POST['user_id'];
                $name = sanitize($_POST['name']);
                $email = sanitize($_POST['email']);
                $phone = sanitize($_POST['phone']);
                $qualification = sanitize($_POST['qualification']);
                $specialization = sanitize($_POST['specialization']);
                $status = sanitize($_POST['status']);

                // Check if email already exists (excluding current user)
                $existing = fetch_single("SELECT user_id FROM users WHERE email = '$email' AND user_id != $user_id");
                if ($existing) {
                    $error = 'Email already exists';
                } else {
                    // Update user
                    $sql = "UPDATE users SET name = '$name', email = '$email', status = '$status' 
                            WHERE user_id = $user_id";
                    query($sql);

                    // Update teacher
                    $sql = "UPDATE teachers SET phone = '$phone', qualification = '$qualification', 
                            specialization = '$specialization' WHERE teacher_id = $teacher_id";
                    query($sql);

                    // Update password if provided
                    if (!empty($_POST['password'])) {
                        $new_password = hash_password($_POST['password']);
                        $sql = "UPDATE users SET password = '$new_password' WHERE user_id = $user_id";
                        query($sql);
                    }

                    // Update class assignments
                    // Remove existing assignments
                    query("DELETE FROM teacher_classes WHERE teacher_id = $teacher_id");
                    
                    // Add new assignments
                    if (isset($_POST['class_assignments']) && is_array($_POST['class_assignments'])) {
                        foreach ($_POST['class_assignments'] as $assignment) {
                            list($class_id, $subject_id) = explode('_', $assignment);
                            $assign_sql = "INSERT INTO teacher_classes (teacher_id, class_id, subject_id) 
                                         VALUES ($teacher_id, $class_id, $subject_id)";
                            query($assign_sql);
                        }
                    }

                    $success = 'Teacher updated successfully';
                }
                break;

            case 'delete':
                $teacher_id = (int)$_POST['teacher_id'];
                $sql = "DELETE FROM users WHERE user_id = (SELECT user_id FROM teachers WHERE teacher_id = $teacher_id)";
                if (query($sql)) {
                    $success = 'Teacher deleted successfully';
                } else {
                    $error = 'Failed to delete teacher';
                }
                break;

            case 'toggle_status':
                $teacher_id = (int)$_POST['teacher_id'];
                $user_id = (int)$_POST['user_id'];
                $current_status = sanitize($_POST['current_status']);
                $new_status = $current_status === 'active' ? 'inactive' : 'active';
                
                $sql = "UPDATE users SET status = '$new_status' WHERE user_id = $user_id";
                if (query($sql)) {
                    $success = 'Teacher status updated successfully';
                } else {
                    $error = 'Failed to update teacher status';
                }
                break;
        }
    }
}

// Get all teachers with their assignments
$teachers = fetch_all("
    SELECT t.*, u.name, u.email, u.status, u.user_id,
           GROUP_CONCAT(CONCAT(c.class_name, ' - ', sub.subject_name) SEPARATOR ', ') as assignments
    FROM teachers t
    JOIN users u ON t.user_id = u.user_id
    LEFT JOIN teacher_classes tc ON t.teacher_id = tc.teacher_id
    LEFT JOIN classes c ON tc.class_id = c.class_id
    LEFT JOIN subjects sub ON tc.subject_id = sub.subject_id
    GROUP BY t.teacher_id
    ORDER BY u.name ASC
");

// Get classes and subjects for assignments
$classes = fetch_all("SELECT * FROM classes ORDER BY class_name, section");
$subjects = fetch_all("SELECT s.*, c.class_name FROM subjects s JOIN classes c ON s.class_id = c.class_id ORDER BY c.class_name, s.subject_name");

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
                <a href="teachers.php" class="nav-link active">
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
                <h2>Manage Teachers</h2>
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
        <div class="content-area" style="padding: 1.5rem;">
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

            <div class="card" style="margin-bottom: 1.5rem;">
                <div class="card-header" style="padding: 1.25rem 1.5rem;">
                    <h3 class="card-title">
                        <i class="fas fa-chalkboard-teacher"></i>
                        All Teachers
                    </h3>
                    <button class="btn btn-primary modal-trigger" data-target="#addTeacherModal">
                        <i class="fas fa-plus"></i>
                        Add Teacher
                    </button>
                </div>
                <div class="card-body" style="padding: 1.5rem;">
                    <div style="margin-bottom: 1.5rem;">
                        <input type="text" id="tableSearch" class="form-control" placeholder="Search teachers..."
                            style="max-width: 300px;">
                    </div>

                    <div class="table-responsive" style="margin: 0; padding: 0; overflow-x: auto;">
                        <table style="width: 100%; table-layout: auto; min-width: 900px;">
                            <thead>
                                <tr>
                                    <th style="white-space: nowrap;">ID</th>
                                    <th style="white-space: nowrap;">Name</th>
                                    <th style="white-space: nowrap;">Email</th>
                                    <th style="white-space: nowrap;">Phone</th>
                                    <th style="white-space: nowrap;">Qualification</th>
                                    <th style="white-space: nowrap;">Specialization</th>
                                    <th style="white-space: nowrap;">Assignments</th>
                                    <th style="white-space: nowrap;">Status</th>
                                    <th style="white-space: nowrap; min-width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($teachers)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No teachers found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($teachers as $teacher): ?>
                                        <tr style="transform: none;">
                                            <td>
                                                <?php echo $teacher['teacher_id']; ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($teacher['name']); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($teacher['email']); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($teacher['phone']); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($teacher['qualification']); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($teacher['specialization']); ?>
                                            </td>
                                            <td>
                                                <small><?php echo $teacher['assignments'] ? htmlspecialchars($teacher['assignments']) : '<span class="text-muted">No assignments</span>'; ?></small>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php echo $teacher['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                    <?php echo ucfirst($teacher['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-buttons" style="display: flex; gap: 0.25rem; flex-wrap: nowrap;">
                                                    <button onclick="editTeacher(<?php echo $teacher['teacher_id']; ?>)" 
                                                            class="btn btn-sm btn-primary" title="Edit Teacher">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="action" value="toggle_status">
                                                        <input type="hidden" name="teacher_id" value="<?php echo $teacher['teacher_id']; ?>">
                                                        <input type="hidden" name="user_id" value="<?php echo $teacher['user_id']; ?>">
                                                        <input type="hidden" name="current_status" value="<?php echo $teacher['status']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-<?php echo $teacher['status'] === 'active' ? 'warning' : 'success'; ?>" 
                                                                title="<?php echo $teacher['status'] === 'active' ? 'Deactivate' : 'Activate'; ?>">
                                                            <i class="fas fa-<?php echo $teacher['status'] === 'active' ? 'ban' : 'check'; ?>"></i>
                                                        </button>
                                                    </form>
                                                    
                                                    <form method="POST" style="display: inline;" 
                                                          onsubmit="return confirm('Are you sure you want to delete this teacher?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="teacher_id" value="<?php echo $teacher['teacher_id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete Teacher">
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
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Teacher Modal -->
<div id="addTeacherModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Add New Teacher</h3>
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
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Qualification</label>
                    <input type="text" name="qualification" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Specialization</label>
                    <input type="text" name="specialization" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Class & Subject Assignments</label>
                    <?php if (empty($subjects)): ?>
                        <div style="padding: 1rem; border: 1px solid #ddd; border-radius: 4px; background: #f9f9f9;">
                            <p style="color: #666; margin: 0;">No subjects available for assignment.</p>
                            <p style="margin: 0.5rem 0 0 0;">
                                <a href="setup_classes_subjects.php" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus"></i> Setup Classes & Subjects First
                                </a>
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="assignments-container">
                            <?php foreach ($subjects as $subject): ?>
                                <div class="assignment-item">
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="class_assignments[]" 
                                               value="<?php echo $subject['class_id'] . '_' . $subject['subject_id']; ?>">
                                        <span><?php echo htmlspecialchars($subject['class_name'] . ' - ' . $subject['subject_name']); ?></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <small class="text-muted">Select the classes and subjects this teacher will be assigned to (<?php echo count($subjects); ?> available)</small>
                    <?php endif; ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Save Teacher
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Teacher Modal -->
<div id="editTeacherModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Edit Teacher</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST" id="editTeacherForm">
            <div class="modal-body">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="teacher_id" id="editTeacherId">
                <input type="hidden" name="user_id" id="editUserId">

                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" id="editEmail" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password (leave blank to keep current)</label>
                    <input type="password" name="password" id="editPassword" class="form-control" placeholder="New password (optional)">
                </div>

                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" id="editPhone" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Qualification</label>
                    <input type="text" name="qualification" id="editQualification" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Specialization</label>
                    <input type="text" name="specialization" id="editSpecialization" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" id="editStatus" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Class & Subject Assignments</label>
                    <div class="assignments-container" id="editAssignmentsContainer">
                        <!-- Assignments will be loaded via JavaScript -->
                    </div>
                    <small class="text-muted">Select the classes and subjects this teacher will be assigned to</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Teacher
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Teacher Management Styles */
.action-buttons {
    display: flex;
    gap: 0.25rem;
    align-items: center;
}

.assignments-container {
    max-height: 200px;
    overflow-y: auto;
    border: 1px solid var(--gray-light);
    border-radius: 0.375rem;
    padding: 0.75rem;
    background: var(--light);
}

.assignment-item {
    margin-bottom: 0.5rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    font-size: 0.875rem;
}

.checkbox-label input[type="checkbox"] {
    margin: 0;
}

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
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 0.5rem;
    box-shadow: var(--shadow-xl);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid var(--gray-light);
    background: var(--light);
}

.modal-header h3 {
    margin: 0;
    color: var(--dark);
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: var(--gray);
    padding: 0;
    width: 2rem;
    height: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.25rem;
}

.modal-close:hover {
    background: var(--gray-light);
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
    background: var(--light);
}

/* Responsive Design */
@media (max-width: 768px) {
    .modal-content {
        margin: 1rem;
        width: calc(100% - 2rem);
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .assignments-container {
        max-height: 150px;
    }
}
</style>

<script>
// Teacher Management JavaScript
function editTeacher(teacherId) {
    console.log('Editing teacher:', teacherId);
    
    // Fetch teacher data
    fetch(`teachers.php?get_teacher=${teacherId}`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Teacher data received:', data);
            
            if (data.error) {
                throw new Error(data.error);
            }
            
            // Populate form fields
            document.getElementById('editTeacherId').value = data.teacher_id;
            document.getElementById('editUserId').value = data.user_id;
            document.getElementById('editName').value = data.name;
            document.getElementById('editEmail').value = data.email;
            document.getElementById('editPhone').value = data.phone || '';
            document.getElementById('editQualification').value = data.qualification || '';
            document.getElementById('editSpecialization').value = data.specialization || '';
            document.getElementById('editStatus').value = data.status;
            document.getElementById('editPassword').value = '';
            
            // Load assignments
            loadAssignments('editAssignmentsContainer', data.assignments || []);
            
            // Show modal
            document.getElementById('editTeacherModal').style.display = 'block';
        })
        .catch(error => {
            console.error('Error fetching teacher data:', error);
            alert('Error loading teacher data: ' + error.message);
        });
}

function loadAssignments(containerId, selectedAssignments = []) {
    const container = document.getElementById(containerId);
    const subjectsData = <?php echo json_encode($subjects); ?>;
    
    container.innerHTML = '';
    
    subjectsData.forEach(subject => {
        const assignmentId = subject.class_id + '_' + subject.subject_id;
        const isSelected = selectedAssignments.includes(assignmentId);
        
        const assignmentItem = document.createElement('div');
        assignmentItem.className = 'assignment-item';
        
        assignmentItem.innerHTML = `
            <label class="checkbox-label">
                <input type="checkbox" name="class_assignments[]" 
                       value="${assignmentId}" ${isSelected ? 'checked' : ''}>
                <span>${subject.class_name} - ${subject.subject_name}</span>
            </label>
        `;
        
        container.appendChild(assignmentItem);
    });
}

// Modal functionality
document.addEventListener('DOMContentLoaded', function() {
    // Modal triggers
    const modalTriggers = document.querySelectorAll('.modal-trigger');
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            document.getElementById(targetId).style.display = 'block';
        });
    });
    
    // Modal close buttons
    const modalCloseButtons = document.querySelectorAll('.modal-close');
    modalCloseButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('.modal');
            modal.style.display = 'none';
        });
    });
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    });
    
    // Table search functionality
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('table tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
    
    // Sidebar toggle
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        });
    }
});

// Handle AJAX requests for teacher data
<?php
if (isset($_GET['get_teacher'])) {
    $teacher_id = (int)$_GET['get_teacher'];
    $teacher = fetch_single("
        SELECT t.*, u.name, u.email, u.status, u.user_id
        FROM teachers t
        JOIN users u ON t.user_id = u.user_id
        WHERE t.teacher_id = $teacher_id
    ");
    
    if ($teacher) {
        // Get current assignments
        $assignments = fetch_all("
            SELECT CONCAT(class_id, '_', subject_id) as assignment_id
            FROM teacher_classes
            WHERE teacher_id = $teacher_id
        ");
        
        $teacher['assignments'] = array_column($assignments, 'assignment_id');
        
        header('Content-Type: application/json');
        echo json_encode($teacher);
        exit;
    }
}
?>
</script>

<?php include '../includes/footer.php'; ?>