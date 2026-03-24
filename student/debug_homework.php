<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

$student_id = get_role_id();
$user_id = get_user_id();

// Get student info
$student_info = fetch_single("
    SELECT s.*, c.class_name, c.section
    FROM students s
    JOIN classes c ON s.class_id = c.class_id
    WHERE s.student_id = $student_id
");

if (!$student_info) {
    $student_info = fetch_single("
        SELECT s.*, c.class_name, c.section
        FROM students s
        JOIN classes c ON s.class_id = c.class_id
        WHERE s.user_id = $user_id
    ");
}

$class_id = $student_info ? $student_info['class_id'] : 0;

// Check homework ID 3
$homework_id = 3;
$view_homework = fetch_single("
    SELECT h.*, sub.subject_name, u.name as teacher_name
    FROM homework h
    JOIN subjects sub ON h.subject_id = sub.subject_id
    JOIN teachers t ON h.teacher_id = t.teacher_id
    JOIN users u ON t.user_id = u.user_id
    WHERE h.homework_id = $homework_id AND h.class_id = $class_id
");

echo "Student ID: $student_id\n";
echo "User ID: $user_id\n";
echo "Class ID: $class_id\n";
echo "Student Info:\n";
print_r($student_info);
echo "\nHomework ID 3 Query:\n";
print_r($view_homework);

// Check if homework exists at all
$all_hw = fetch_all("SELECT homework_id, title, class_id FROM homework WHERE homework_id = 3");
echo "\nAll Homework ID 3:\n";
print_r($all_hw);

// Check classes
$classes = fetch_all("SELECT class_id, class_name FROM classes");
echo "\nAll Classes:\n";
print_r($classes);
