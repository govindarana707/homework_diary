<?php
require_once '../includes/auth.php';
require_role('admin');

// Test the AJAX handler directly
if (isset($_GET['get_teacher'])) {
    $teacher_id = (int)$_GET['get_teacher'];
    
    echo "<h2>Testing AJAX Handler for Teacher ID: $teacher_id</h2>";
    
    // Check if teacher exists
    $teacher = fetch_single("
        SELECT t.*, u.name, u.email, u.status, u.user_id
        FROM teachers t
        JOIN users u ON t.user_id = u.user_id
        WHERE t.teacher_id = $teacher_id
    ");
    
    if ($teacher) {
        echo "<p style='color: green;'>✓ Teacher found in database</p>";
        echo "<pre>" . print_r($teacher, true) . "</pre>";
        
        // Get assignments
        $assignments = fetch_all("
            SELECT CONCAT(class_id, '_', subject_id) as assignment_id
            FROM teacher_classes
            WHERE teacher_id = $teacher_id
        ");
        
        $teacher['assignments'] = array_column($assignments, 'assignment_id');
        
        echo "<h3>Assignments:</h3>";
        echo "<pre>" . print_r($assignments, true) . "</pre>";
        
        // Output JSON
        echo "<h3>JSON Output:</h3>";
        header('Content-Type: application/json');
        echo json_encode($teacher, JSON_PRETTY_PRINT);
        
    } else {
        echo "<p style='color: red;'>✗ Teacher not found</p>";
        
        // Show all teachers for debugging
        $all_teachers = fetch_all("
            SELECT t.*, u.name, u.email
            FROM teachers t
            JOIN users u ON t.user_id = u.user_id
            ORDER BY t.teacher_id
        ");
        
        echo "<h3>All Teachers in Database:</h3>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
        foreach ($all_teachers as $t) {
            echo "<tr>";
            echo "<td>" . $t['teacher_id'] . "</td>";
            echo "<td>" . htmlspecialchars($t['name']) . "</td>";
            echo "<td>" . htmlspecialchars($t['email']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    exit;
}

// Test page
$page_title = 'Test Teacher AJAX';
include '../includes/header.php';

$teachers = fetch_all("
    SELECT t.*, u.name, u.email
    FROM teachers t
    JOIN users u ON t.user_id = u.user_id
    ORDER BY t.teacher_id
");
?>

<div class="dashboard-wrapper">
    <main class="main-content">
        <div class="content-area">
            <h2>Teacher AJAX Test</h2>
            
            <div class="card">
                <div class="card-body">
                    <h3>Available Teachers:</h3>
                    <?php foreach ($teachers as $teacher): ?>
                        <button onclick="testTeacher(<?php echo $teacher['teacher_id']; ?>)" 
                                class="btn btn-primary" style="margin: 0.25rem;">
                            Test Teacher <?php echo $teacher['teacher_id']; ?> - <?php echo htmlspecialchars($teacher['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h3>Test Results:</h3>
                    <div id="testResults">Click a teacher button above to test AJAX...</div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
function testTeacher(teacherId) {
    const resultsDiv = document.getElementById('testResults');
    resultsDiv.innerHTML = '<p>Testing teacher ID: ' + teacherId + '...</p>';
    
    fetch('test_teacher_ajax.php?get_teacher=' + teacherId)
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            return response.text();
        })
        .then(text => {
            console.log('Response text:', text);
            resultsDiv.innerHTML = '<h4>Response:</h4><pre>' + text + '</pre>';
        })
        .catch(error => {
            console.error('Error:', error);
            resultsDiv.innerHTML = '<p style="color: red;">Error: ' + error.message + '</p>';
        });
}
</script>

<?php include '../includes/footer.php'; ?>
