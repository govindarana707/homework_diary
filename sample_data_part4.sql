-- ============================================
-- Notifications (30 notifications for different users)
-- ============================================
INSERT INTO notifications (user_id, title, message, type, is_read) VALUES 

-- Student notifications
(30, 'New Homework Assigned', 'New mathematics homework "Addition Practice" has been assigned. Due date: December 20, 2024.', 'homework', 0),
(30, 'Homework Reminder', 'Your mathematics homework is due tomorrow. Please submit it on time.', 'system', 0),
(30, 'Homework Graded', 'Your addition practice homework has been graded. You received A+!', 'remark', 1),
(31, 'New Homework Assigned', 'New mathematics homework "Addition Practice" has been assigned. Due date: December 20, 2024.', 'homework', 0),
(31, 'Homework Graded', 'Your addition practice homework has been graded. You received A!', 'remark', 1),
(32, 'Homework Reminder', 'Your mathematics homework is due tomorrow. Please submit it on time.', 'system', 0),
(38, 'New Homework Assigned', 'New mathematics homework "Multiplication Tables" has been assigned. Due date: December 22, 2024.', 'homework', 0),
(38, 'Homework Graded', 'Your multiplication tables homework has been graded. You received A+!', 'remark', 1),
(46, 'New Homework Assigned', 'New science homework "Plant Life Cycle" has been assigned. Due date: December 22, 2024.', 'homework', 0),
(46, 'New Homework Assigned', 'New computer science homework "Introduction to Coding" has been assigned. Due date: December 22, 2024.', 'homework', 0),
(54, 'New Homework Assigned', 'New english homework "Essay Writing" has been assigned. Due date: December 24, 2024.', 'homework', 0),
(54, 'New Homework Assigned', 'New computer science homework "Internet Safety" has been assigned. Due date: December 24, 2024.', 'homework', 0),

-- Parent notifications
(10, 'Child Homework Alert', 'Emma Johnson has new mathematics homework assigned. Due date: December 20, 2024.', 'homework', 0),
(10, 'Child Performance Update', 'Emma Johnson submitted her mathematics homework and received A+ grade.', 'remark', 1),
(11, 'Child Homework Alert', 'Oliver Smith has new mathematics homework assigned. Due date: December 20, 2024.', 'homework', 0),
(11, 'Child Performance Update', 'Oliver Smith submitted his mathematics homework and received A grade.', 'remark', 1),
(17, 'Child Homework Alert', 'Evelyn Robinson has new science homework assigned. Due date: December 22, 2024.', 'homework', 0),
(17, 'Child Homework Alert', 'Evelyn Robinson has new computer science homework assigned. Due date: December 22, 2024.', 'homework', 0),
(18, 'Child Homework Alert', 'Lucas Clark has new science homework assigned. Due date: December 22, 2024.', 'homework', 0),
(18, 'Child Performance Update', 'Lucas Clark submitted his science homework successfully.', 'remark', 1),

-- Teacher notifications
(2, 'New Submission', 'Emma Johnson submitted homework: Addition Practice', 'submission', 1),
(2, 'New Submission', 'Oliver Smith submitted homework: Addition Practice', 'submission', 1),
(2, 'New Submission', 'Sophia Brown submitted homework: Addition Practice', 'submission', 0),
(1, 'New Submission', 'Mason Anderson submitted homework: Multiplication Tables', 'submission', 1),
(1, 'New Submission', 'Mia Thomas submitted homework: Multiplication Tables', 'submission', 0),
(3, 'New Submission', 'Evelyn Robinson submitted homework: Plant Life Cycle', 'submission', 1),
(3, 'New Submission', 'Lucas Clark submitted homework: Plant Life Cycle', 'submission', 0),
(8, 'New Submission', 'Evelyn Robinson submitted homework: Introduction to Coding', 'submission', 1),
(8, 'New Submission', 'Victoria Roberts submitted homework: Internet Safety', 'submission', 0),

-- System notifications
(1, 'System Update', 'The homework system has been updated with new features.', 'system', 1),
(2, 'Welcome Message', 'Welcome to the Online Homework Diary System!', 'system', 1),
(3, 'Maintenance Notice', 'System maintenance scheduled for this weekend.', 'system', 0);

-- ============================================
-- Additional Settings
-- ============================================
INSERT INTO settings (setting_key, setting_value) VALUES 
('school_name', 'Springfield Elementary School'),
('school_address', '123 Education Street, Springfield, ST 12345'),
('school_phone', '+1-555-0000'),
('school_email', 'info@springfield.edu'),
('principal_name', 'Dr. Edward Johnson'),
('academic_start_date', '2024-09-01'),
('academic_end_date', '2025-06-30'),
('grading_scale', 'A+:90-100, A:85-89, B+:80-84, B:75-79, C+:70-74, C:65-69, D:60-64, F:0-59'),
('homework_policy', 'All homework must be submitted by the due date. Late submissions will receive reduced grades.'),
('max_upload_size', '10485760'),
('allowed_extensions', 'pdf,doc,docx,txt,jpg,jpeg,png,gif,zip'),
('auto_reminder_days', '2'),
('parent_access', 'enabled'),
('student_access', 'enabled'),
('teacher_access', 'enabled'),
('admin_email', 'admin@springfield.edu'),
('support_email', 'support@springfield.edu'),
('timezone', 'America/New_York'),
('date_format', 'm/d/Y'),
('time_format', 'h:i A'),
('language', 'en');

-- ============================================
-- Summary Statistics
-- ============================================
-- This query shows the summary of sample data created:
SELECT 
    'Users' as table_name, COUNT(*) as record_count FROM users
UNION ALL
SELECT 
    'Classes', COUNT(*) FROM classes
UNION ALL
SELECT 
    'Subjects', COUNT(*) FROM subjects
UNION ALL
SELECT 
    'Teachers', COUNT(*) FROM teachers
UNION ALL
SELECT 
    'Parents', COUNT(*) FROM parents
UNION ALL
SELECT 
    'Students', COUNT(*) FROM students
UNION ALL
SELECT 
    'Teacher Assignments', COUNT(*) FROM teacher_classes
UNION ALL
SELECT 
    'Homework', COUNT(*) FROM homework
UNION ALL
SELECT 
    'Submissions', COUNT(*) FROM submissions
UNION ALL
SELECT 
    'Notifications', COUNT(*) FROM notifications
UNION ALL
SELECT 
    'Settings', COUNT(*) FROM settings;
