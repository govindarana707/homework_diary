<?php
require_once '../includes/auth.php';
require_role('admin');

$page_title = 'Debug Assignments';
include '../includes/header.php';

// Get classes and subjects for assignments
$classes = fetch_all("SELECT * FROM classes ORDER BY class_name, section");
$subjects = fetch_all("SELECT s.*, c.class_name FROM subjects s JOIN classes c ON s.class_id = c.class_id ORDER BY c.class_name, s.subject_name");

$user = get_user_data();
?>

<div class="dashboard-wrapper">
    <main class="main-content">
        <div class="content-area">
            <h2>Debug Assignment Interface</h2>
            
            <!-- Database Status -->
            <div class="card">
                <div class="card-header">
                    <h3>Database Status</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Classes Found: <?php echo count($classes); ?></h4>
                            <?php if (empty($classes)): ?>
                                <p style="color: red;">❌ No classes in database</p>
                                <p><a href="setup_classes_subjects.php" class="btn btn-primary">Setup Classes First</a></p>
                            <?php else: ?>
                                <p style="color: green;">✅ Classes found</p>
                                <ul>
                                    <?php foreach ($classes as $class): ?>
                                        <li>ID: <?php echo $class['class_id']; ?> - <?php echo htmlspecialchars($class['class_name'] . ' ' . ($class['section'] ?? '')); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h4>Subjects Found: <?php echo count($subjects); ?></h4>
                            <?php if (empty($subjects)): ?>
                                <p style="color: red;">❌ No subjects in database</p>
                                <p><a href="setup_classes_subjects.php" class="btn btn-primary">Setup Subjects First</a></p>
                            <?php else: ?>
                                <p style="color: green;">✅ Subjects found</p>
                                <ul>
                                    <?php foreach ($subjects as $subject): ?>
                                        <li>ID: <?php echo $subject['subject_id']; ?> - <?php echo htmlspecialchars($subject['class_name'] . ' - ' . $subject['subject_name']); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Test Assignment Interface -->
            <div class="card">
                <div class="card-header">
                    <h3>Test Assignment Interface</h3>
                </div>
                <div class="card-body">
                    <h4>Original Style (from teachers.php):</h4>
                    <div class="assignments-container">
                        <?php if (empty($subjects)): ?>
                            <p style="color: red; padding: 1rem;">No subjects available for assignment</p>
                        <?php else: ?>
                            <?php foreach ($subjects as $subject): ?>
                                <div class="assignment-item">
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="class_assignments[]" 
                                               value="<?php echo $subject['class_id'] . '_' . $subject['subject_id']; ?>">
                                        <span><?php echo htmlspecialchars($subject['class_name'] . ' - ' . $subject['subject_name']); ?></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <hr>
                    
                    <h4>Alternative Style (Simple checkboxes):</h4>
                    <div style="border: 1px solid #ccc; padding: 1rem; border-radius: 4px; max-height: 200px; overflow-y: auto;">
                        <?php if (empty($subjects)): ?>
                            <p style="color: red;">No subjects available for assignment</p>
                        <?php else: ?>
                            <?php foreach ($subjects as $subject): ?>
                                <div style="margin-bottom: 0.5rem;">
                                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                        <input type="checkbox" name="class_assignments[]" 
                                               value="<?php echo $subject['class_id'] . '_' . $subject['subject_id']; ?>"
                                               style="margin: 0;">
                                        <span><?php echo htmlspecialchars($subject['class_name'] . ' - ' . $subject['subject_name']); ?></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <hr>
                    
                    <h4>Dropdown Style (Alternative):</h4>
                    <select name="class_assignments[]" multiple size="8" style="width: 100%; padding: 0.5rem;">
                        <?php if (empty($subjects)): ?>
                            <option value="">No subjects available</option>
                        <?php else: ?>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['class_id'] . '_' . $subject['subject_id']; ?>">
                                    <?php echo htmlspecialchars($subject['class_name'] . ' - ' . $subject['subject_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <small>Hold Ctrl/Cmd to select multiple options</small>
                </div>
            </div>

            <!-- CSS Debug -->
            <div class="card">
                <div class="card-header">
                    <h3>CSS Styles Applied</h3>
                </div>
                <div class="card-body">
                    <h4>Current CSS for assignments:</h4>
                    <pre style="background: #f5f5f5; padding: 1rem; border-radius: 4px; overflow-x: auto;">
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
                    </pre>
                    
                    <h4>CSS Variables:</h4>
                    <pre style="background: #f5f5f5; padding: 1rem; border-radius: 4px;">
--gray-light: #94a3b8
--light: #f1f5f9
                    </pre>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
.row {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.col-md-6 {
    flex: 1;
    min-width: 300px;
}

@media (max-width: 768px) {
    .row {
        flex-direction: column;
    }
    
    .col-md-6 {
        min-width: 100%;
    }
}
</style>

<?php include '../includes/footer.php'; ?>
