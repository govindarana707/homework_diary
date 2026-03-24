<?php
// API endpoint for getting submission details
require_once '../includes/db.php';
require_once '../includes/auth.php';

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$submission_id = $_GET['id'] ?? 0;
$student_id = get_role_id();

$submission = fetch_single("
    SELECT s.*, h.title as homework_title, sub.subject_name
    FROM submissions s
    JOIN homework h ON s.homework_id = h.homework_id
    JOIN subjects sub ON h.subject_id = sub.subject_id
    WHERE s.submission_id = $submission_id AND s.student_id = $student_id
");

if ($submission) {
    header('Content-Type: application/json');
    echo json_encode($submission);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Submission not found']);
}
