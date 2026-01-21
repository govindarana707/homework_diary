<?php
require_once '../includes/auth.php';
require_role('admin');

$page_title = 'Setup Classes & Subjects';
include '../includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_class'])) {
        $class_name = sanitize($_POST['class_name']);
        $section = sanitize($_POST['section']);
        $academic_year = sanitize($_POST['academic_year']);
        
        $sql = "INSERT INTO classes (class_name, section, academic_year) 
                VALUES ('$class_name', '$section', '$academic_year')";
        
        if (query($sql)) {
            $success = 'Class added successfully';
        } else {
            $error = 'Failed to add class';
        }
    }
    
    if (isset($_POST['add_subject'])) {
        $subject_name = sanitize($_POST['subject_name']);
        $subject_code = sanitize($_POST['subject_code']);
        $class_id = (int)$_POST['class_id'];
        
        $sql = "INSERT INTO subjects (subject_name, subject_code, class_id) 
                VALUES ('$subject_name', '$subject_code', $class_id)";
        
        if (query($sql)) {
            $success = 'Subject added successfully';
        } else {
            $error = 'Failed to add subject';
        }
    }
    
    if (isset($_POST['setup_sample'])) {
        // Add sample classes
        $sample_classes = [
            ['Class 1', 'A', '2024-2025'],
            ['Class 2', 'A', '2024-2025'],
            ['Class 3', 'A', '2024-2025'],
            ['Class 4', 'A', '2024-2025'],
            ['Class 5', 'A', '2024-2025']
        ];
        
        foreach ($sample_classes as $class) {
            $sql = "INSERT INTO classes (class_name, section, academic_year) 
                    VALUES ('{$class[0]}', '{$class[1]}', '{$class[2]}')";
            query($sql);
        }
        
        // Add sample subjects for each class
        $subjects = [
            'Mathematics' => 'MATH',
            'English' => 'ENG',
            'Science' => 'SCI',
            'Social Studies' => 'SOC',
            'Computer' => 'COMP',
            'Art' => 'ART',
            'Music' => 'MUS',
            'Physical Education' => 'PE'
        ];
        
        $classes = fetch_all("SELECT class_id FROM classes ORDER BY class_id");
        foreach ($classes as $class) {
            $class_id = $class['class_id'];
            $class_num = explode(' ', fetch_single("SELECT class_name FROM classes WHERE class_id = $class_id")['class_name'])[1];
            
            foreach ($subjects as $subject_name => $subject_code) {
                $code = $subject_code . ($class_num * 100);
                $sql = "INSERT INTO subjects (subject_name, subject_code, class_id) 
                        VALUES ('$subject_name', '$code', $class_id)";
                query($sql);
            }
        }
        
        $success = 'Sample classes and subjects added successfully';
    }
}

// Get existing data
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
                <h2>Setup Classes & Subjects</h2>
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

            <!-- Quick Setup -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-magic"></i>
                        Quick Setup
                    </h3>
                </div>
                <div class="card-body">
                    <p>If you're starting fresh, add sample classes and subjects to get started quickly:</p>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="setup_sample" value="1">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-plus"></i>
                            Add Sample Classes & Subjects
                        </button>
                    </form>
                </div>
            </div>

            <!-- Current Status -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i>
                        Current Status
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Classes (<?php echo count($classes); ?>)</h4>
                            <?php if (empty($classes)): ?>
                                <p class="text-muted">No classes found. Add some classes below.</p>
                            <?php else: ?>
                                <ul class="list-group">
                                    <?php foreach ($classes as $class): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <?php echo htmlspecialchars($class['class_name'] . ' ' . ($class['section'] ?? '')); ?>
                                            <small class="text-muted"><?php echo htmlspecialchars($class['academic_year'] ?? ''); ?></small>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h4>Subjects (<?php echo count($subjects); ?>)</h4>
                            <?php if (empty($subjects)): ?>
                                <p class="text-muted">No subjects found. Add some subjects below.</p>
                            <?php else: ?>
                                <ul class="list-group">
                                    <?php foreach ($subjects as $subject): ?>
                                        <li class="list-group-item">
                                            <?php echo htmlspecialchars($subject['subject_name']); ?>
                                            <small class="text-muted"> (<?php echo htmlspecialchars($subject['class_name']); ?>)</small>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Class -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus"></i>
                        Add New Class
                    </h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="add_class" value="1">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Class Name *</label>
                                    <input type="text" name="class_name" class="form-control" placeholder="e.g., Class 1" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Section</label>
                                    <input type="text" name="section" class="form-control" placeholder="e.g., A">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Academic Year</label>
                                    <input type="text" name="academic_year" class="form-control" placeholder="e.g., 2024-2025">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Add Class
                        </button>
                    </form>
                </div>
            </div>

            <!-- Add Subject -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus"></i>
                        Add New Subject
                    </h3>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="add_subject" value="1">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Subject Name *</label>
                                    <input type="text" name="subject_name" class="form-control" placeholder="e.g., Mathematics" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Subject Code</label>
                                    <input type="text" name="subject_code" class="form-control" placeholder="e.g., MATH101">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Class *</label>
                                    <select name="class_id" class="form-control" required>
                                        <option value="">Select Class</option>
                                        <?php foreach ($classes as $class): ?>
                                            <option value="<?php echo $class['class_id']; ?>">
                                                <?php echo htmlspecialchars($class['class_name'] . ' ' . ($class['section'] ?? '')); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Add Subject
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
.list-group {
    max-height: 300px;
    overflow-y: auto;
}

.list-group-item {
    border: 1px solid var(--gray-light);
    padding: 0.75rem;
    margin-bottom: 0.25rem;
    border-radius: 0.375rem;
}

.row {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.col-md-4 {
    flex: 1;
    min-width: 250px;
}

.col-md-6 {
    flex: 1;
    min-width: 300px;
}

@media (max-width: 768px) {
    .row {
        flex-direction: column;
    }
    
    .col-md-4,
    .col-md-6 {
        min-width: 100%;
    }
}
</style>

<?php include '../includes/footer.php'; ?>
