<?php
// Comprehensive sample data import for homework_new
$host = '127.0.0.1';
$port = '3307';
$user = 'root';
$password = '';
$dbname = 'homework_new';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 1);
    
    echo "Connected to database $dbname\n\n";
    
    // Disable foreign key checks and clear tables
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    
    // Debug: Check classes before delete
    $count = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
    echo "Classes before delete: $count\n";
    
    // Clear tables in correct order (child tables first)
    $tables = ['teacher_classes', 'submissions', 'homework', 'notifications', 'students', 'parents', 'teachers', 'subjects', 'classes'];
    foreach ($tables as $table) {
        $pdo->exec("DELETE FROM $table");
        $pdo->exec("ALTER TABLE $table AUTO_INCREMENT = 1");
        $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "Cleared table: $table (rows: $count)\n";
    }
    $pdo->exec("DELETE FROM users WHERE user_id > 1");
    $pdo->exec("ALTER TABLE users AUTO_INCREMENT = 1");
    $count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    echo "Cleared non-admin users (total users: $count)\n\n";
    
    // Enable foreign key checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    // Insert Classes
    echo "Inserting classes...\n";
    $classes = [
        ['Grade 1', 'A', '2024-2025'],
        ['Grade 1', 'B', '2024-2025'],
        ['Grade 2', 'A', '2024-2025'],
        ['Grade 2', 'B', '2024-2025'],
        ['Grade 3', 'A', '2024-2025'],
        ['Grade 3', 'B', '2024-2025'],
        ['Grade 4', 'A', '2024-2025'],
        ['Grade 4', 'B', '2024-2025'],
        ['Grade 5', 'A', '2024-2025'],
        ['Grade 5', 'B', '2024-2025'],
    ];
    $stmt = $pdo->prepare("INSERT INTO classes (class_name, section, academic_year) VALUES (?, ?, ?)");
    foreach ($classes as $class) {
        $stmt->execute($class);
    }
    echo "Inserted 10 classes\n\n";
    
    // Insert Teacher Users
    echo "Inserting teachers...\n";
    $teachers = [
        ['Sarah Williams', 'sarah.williams@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'],
        ['Michael Chen', 'michael.chen@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'],
        ['Emily Rodriguez', 'emily.rodriguez@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'],
        ['David Thompson', 'david.thompson@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'],
        ['Lisa Anderson', 'lisa.anderson@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'],
        ['James Wilson', 'james.wilson@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'],
        ['Maria Garcia', 'maria.garcia@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'],
        ['Robert Taylor', 'robert.taylor@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher'],
    ];
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, 'active')");
    $teacherIds = [];
    foreach ($teachers as $i => $teacher) {
        $stmt->execute($teacher);
        $teacherIds[] = $i + 2; // user_ids start from 2 (1 is admin)
    }
    echo "Inserted 8 teachers\n";
    
    // Insert Teacher Details
    $teacherDetails = [
        [2, '+1-555-0101', 'M.Ed Mathematics', 'Mathematics & Science'],
        [3, '+1-555-0102', 'M.A. English', 'English Literature'],
        [4, '+1-555-0103', 'M.Sc. Physics', 'General Science'],
        [5, '+1-555-0104', 'B.Ed. Social Studies', 'History & Geography'],
        [6, '+1-555-0105', 'M.Ed. Elementary', 'Primary Education'],
        [7, '+1-555-0106', 'B.A. Arts', 'Art & Creative Studies'],
        [8, '+1-555-0107', 'M.P.E. Physical', 'Physical Education'],
        [9, '+1-555-0108', 'M.Ed. Technology', 'Computer Science'],
    ];
    $stmt = $pdo->prepare("INSERT INTO teachers (user_id, phone, qualification, specialization) VALUES (?, ?, ?, ?)");
    foreach ($teacherDetails as $detail) {
        $stmt->execute($detail);
    }
    echo "Inserted teacher details\n\n";
    
    // Insert Subjects (66 subjects across all classes)
    echo "Inserting subjects...\n";
    $subjects = [];
    $subjectNames = ['Mathematics', 'English', 'Science', 'Social Studies', 'Art', 'Physical Education', 'Computer Science'];
    $subjectCodes = ['MATH', 'ENG', 'SCI', 'SS', 'ART', 'PE', 'CS'];
    
    for ($classId = 1; $classId <= 10; $classId++) {
        $grade = ceil($classId / 2);
        $section = ($classId % 2 == 1) ? 'A' : 'B';
        
        foreach ($subjectNames as $i => $subjectName) {
            // Grade 1-2 don't have Computer Science
            if ($subjectName == 'Computer Science' && $grade <= 2) continue;
            
            $code = $subjectCodes[$i] . $grade . ($section == 'A' ? '1' : '2') . '01';
            $subjects[] = [$subjectName, $code, $classId];
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO subjects (subject_name, subject_code, class_id) VALUES (?, ?, ?)");
    foreach ($subjects as $subject) {
        $stmt->execute($subject);
    }
    echo "Inserted " . count($subjects) . " subjects\n\n";
    
    // Insert Teacher-Class Assignments
    echo "Inserting teacher-class assignments...\n";
    $assignments = [
        // Sarah Williams (teacher_id=1) - Mathematics (subjects 1,3,13,15,25,27,39,41,53,55) & Science (subjects 3,15,27,41,55) for all classes
        [1, 1, 1], [1, 2, 7], [1, 3, 13], [1, 4, 19], [1, 5, 25], [1, 6, 32], [1, 7, 39], [1, 8, 46], [1, 9, 53], [1, 10, 60],
        [1, 1, 3], [1, 2, 9], [1, 3, 15], [1, 4, 21], [1, 5, 27], [1, 6, 34], [1, 7, 41], [1, 8, 48], [1, 9, 55], [1, 10, 62],
        // Michael Chen (teacher_id=2) - English (subjects 2,8,14,20,26,33,40,47,54,61)
        [2, 1, 2], [2, 2, 8], [2, 3, 14], [2, 4, 20], [2, 5, 26], [2, 6, 33], [2, 7, 40], [2, 8, 47], [2, 9, 54], [2, 10, 61],
        // Emily Rodriguez (teacher_id=3) - Science (starting from Grade 2)
        [3, 3, 15], [3, 4, 21], [3, 5, 27], [3, 6, 34], [3, 7, 41], [3, 8, 48], [3, 9, 55], [3, 10, 62],
        // David Thompson (teacher_id=4) - Social Studies (subjects 4,10,16,22,28,35,42,49,56,63)
        [4, 1, 4], [4, 2, 10], [4, 3, 16], [4, 4, 22], [4, 5, 28], [4, 6, 35], [4, 7, 42], [4, 8, 49], [4, 9, 56], [4, 10, 63],
        // James Wilson (teacher_id=5) - Primary Education for Grade 1
        [5, 1, 1], [5, 1, 2], [5, 1, 3], [5, 2, 7], [5, 2, 8], [5, 2, 9],
        // Lisa Anderson (teacher_id=6) - Art (subjects 5,11,17,23,29,36,43,50,57,64)
        [6, 1, 5], [6, 2, 11], [6, 3, 17], [6, 4, 23], [6, 5, 29], [6, 6, 36], [6, 7, 43], [6, 8, 50], [6, 9, 57], [6, 10, 64],
        // Maria Garcia (teacher_id=7) - Physical Education (subjects 6,12,18,24,31,38,45,52,59,66)
        [7, 1, 6], [7, 2, 12], [7, 3, 18], [7, 4, 24], [7, 5, 31], [7, 6, 38], [7, 7, 45], [7, 8, 52], [7, 9, 59], [7, 10, 66],
        // Robert Taylor (teacher_id=8) - Computer Science (subjects 30,37,44,51,58,65)
        [8, 5, 30], [8, 6, 37], [8, 7, 44], [8, 8, 51], [8, 9, 58], [8, 10, 65],
    ];
    
    $stmt = $pdo->prepare("INSERT INTO teacher_classes (teacher_id, class_id, subject_id) VALUES (?, ?, ?)");
    foreach ($assignments as $assignment) {
        $stmt->execute($assignment);
    }
    echo "Inserted " . count($assignments) . " teacher assignments\n\n";
    
    echo "=== SAMPLE DATA IMPORT COMPLETE ===\n";
    echo "Database: homework_new\n";
    echo "- 10 classes (Grade 1-5, sections A & B)\n";
    echo "- 8 teachers with specializations\n";
    echo "- " . count($subjects) . " subjects\n";
    echo "- " . count($assignments) . " teacher-class assignments\n";
    echo "- 1 admin user (admin@homework.com / admin123)\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
