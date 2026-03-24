<?php
// Fresh database setup for homework_new
$host = '127.0.0.1';
$port = '3307';
$user = 'root';
$password = '';
$dbname = 'homework_new';

try {
    // Connect without database
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Dropping and recreating database...\n";
    $pdo->exec("DROP DATABASE IF EXISTS $dbname");
    $pdo->exec("CREATE DATABASE $dbname");
    echo "Database $dbname created\n";
    
    // Connect to new database
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Creating tables...\n\n";
    
    // Create tables
    $pdo->exec("CREATE TABLE users (
        user_id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'teacher', 'student', 'parent') NOT NULL,
        status ENUM('active', 'inactive') DEFAULT 'active',
        profile_image VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("CREATE TABLE classes (
        class_id INT PRIMARY KEY AUTO_INCREMENT,
        class_name VARCHAR(50) NOT NULL UNIQUE,
        section VARCHAR(10) DEFAULT NULL,
        academic_year VARCHAR(20) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $pdo->exec("CREATE TABLE subjects (
        subject_id INT PRIMARY KEY AUTO_INCREMENT,
        subject_name VARCHAR(100) NOT NULL,
        subject_code VARCHAR(20) DEFAULT NULL,
        class_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE
    )");
    
    $pdo->exec("CREATE TABLE teachers (
        teacher_id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        phone VARCHAR(20) DEFAULT NULL,
        qualification VARCHAR(100) DEFAULT NULL,
        specialization VARCHAR(100) DEFAULT NULL,
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
    )");
    
    $pdo->exec("CREATE TABLE teacher_classes (
        id INT PRIMARY KEY AUTO_INCREMENT,
        teacher_id INT NOT NULL,
        class_id INT NOT NULL,
        subject_id INT NOT NULL,
        assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
        FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE,
        FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE,
        UNIQUE KEY unique_assignment (teacher_id, class_id, subject_id)
    )");
    
    $pdo->exec("CREATE TABLE parents (
        parent_id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        phone VARCHAR(20) DEFAULT NULL,
        occupation VARCHAR(100) DEFAULT NULL,
        address TEXT DEFAULT NULL,
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
    )");
    
    $pdo->exec("CREATE TABLE students (
        student_id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        class_id INT NOT NULL,
        roll_number VARCHAR(20) DEFAULT NULL,
        parent_id INT DEFAULT NULL,
        admission_date DATE DEFAULT NULL,
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
        FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE,
        FOREIGN KEY (parent_id) REFERENCES parents(parent_id) ON DELETE SET NULL
    )");
    
    $pdo->exec("CREATE TABLE homework (
        homework_id INT PRIMARY KEY AUTO_INCREMENT,
        teacher_id INT NOT NULL,
        class_id INT NOT NULL,
        subject_id INT NOT NULL,
        title VARCHAR(200) NOT NULL,
        description TEXT NOT NULL,
        file_path VARCHAR(255) DEFAULT NULL,
        due_date DATE NOT NULL,
        priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
        status ENUM('active', 'expired', 'archived') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
        FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE,
        FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE
    )");
    
    $pdo->exec("CREATE TABLE submissions (
        submission_id INT PRIMARY KEY AUTO_INCREMENT,
        homework_id INT NOT NULL,
        student_id INT NOT NULL,
        file_path VARCHAR(255) DEFAULT NULL,
        submission_text TEXT DEFAULT NULL,
        remarks TEXT DEFAULT NULL,
        grade VARCHAR(10) DEFAULT NULL,
        status ENUM('pending', 'submitted', 'reviewed', 'late') DEFAULT 'pending',
        submitted_at TIMESTAMP NULL DEFAULT NULL,
        reviewed_at TIMESTAMP NULL DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (homework_id) REFERENCES homework(homework_id) ON DELETE CASCADE,
        FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
        UNIQUE KEY unique_submission (homework_id, student_id)
    )");
    
    $pdo->exec("CREATE TABLE notifications (
        notification_id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        title VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        type ENUM('homework', 'submission', 'remark', 'system') DEFAULT 'system',
        is_read BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
    )");
    
    $pdo->exec("CREATE TABLE settings (
        setting_id INT PRIMARY KEY AUTO_INCREMENT,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT NOT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    
    echo "Tables created successfully!\n\n";
    
    // Insert Admin
    echo "Inserting admin user...\n";
    $pdo->exec("INSERT INTO users (name, email, password, role, status) VALUES 
        ('System Administrator', 'admin@homework.com', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active')");
    
    // Insert Settings
    $pdo->exec("INSERT INTO settings (setting_key, setting_value) VALUES 
        ('system_name', 'Online Homework Diary System'),
        ('academic_year', '2024-2025'),
        ('email_notifications', '1'),
        ('max_file_size', '5242880'),
        ('allowed_file_types', 'pdf,doc,docx,jpg,jpeg,png')");
    
    echo "Admin and settings added!\n\n";
    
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
    
    // Insert Teachers
    echo "Inserting teachers...\n";
    $teachers = [
        ['Sarah Williams', 'sarah.williams@school.com', 'teacher'],
        ['Michael Chen', 'michael.chen@school.com', 'teacher'],
        ['Emily Rodriguez', 'emily.rodriguez@school.com', 'teacher'],
        ['David Thompson', 'david.thompson@school.com', 'teacher'],
        ['Lisa Anderson', 'lisa.anderson@school.com', 'teacher'],
        ['James Wilson', 'james.wilson@school.com', 'teacher'],
        ['Maria Garcia', 'maria.garcia@school.com', 'teacher'],
        ['Robert Taylor', 'robert.taylor@school.com', 'teacher'],
    ];
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', ?, 'active')");
    foreach ($teachers as $teacher) {
        $stmt->execute($teacher);
    }
    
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
    echo "Inserted 8 teachers\n\n";
    
    // Insert Subjects
    echo "Inserting subjects...\n";
    $subjectNames = ['Mathematics', 'English', 'Science', 'Social Studies', 'Art', 'Physical Education', 'Computer Science'];
    $subjectCodes = ['MATH', 'ENG', 'SCI', 'SS', 'ART', 'PE', 'CS'];
    
    $stmt = $pdo->prepare("INSERT INTO subjects (subject_name, subject_code, class_id) VALUES (?, ?, ?)");
    $subjectCount = 0;
    for ($classId = 1; $classId <= 10; $classId++) {
        $grade = ceil($classId / 2);
        $section = ($classId % 2 == 1) ? 'A' : 'B';
        
        foreach ($subjectNames as $i => $subjectName) {
            if ($subjectName == 'Computer Science' && $grade <= 2) continue;
            
            $code = $subjectCodes[$i] . $grade . ($section == 'A' ? '1' : '2') . '01';
            $stmt->execute([$subjectName, $code, $classId]);
            $subjectCount++;
        }
    }
    echo "Inserted $subjectCount subjects\n\n";
    
    // Insert Teacher-Class Assignments
    echo "Inserting teacher assignments...\n";
    $assignments = [
        [1, 1, 1], [1, 2, 7], [1, 3, 13], [1, 4, 19], [1, 5, 25], [1, 6, 32], [1, 7, 39], [1, 8, 46], [1, 9, 53], [1, 10, 60],
        [1, 1, 3], [1, 2, 9], [1, 3, 15], [1, 4, 21], [1, 5, 27], [1, 6, 34], [1, 7, 41], [1, 8, 48], [1, 9, 55], [1, 10, 62],
        [2, 1, 2], [2, 2, 8], [2, 3, 14], [2, 4, 20], [2, 5, 26], [2, 6, 33], [2, 7, 40], [2, 8, 47], [2, 9, 54], [2, 10, 61],
        [3, 3, 15], [3, 4, 21], [3, 5, 27], [3, 6, 34], [3, 7, 41], [3, 8, 48], [3, 9, 55], [3, 10, 62],
        [4, 1, 4], [4, 2, 10], [4, 3, 16], [4, 4, 22], [4, 5, 28], [4, 6, 35], [4, 7, 42], [4, 8, 49], [4, 9, 56], [4, 10, 63],
        [5, 1, 1], [5, 1, 2], [5, 1, 3], [5, 2, 7], [5, 2, 8], [5, 2, 9],
        [6, 1, 5], [6, 2, 11], [6, 3, 17], [6, 4, 23], [6, 5, 29], [6, 6, 36], [6, 7, 43], [6, 8, 50], [6, 9, 57], [6, 10, 64],
        [7, 1, 6], [7, 2, 12], [7, 3, 18], [7, 4, 24], [7, 5, 31], [7, 6, 38], [7, 7, 45], [7, 8, 52], [7, 9, 59], [7, 10, 66],
        [8, 5, 30], [8, 6, 37], [8, 7, 44], [8, 8, 51], [8, 9, 58], [8, 10, 65],
    ];
    
    $stmt = $pdo->prepare("INSERT INTO teacher_classes (teacher_id, class_id, subject_id) VALUES (?, ?, ?)");
    foreach ($assignments as $assignment) {
        $stmt->execute($assignment);
    }
    echo "Inserted " . count($assignments) . " teacher assignments\n\n";
    
    echo "=== DATABASE SETUP COMPLETE ===\n";
    echo "Database: homework_new\n";
    echo "- 10 classes (Grade 1-5, sections A & B)\n";
    echo "- 8 teachers with specializations\n";
    echo "- $subjectCount subjects\n";
    echo "- " . count($assignments) . " teacher-class assignments\n";
    echo "- 1 admin user (admin@homework.com / admin123)\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
