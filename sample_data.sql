-- ============================================
-- Comprehensive Sample Data for Homework System
-- ============================================

USE homework_diary;

-- Clear existing sample data (except admin)
DELETE FROM submissions;
DELETE FROM homework;
DELETE FROM notifications;
DELETE FROM teacher_classes;
DELETE FROM students;
DELETE FROM parents;
DELETE FROM teachers;
DELETE FROM subjects;
DELETE FROM classes;
DELETE FROM users WHERE user_id > 1;

-- ============================================
-- Classes (10 classes across different levels)
-- ============================================
INSERT INTO classes (class_name, section, academic_year) VALUES 
('Grade 1', 'A', '2024-2025'),
('Grade 1', 'B', '2024-2025'),
('Grade 2', 'A', '2024-2025'),
('Grade 2', 'B', '2024-2025'),
('Grade 3', 'A', '2024-2025'),
('Grade 3', 'B', '2024-2025'),
('Grade 4', 'A', '2024-2025'),
('Grade 4', 'B', '2024-2025'),
('Grade 5', 'A', '2024-2025'),
('Grade 5', 'B', '2024-2025');

-- ============================================
-- Teachers (8 teachers with different specializations)
-- ============================================
INSERT INTO users (name, email, password, role, status) VALUES 
('Sarah Williams', 'sarah.williams@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active'),
('Michael Chen', 'michael.chen@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active'),
('Emily Rodriguez', 'emily.rodriguez@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active'),
('David Thompson', 'david.thompson@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active'),
('Lisa Anderson', 'lisa.anderson@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active'),
('James Wilson', 'james.wilson@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active'),
('Maria Garcia', 'maria.garcia@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active'),
('Robert Taylor', 'robert.taylor@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'active');

INSERT INTO teachers (user_id, phone, qualification, specialization) VALUES 
(2, '+1-555-0101', 'M.Ed Mathematics', 'Mathematics & Science'),
(3, '+1-555-0102', 'M.A. English', 'English Literature'),
(4, '+1-555-0103', 'M.Sc. Physics', 'General Science'),
(5, '+1-555-0104', 'B.Ed. Social Studies', 'History & Geography'),
(6, '+1-555-0105', 'M.Ed. Elementary', 'Primary Education'),
(7, '+1-555-0106', 'B.A. Arts', 'Art & Creative Studies'),
(8, '+1-555-0107', 'M.P.E. Physical', 'Physical Education'),
(9, '+1-555-0108', 'M.Ed. Technology', 'Computer Science');

-- ============================================
-- Subjects (Comprehensive curriculum)
-- ============================================
INSERT INTO subjects (subject_name, subject_code, class_id) VALUES 
-- Grade 1 Subjects
('Mathematics', 'G1M101', 1),
('English', 'G1E101', 1),
('Science', 'G1S101', 1),
('Social Studies', 'G1SS101', 1),
('Art', 'G1A101', 1),
('Physical Education', 'G1PE101', 1),

-- Grade 1-B Subjects
('Mathematics', 'G1M102', 2),
('English', 'G1E102', 2),
('Science', 'G1S102', 2),
('Social Studies', 'G1SS102', 2),
('Art', 'G1A102', 2),
('Physical Education', 'G1PE102', 2),

-- Grade 2 Subjects
('Mathematics', 'G2M101', 3),
('English', 'G2E101', 3),
('Science', 'G2S101', 3),
('Social Studies', 'G2SS101', 3),
('Art', 'G2A101', 3),
('Physical Education', 'G2PE101', 3),

-- Grade 2-B Subjects
('Mathematics', 'G2M102', 4),
('English', 'G2E102', 4),
('Science', 'G2S102', 4),
('Social Studies', 'G2SS102', 4),
('Art', 'G2A102', 4),
('Physical Education', 'G2PE102', 4),

-- Grade 3 Subjects
('Mathematics', 'G3M101', 5),
('English', 'G3E101', 5),
('Science', 'G3S101', 5),
('Social Studies', 'G3SS101', 5),
('Computer Science', 'G3CS101', 5),
('Art', 'G3A101', 5),
('Physical Education', 'G3PE101', 5),

-- Grade 3-B Subjects
('Mathematics', 'G3M102', 6),
('English', 'G3E102', 6),
('Science', 'G3S102', 6),
('Social Studies', 'G3SS102', 6),
('Computer Science', 'G3CS102', 6),
('Art', 'G3A102', 6),
('Physical Education', 'G3PE102', 6),

-- Grade 4 Subjects
('Mathematics', 'G4M101', 7),
('English', 'G4E101', 7),
('Science', 'G4S101', 7),
('Social Studies', 'G4SS101', 7),
('Computer Science', 'G4CS101', 7),
('Art', 'G4A101', 7),
('Physical Education', 'G4PE101', 7),

-- Grade 4-B Subjects
('Mathematics', 'G4M102', 8),
('English', 'G4E102', 8),
('Science', 'G4S102', 8),
('Social Studies', 'G4SS102', 8),
('Computer Science', 'G4CS102', 8),
('Art', 'G4A102', 8),
('Physical Education', 'G4PE102', 8),

-- Grade 5 Subjects
('Mathematics', 'G5M101', 9),
('English', 'G5E101', 9),
('Science', 'G5S101', 9),
('Social Studies', 'G5SS101', 9),
('Computer Science', 'G5CS101', 9),
('Art', 'G5A101', 9),
('Physical Education', 'G5PE101', 9),

-- Grade 5-B Subjects
('Mathematics', 'G5M102', 10),
('English', 'G5E102', 10),
('Science', 'G5S102', 10),
('Social Studies', 'G5SS102', 10),
('Computer Science', 'G5CS102', 10),
('Art', 'G5A102', 10),
('Physical Education', 'G5PE102', 10);

-- ============================================
-- Teacher-Class-Subject Assignments
-- ============================================
INSERT INTO teacher_classes (teacher_id, class_id, subject_id) VALUES 
-- Sarah Williams (Mathematics & Science)
(1, 1, 1), (1, 2, 7), (1, 3, 13), (1, 4, 19), (1, 5, 25), (1, 6, 32), (1, 7, 39), (1, 8, 46), (1, 9, 53), (1, 10, 60),
(1, 1, 3), (1, 2, 9), (1, 3, 15), (1, 4, 21), (1, 5, 27), (1, 6, 34), (1, 7, 41), (1, 8, 48), (1, 9, 55), (1, 10, 62),

-- Michael Chen (English)
(2, 1, 2), (2, 2, 8), (2, 3, 14), (2, 4, 20), (2, 5, 26), (2, 6, 33), (2, 7, 40), (2, 8, 47), (2, 9, 54), (2, 10, 61),

-- Emily Rodriguez (General Science)
(3, 3, 15), (3, 4, 21), (3, 5, 27), (3, 6, 34), (3, 7, 41), (3, 8, 48), (3, 9, 55), (3, 10, 62),

-- David Thompson (Social Studies)
(4, 1, 4), (4, 2, 10), (4, 3, 16), (4, 4, 22), (4, 5, 28), (4, 6, 35), (4, 7, 42), (4, 8, 49), (4, 9, 56), (4, 10, 63),

-- James Wilson (Primary Education)
(5, 1, 1), (5, 1, 2), (5, 1, 3), (5, 2, 7), (5, 2, 8), (5, 2, 9),

-- Lisa Anderson (Art)
(6, 1, 5), (6, 2, 11), (6, 3, 17), (6, 4, 23), (6, 5, 29), (6, 6, 36), (6, 7, 43), (6, 8, 50), (6, 9, 57), (6, 10, 64),

-- Maria Garcia (Physical Education)
(7, 1, 6), (7, 2, 12), (7, 3, 18), (7, 4, 24), (7, 5, 31), (7, 6, 38), (7, 7, 45), (7, 8, 52), (7, 9, 59), (7, 10, 66),

-- Robert Taylor (Computer Science)
(8, 5, 30), (8, 6, 37), (8, 7, 44), (8, 8, 51), (8, 9, 58), (8, 10, 65);
