<?php
require_once '../includes/auth.php';
require_role('student');

$page_title = 'My Submissions';
include '../includes/header.php';

$student_id = get_role_id();
$user = get_user_data();

// Get student info
$student_info = fetch_single("
    SELECT s.*, c.class_name, c.section
    FROM students s
    JOIN classes c ON s.class_id = c.class_id
    WHERE s.student_id = $student_id
");

if (!$student_info) {
    $user_id = get_user_id();
    $student_info = fetch_single("
        SELECT s.*, c.class_name, c.section
        FROM students s
        JOIN classes c ON s.class_id = c.class_id
        WHERE s.user_id = $user_id
    ");
}

$class_id = $student_info ? $student_info['class_id'] : 0;

// Get student's submissions with homework details
$submissions = fetch_all("
    SELECT s.*, h.title as homework_title, h.description, h.due_date,
           sub.subject_name, u.name as teacher_name
    FROM submissions s
    JOIN homework h ON s.homework_id = h.homework_id
    JOIN subjects sub ON h.subject_id = sub.subject_id
    JOIN teachers t ON h.teacher_id = t.teacher_id
    JOIN users u ON t.user_id = u.user_id
    WHERE s.student_id = $student_id
    ORDER BY s.submitted_at DESC
");

// Get statistics
$stats = [
    'total' => count($submissions),
    'submitted' => count(array_filter($submissions, fn($s) => $s['status'] === 'submitted')),
    'reviewed' => count(array_filter($submissions, fn($s) => $s['status'] === 'reviewed')),
    'graded' => count(array_filter($submissions, fn($s) => $s['grade'] !== null)),
];
?>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h3 class="sidebar-title">Student Panel</h3>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="homework.php" class="nav-link">
                    <i class="fas fa-tasks"></i>
                    <span>My Homework</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="submissions.php" class="nav-link active">
                    <i class="fas fa-file-alt"></i>
                    <span>My Submissions</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="/homework/logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--dark); margin-right: 1rem;">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>My Submissions</h2>
            </div>
            <div class="topbar-right">
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p><?php echo htmlspecialchars($student_info['class_name'] . ' ' . ($student_info['section'] ?? '')); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['total']; ?></h3>
                        <p>Total Submissions</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon info">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['submitted']; ?></h3>
                        <p>Pending Review</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['reviewed']; ?></h3>
                        <p>Reviewed</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $stats['graded']; ?></h3>
                        <p>Graded</p>
                    </div>
                </div>
            </div>

            <!-- Submissions List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i>
                        Submission History
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="homework-table">
                            <thead>
                                <tr>
                                    <th>Homework</th>
                                    <th>Subject</th>
                                    <th>Teacher</th>
                                    <th>Submitted</th>
                                    <th>Status</th>
                                    <th>Grade</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($submissions)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No submissions yet</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($submissions as $sub): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($sub['homework_title']); ?></strong>
                                            </td>
                                            <td>
                                                <span class="subject-badge"><?php echo htmlspecialchars($sub['subject_name']); ?></span>
                                            </td>
                                            <td><?php echo htmlspecialchars($sub['teacher_name']); ?></td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($sub['submitted_at'])); ?>
                                                <small class="text-muted"><?php echo date('h:i A', strtotime($sub['submitted_at'])); ?></small>
                                            </td>
                                            <td>
                                                <span class="status-badge status-<?php echo $sub['status']; ?>">
                                                    <?php echo ucfirst($sub['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($sub['grade']): ?>
                                                    <span class="grade-badge"><?php echo htmlspecialchars($sub['grade']); ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button onclick="viewSubmission(<?php echo $sub['submission_id']; ?>)" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- View Submission Modal -->
<div id="viewModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Submission Details</h3>
            <button class="close-btn" onclick="closeModal('viewModal')">&times;</button>
        </div>
        <div class="modal-body" id="viewModalBody">
            <!-- Content loaded via JS -->
        </div>
    </div>
</div>

<style>
.homework-table { width: 100%; border-collapse: collapse; }
.homework-table th { background: var(--light); padding: 1rem; text-align: left; font-weight: 600; border-bottom: 2px solid var(--gray-light); }
.homework-table td { padding: 1rem; border-bottom: 1px solid var(--gray-light); }
.homework-table tr:hover { background: var(--light); }
.subject-badge { background: var(--info); color: white; padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.875rem; }
.status-badge { padding: 0.25rem 0.75rem; border-radius: 0.25rem; font-size: 0.875rem; font-weight: 500; }
.status-submitted { background: var(--info); color: white; }
.status-reviewed { background: var(--success); color: white; }
.grade-badge { background: var(--primary); color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-weight: 600; }
.modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
.modal-content { background: white; margin: 2rem auto; width: 90%; max-width: 600px; border-radius: 0.5rem; }
.modal-header { padding: 1.5rem; border-bottom: 1px solid var(--gray-light); display: flex; justify-content: space-between; }
.modal-body { padding: 1.5rem; }
.close-btn { background: none; border: none; font-size: 1.5rem; cursor: pointer; }
</style>

<script>
function viewSubmission(submissionId) {
    document.getElementById('viewModal').style.display = 'block';
    document.getElementById('viewModalBody').innerHTML = '<p>Loading...</p>';
    
    // Fetch submission details
    fetch(`api/submission.php?id=${submissionId}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('viewModalBody').innerHTML = `
                <h4>${data.homework_title}</h4>
                <p><strong>Subject:</strong> ${data.subject_name}</p>
                <p><strong>Status:</strong> ${data.status}</p>
                <p><strong>Submitted:</strong> ${new Date(data.submitted_at).toLocaleString()}</p>
                ${data.grade ? `<p><strong>Grade:</strong> ${data.grade}</p>` : ''}
                ${data.remarks ? `<p><strong>Remarks:</strong> ${data.remarks}</p>` : ''}
                ${data.submission_text ? `<p><strong>Your Answer:</strong></p><div style="background:#f8fafc;padding:1rem;border-radius:4px;">${data.submission_text}</div>` : ''}
                ${data.file_path ? `<p><strong>File:</strong> <a href="${data.file_path}" target="_blank">View Uploaded File</a></p>` : ''}
            `;
        })
        .catch(() => {
            document.getElementById('viewModalBody').innerHTML = '<p style="color:red">Error loading details</p>';
        });
}

function closeModal(id) { document.getElementById(id).style.display = 'none'; }
window.onclick = function(e) { if(e.target.classList.contains('modal')) e.target.style.display = 'none'; }
document.querySelector('.sidebar-toggle').addEventListener('click', () => {
    document.querySelector('.sidebar').classList.toggle('collapsed');
});
</script>

<?php include '../includes/footer.php'; ?>
