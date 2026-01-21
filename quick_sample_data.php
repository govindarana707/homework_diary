<?php
/**
 * Quick Sample Data Installer
 * Simplified version that works with your database structure
 */

require_once 'includes/db.php';

echo "<h2>Installing Sample Data</h2>\n";

try {
    query("START TRANSACTION");
    
    // Clear existing data
    query("DELETE FROM submissions");
    query("DELETE FROM homework");
    query("DELETE FROM notifications");
    query("DELETE FROM teacher_classes");
    query("DELETE FROM students");
    query("DELETE FROM parents");
    query("DELETE FROM teachers");
    query("DELETE FROM subjects");
    query("DELETE FROM classes");
    query("DELETE FROM users WHERE user_id > 1");
    
    echo "<p>Cleared existing data</p>\n";
    
    // Create classes
    $classes = [
        ['Grade 1', 'A', '2024-2025'],
        ['Grade 1', 'B', '2024-2025'],
        ['Grade 2', 'A', '2024-2025'],
        ['Grade 2', 'B', '2024-2025'],
        ['Grade 3', 'A', '2024-2025']
    ];
    
    foreach ($classes as $class) {
        query("INSERT INTO classes (class_name, section, academic_year) VALUES ('{$class[0]}', '{$class[1]}', '{$class[2]}')");
    }
    echo "<p>Created classes</p>\n";
    
    // Create teachers
    $teachers = [
        ['Sarah Williams', 'sarah.williams@school.com', 'M.Ed Mathematics', 'Mathematics'],
        ['Michael Chen', 'michael.chen@school.com', 'M.A. English', 'English'],
        ['Emily Rodriguez', 'emily.rodriguez@school.com', 'M.Sc. Physics', 'Science']
    ];
    
    foreach ($teachers as $teacher) {
        $hashed_password = password_hash('password', PASSWORD_DEFAULT);
        query("INSERT INTO users (name, email, password, role, status) VALUES ('{$teacher[0]}', '{$teacher[1]}', '$hashed_password', 'teacher', 'active')");
        $user_id = last_insert_id();
        query("INSERT INTO teachers (user_id, phone, qualification, specialization) VALUES ($user_id, '+1-555-0101', '{$teacher[2]}', '{$teacher[3]}')");
    }
    echo "<p>Created teachers</p>\n";
    
    // Create subjects
    $subjects = [
        ['Mathematics', 'MATH101', 1],
        ['English', 'ENG101', 1],
        ['Science', 'SCI101', 1],
        ['Mathematics', 'MATH201', 2],
        ['English', 'ENG201', 2],
        ['Science', 'SCI201', 2],
        ['Mathematics', 'MATH301', 3],
        ['English', 'ENG301', 3],
        ['Science', 'SCI301', 3]
    ];
    
    foreach ($subjects as $subject) {
        query("INSERT INTO subjects (subject_name, subject_code, class_id) VALUES ('{$subject[0]}', '{$subject[1]}', {$subject[2]})");
    }
    echo "<p>Created subjects</p>\n";
    
    // Create parents
    $parents = [
        ['John Johnson', 'john.johnson@email.com', 'Software Engineer'],
        ['Mary Smith', 'mary.smith@email.com', 'Teacher'],
        ['Robert Brown', 'robert.brown@email.com', 'Doctor']
    ];
    
    foreach ($parents as $parent) {
        $hashed_password = password_hash('password', PASSWORD_DEFAULT);
        query("INSERT INTO users (name, email, password, role, status) VALUES ('{$parent[0]}', '{$parent[1]}', '$hashed_password', 'parent', 'active')");
        $user_id = last_insert_id();
        query("INSERT INTO parents (user_id, phone, occupation, address) VALUES ($user_id, '+1-555-1001', '{$parent[2]}', '123 Main Street, City')");
    }
    echo "<p>Created parents</p>\n";
    
    // Create students
    $students = [
        ['Emma Johnson', 'emma.johnson@student.com', 1, 1],
        ['Oliver Smith', 'oliver.smith@student.com', 1, 2],
        ['Sophia Brown', 'sophia.brown@student.com', 2, 1],
        ['Liam Davis', 'liam.davis@student.com', 2, 2],
        ['Ava Wilson', 'ava.wilson@student.com', 3, 3]
    ];
    
    foreach ($students as $student) {
        $hashed_password = password_hash('password', PASSWORD_DEFAULT);
        query("INSERT INTO users (name, email, password, role, status) VALUES ('{$student[0]}', '{$student[1]}', '$hashed_password', 'student', 'active')");
        $user_id = last_insert_id();
        query("INSERT INTO students (user_id, class_id, roll_number, parent_id, admission_date) VALUES ($user_id, {$student[2]}, 'STU00$user_id', {$student[3]}, '2024-01-15')");
    }
    echo "<p>Created students</p>\n";
    
    // Create some homework
    $homework = [
        [1, 1, 1, 'Math Addition', 'Practice addition problems 1-20', '2024-12-25', 'medium'],
        [2, 1, 2, 'Reading Comprehension', 'Read chapter 1 and answer questions', '2024-12-24', 'medium'],
        [3, 1, 3, 'Science Project', 'Draw a plant life cycle', '2024-12-26', 'high']
    ];
    
    foreach ($homework as $hw) {
        query("INSERT INTO homework (teacher_id, class_id, subject_id, title, description, due_date, priority, status) VALUES ({$hw[0]}, {$hw[1]}, {$hw[2]}, '{$hw[3]}', '{$hw[4]}', '{$hw[5]}', '{$hw[6]}', 'active')");
    }
    echo "<p>Created homework</p>\n";
    
    query("COMMIT");
    
    echo "<h3>Installation Complete!</h3>\n";
    echo "<h3>Login Credentials (Password: password for all):</h3>\n";
    echo "<table border='1' cellpadding='5'>\n";
    echo "<tr><th>Role</th><th>Email</th><th>Password</th></tr>\n";
    echo "<tr><td>Admin</td><td>admin@homework.com</td><td>password</td></tr>\n";
    echo "<tr><td>Teacher</td><td>sarah.williams@school.com</td><td>password</td></tr>\n";
    echo "<tr><td>Parent</td><td>john.johnson@email.com</td><td>password</td></tr>\n";
    echo "<tr><td>Student</td><td>emma.johnson@student.com</td><td>password</td></tr>\n";
    echo "</table>\n";
    
    echo "<p><a href='index.php'>Go to Login Page</a></p>\n";
    
} catch (Exception $e) {
    query("ROLLBACK");
    echo "<p>Error: " . $e->getMessage() . "</p>\n";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quick Sample Data</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { background: #f8f9fa; }
        th { background: #3498db; color: white; padding: 8px; }
        td { padding: 8px; border: 1px solid #ddd; }
    </style>
</head>
<body>
</body>
</html>
