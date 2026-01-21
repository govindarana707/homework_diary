-- ============================================
-- Online Homework Diary System - Database
-- ============================================

CREATE DATABASE IF NOT EXISTS homework_diary;
USE homework_diary;

-- Users Table (Main authentication table)
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'student', 'parent') NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    profile_image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Classes Table
CREATE TABLE classes (
    class_id INT PRIMARY KEY AUTO_INCREMENT,
    class_name VARCHAR(50) NOT NULL UNIQUE,
    section VARCHAR(10) DEFAULT NULL,
    academic_year VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Subjects Table
CREATE TABLE subjects (
    subject_id INT PRIMARY KEY AUTO_INCREMENT,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) DEFAULT NULL,
    class_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE
);

-- Teachers Table
CREATE TABLE teachers (
    teacher_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    qualification VARCHAR(100) DEFAULT NULL,
    specialization VARCHAR(100) DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Teacher-Class Assignment
CREATE TABLE teacher_classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_id INT NOT NULL,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE,
    UNIQUE KEY unique_assignment (teacher_id, class_id, subject_id)
);

-- Students Table
CREATE TABLE students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    class_id INT NOT NULL,
    roll_number VARCHAR(20) DEFAULT NULL,
    parent_id INT DEFAULT NULL,
    admission_date DATE DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE
);

-- Parents Table
CREATE TABLE parents (
    parent_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    occupation VARCHAR(100) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Update students table to link with parents
ALTER TABLE students 
ADD CONSTRAINT fk_parent 
FOREIGN KEY (parent_id) REFERENCES parents(parent_id) ON DELETE SET NULL;

-- Homework Table
CREATE TABLE homework (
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
);

-- Submissions Table
CREATE TABLE submissions (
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
);

-- Notifications Table
CREATE TABLE notifications (
    notification_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('homework', 'submission', 'remark', 'system') DEFAULT 'system',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- System Settings Table
CREATE TABLE settings (
    setting_id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- Insert Default Admin User
-- Password: admin123 (hashed)
-- ============================================
INSERT INTO users (name, email, password, role, status) VALUES 
('System Administrator', 'admin@homework.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Insert Default Settings
INSERT INTO settings (setting_key, setting_value) VALUES 
('system_name', 'Online Homework Diary System'),
('academic_year', '2024-2025'),
('email_notifications', '1'),
('max_file_size', '5242880'),
('allowed_file_types', 'pdf,doc,docx,jpg,jpeg,png');

-- ============================================
-- Sample Data for Testing
-- ============================================

-- Sample Classes
INSERT INTO classes (class_name, section, academic_year) VALUES 
('Class 1', 'A', '2024-2025'),
('Class 2', 'A', '2024-2025'),
('Class 3', 'A', '2024-2025'),
('Class 4', 'A', '2024-2025'),
('Class 5', 'A', '2024-2025');

-- Sample Subjects
INSERT INTO subjects (subject_name, subject_code, class_id) VALUES 
('Mathematics', 'MATH101', 1),
('English', 'ENG101', 1),
('Science', 'SCI101', 1),
('Mathematics', 'MATH201', 2),
('English', 'ENG201', 2),
('Science', 'SCI201', 2);

-- Sample Teacher User (Password: teacher123)
INSERT INTO users (name, email, password, role, status) VALUES 
('John Smith', 'teacher@homework.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active');

INSERT INTO teachers (user_id, phone, qualification, specialization) VALUES 
(2, '1234567890', 'M.Ed', 'Mathematics');

-- Assign teacher to class
INSERT INTO teacher_classes (teacher_id, class_id, subject_id) VALUES 
(1, 1, 1);

-- Sample Parent User (Password: parent123)
INSERT INTO users (name, email, password, role, status) VALUES 
('Mary Johnson', 'parent@homework.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active');

INSERT INTO parents (user_id, phone, occupation, address) VALUES 
(3, '9876543210', 'Engineer', '123 Main Street, City');

-- Sample Student User (Password: student123)
INSERT INTO users (name, email, password, role, status) VALUES 
('Alex Johnson', 'student@homework.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'active');

INSERT INTO students (user_id, class_id, roll_number, parent_id, admission_date) VALUES 
(4, 1, 'STU001', 1, '2024-01-15');

-- ============================================
-- Indexes for Performance
-- ============================================
CREATE INDEX idx_homework_class ON homework(class_id);
CREATE INDEX idx_homework_teacher ON homework(teacher_id);
CREATE INDEX idx_homework_due_date ON homework(due_date);
CREATE INDEX idx_submissions_homework ON submissions(homework_id);
CREATE INDEX idx_submissions_student ON submissions(student_id);
CREATE INDEX idx_notifications_user ON notifications(user_id);
CREATE INDEX idx_notifications_read ON notifications(is_read);
