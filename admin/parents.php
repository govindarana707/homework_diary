<?php
require_once '../includes/auth.php';
require_role('admin');

$page_title = 'Manage Parents';
include '../includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = sanitize($_POST['name']);
                $email = sanitize($_POST['email']);
                $phone = sanitize($_POST['phone']);
                $occupation = sanitize($_POST['occupation']);
                $address = sanitize($_POST['address']);
                $password = hash_password($_POST['password']);

                // Insert user
                $sql = "INSERT INTO users (name, email, password, role, status) 
                        VALUES ('$name', '$email', '$password', 'parent', 'active')";
                if (query($sql)) {
                    $user_id = last_insert_id();

                    // Insert parent
                    $sql = "INSERT INTO parents (user_id, phone, occupation, address) 
                            VALUES ($user_id, '$phone', '$occupation', '$address')";
                    query($sql);

                    $success = 'Parent added successfully';
                } else {
                    $error = 'Failed to add parent. Email may already exist.';
                }
                break;

            case 'edit':
                $parent_id = (int) $_POST['parent_id'];
                $name = sanitize($_POST['name']);
                $email = sanitize($_POST['email']);
                $phone = sanitize($_POST['phone']);
                $occupation = sanitize($_POST['occupation']);
                $address = sanitize($_POST['address']);

                // Get user_id
                $parent = fetch_single("SELECT user_id FROM parents WHERE parent_id = $parent_id");
                $user_id = $parent['user_id'];

                // Update user
                $sql = "UPDATE users SET name = '$name', email = '$email' WHERE user_id = $user_id";
                query($sql);

                // Update parent
                $sql = "UPDATE parents SET phone = '$phone', occupation = '$occupation', 
                        address = '$address' WHERE parent_id = $parent_id";
                query($sql);

                $success = 'Parent updated successfully';
                break;

            case 'delete':
                $parent_id = (int) $_POST['parent_id'];

                // Check if parent has assigned children
                $children_count = fetch_single("SELECT COUNT(*) as count FROM students WHERE parent_id = $parent_id")['count'];

                if ($children_count > 0) {
                    $error = "Cannot delete parent. They have $children_count assigned student(s). Please reassign the students first.";
                } else {
                    $sql = "DELETE FROM users WHERE user_id = (SELECT user_id FROM parents WHERE parent_id = $parent_id)";
                    if (query($sql)) {
                        $success = 'Parent deleted successfully';
                    } else {
                        $error = 'Failed to delete parent';
                    }
                }
                break;

            case 'toggle_status':
                $parent_id = (int) $_POST['parent_id'];
                $parent = fetch_single("SELECT user_id FROM parents WHERE parent_id = $parent_id");
                $user_id = $parent['user_id'];

                $sql = "UPDATE users SET status = IF(status = 'active', 'inactive', 'active') WHERE user_id = $user_id";
                query($sql);
                $success = 'Parent status updated successfully';
                break;

            case 'bulk_delete':
                if (!empty($_POST['parent_ids'])) {
                    $ids = implode(',', array_map('intval', $_POST['parent_ids']));

                    // Check if any parent has assigned children
                    $children_check = fetch_single("SELECT COUNT(*) as count FROM students WHERE parent_id IN ($ids)")['count'];

                    if ($children_check > 0) {
                        $error = "Cannot delete selected parents. Some have assigned students. Please reassign the students first.";
                    } else {
                        $sql = "DELETE FROM users WHERE user_id IN (SELECT user_id FROM parents WHERE parent_id IN ($ids))";
                        query($sql);
                        $success = 'Selected parents deleted successfully';
                    }
                }
                break;
        }
    }
}

// Get filter parameters
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Build WHERE clause
$where = [];
if ($search) {
    $where[] = "(u.name LIKE '%$search%' OR u.email LIKE '%$search%' OR p.phone LIKE '%$search%' OR p.occupation LIKE '%$search%')";
}
if ($status_filter) {
    $where[] = "u.status = '$status_filter'";
}
$where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$count_sql = "SELECT COUNT(*) as count FROM parents p 
              JOIN users u ON p.user_id = u.user_id 
              $where_sql";
$total = fetch_single($count_sql)['count'];
$total_pages = ceil($total / $per_page);

// Get parents with pagination
$parents = fetch_all("
    SELECT p.*, u.name, u.email, u.status,
           (SELECT COUNT(*) FROM students WHERE parent_id = p.parent_id) as children_count
    FROM parents p
    JOIN users u ON p.user_id = u.user_id
    $where_sql
    ORDER BY u.name ASC
    LIMIT $per_page OFFSET $offset
");

// Get statistics
$stats = [
    'total' => fetch_single("SELECT COUNT(*) as count FROM parents")['count'],
    'active' => fetch_single("SELECT COUNT(*) as count FROM parents p JOIN users u ON p.user_id = u.user_id WHERE u.status = 'active'")['count'],
    'inactive' => fetch_single("SELECT COUNT(*) as count FROM parents p JOIN users u ON p.user_id = u.user_id WHERE u.status = 'inactive'")['count'],
    'with_children' => fetch_single("SELECT COUNT(DISTINCT parent_id) as count FROM students WHERE parent_id IS NOT NULL")['count'],
];

$user = get_user_data();
?>

<style>
    .filter-bar {
        background: white;
        padding: 1.5rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        margin-bottom: 1.5rem;
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: end;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--dark);
        font-size: 0.9rem;
    }

    .filter-group select,
    .filter-group input {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #e2e8f0;
        border-radius: var(--radius);
        font-size: 0.95rem;
        transition: var(--transition);
    }

    .filter-group select:focus,
    .filter-group input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .action-bar {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .parent-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--gradient-warning);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
    }

    .parent-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .parent-details {
        display: flex;
        flex-direction: column;
    }

    .parent-name {
        font-weight: 600;
        color: var(--dark);
    }

    .parent-email {
        font-size: 0.85rem;
        color: var(--gray);
    }

    .pagination {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
        align-items: center;
        margin-top: 1.5rem;
    }

    .pagination a,
    .pagination span {
        padding: 0.5rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: var(--radius);
        text-decoration: none;
        color: var(--dark);
        transition: var(--transition);
    }

    .pagination a:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .pagination .active {
        background: var(--gradient-primary);
        color: white;
        border-color: transparent;
    }

    .stats-mini {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-mini {
        background: white;
        padding: 1.25rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        text-align: center;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }

    .stat-mini::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--gradient-warning);
    }

    .stat-mini:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .stat-mini h4 {
        margin: 0;
        font-size: 1.75rem;
        color: var(--warning);
    }

    .stat-mini p {
        margin: 0.25rem 0 0;
        color: var(--gray);
        font-size: 0.9rem;
    }

    .bulk-actions {
        background: white;
        padding: 1rem 1.5rem;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        margin-bottom: 1.5rem;
        display: none;
        align-items: center;
        gap: 1rem;
    }

    .bulk-actions.active {
        display: flex;
    }

    .checkbox-cell {
        width: 40px;
    }

    .btn-secondary {
        background: linear-gradient(135deg, #64748b 0%, #475569 100%);
        color: white;
    }

    .btn-export {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .detail-modal .modal-content {
        max-width: 700px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .detail-item.full-width {
        grid-column: 1 / -1;
    }

    .detail-label {
        font-size: 0.85rem;
        color: var(--gray);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 1rem;
        color: var(--dark);
        font-weight: 500;
    }

    .topbar-left {
        display: flex;
        align-items: center;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .children-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.375rem 0.75rem;
        border-radius: var(--radius);
        font-size: 0.8rem;
        font-weight: 600;
        background: #fef3c7;
        color: #92400e;
    }

    .children-badge i {
        font-size: 0.7rem;
    }

    @media (max-width: 768px) {
        .filter-bar {
            flex-direction: column;
        }

        .filter-group {
            width: 100%;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .stats-mini {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h3 class="sidebar-title">Admin Panel</h3>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="teachers.php" class="nav-link">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>Teachers</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="students.php" class="nav-link">
                    <i class="fas fa-user-graduate"></i>
                    <span>Students</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="parents.php" class="nav-link active">
                    <i class="fas fa-users"></i>
                    <span>Parents</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="classes.php" class="nav-link">
                    <i class="fas fa-school"></i>
                    <span>Classes</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="subjects.php" class="nav-link">
                    <i class="fas fa-book"></i>
                    <span>Subjects</span>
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
                <button class="sidebar-toggle"
                    style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--dark); margin-right: 1rem;">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>Manage Parents</h2>
            </div>
            <div class="topbar-right">
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <h4>
                            <?php echo htmlspecialchars($user['name']); ?>
                        </h4>
                        <p>
                            <?php echo ucfirst($user['role']); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <?php if (isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- Statistics -->
            <div class="stats-mini">
                <div class="stat-mini">
                    <h4>
                        <?php echo $stats['total']; ?>
                    </h4>
                    <p>Total Parents</p>
                </div>
                <div class="stat-mini">
                    <h4>
                        <?php echo $stats['active']; ?>
                    </h4>
                    <p>Active Parents</p>
                </div>
                <div class="stat-mini">
                    <h4>
                        <?php echo $stats['inactive']; ?>
                    </h4>
                    <p>Inactive Parents</p>
                </div>
                <div class="stat-mini">
                    <h4>
                        <?php echo $stats['with_children']; ?>
                    </h4>
                    <p>With Assigned Children</p>
                </div>
            </div>

            <!-- Filter Bar -->
            <form method="GET" class="filter-bar">
                <div class="filter-group">
                    <label>Search</label>
                    <input type="text" name="search" placeholder="Search by name, email, phone, or occupation..."
                        value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All Status</option>
                        <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active
                        </option>
                        <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive
                        </option>
                    </select>
                </div>
                <div class="filter-group" style="min-width: auto;">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        Filter
                    </button>
                </div>
            </form>

            <!-- Bulk Actions Bar -->
            <div class="bulk-actions" id="bulkActions">
                <span id="selectedCount">0 selected</span>
                <button type="button" class="btn btn-sm btn-danger" onclick="bulkDelete()">
                    <i class="fas fa-trash"></i>
                    Delete Selected
                </button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="clearSelection()">
                    <i class="fas fa-times"></i>
                    Clear Selection
                </button>
            </div>

            <!-- Parents Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users"></i>
                        All Parents (
                        <?php echo $total; ?>)
                    </h3>
                    <div class="action-bar">
                        <button class="btn btn-sm btn-export" onclick="exportToCSV()">
                            <i class="fas fa-file-export"></i>
                            Export CSV
                        </button>
                        <button class="btn btn-primary modal-trigger" data-target="#addParentModal">
                            <i class="fas fa-plus"></i>
                            Add Parent
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <form id="bulkForm" method="POST">
                            <input type="hidden" name="action" value="bulk_delete">
                            <table id="parentsTable">
                                <thead>
                                    <tr>
                                        <th class="checkbox-cell">
                                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                                        </th>
                                        <th>Parent</th>
                                        <th>Phone</th>
                                        <th>Occupation</th>
                                        <th>Children</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($parents)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No parents found</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($parents as $parent): ?>
                                            <tr>
                                                <td class="checkbox-cell">
                                                    <input type="checkbox" name="parent_ids[]" class="parent-checkbox"
                                                        value="<?php echo $parent['parent_id']; ?>"
                                                        onchange="updateBulkActions()">
                                                </td>
                                                <td>
                                                    <div class="parent-info">
                                                        <div class="parent-avatar">
                                                            <?php echo strtoupper(substr($parent['name'], 0, 1)); ?>
                                                        </div>
                                                        <div class="parent-details">
                                                            <span class="parent-name">
                                                                <?php echo htmlspecialchars($parent['name']); ?>
                                                            </span>
                                                            <span class="parent-email">
                                                                <?php echo htmlspecialchars($parent['email']); ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($parent['phone'] ?? 'N/A'); ?>
                                                </td>
                                                <td>
                                                    <?php echo htmlspecialchars($parent['occupation'] ?? 'N/A'); ?>
                                                </td>
                                                <td>
                                                    <?php if ($parent['children_count'] > 0): ?>
                                                        <span class="children-badge">
                                                            <i class="fas fa-child"></i>
                                                            <?php echo $parent['children_count']; ?>
                                                            <?php echo $parent['children_count'] == 1 ? 'Child' : 'Children'; ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge badge-warning">No Children</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-<?php echo $parent['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                        <?php echo ucfirst($parent['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="action-bar">
                                                        <button type="button" class="btn btn-sm btn-info btn-icon"
                                                            onclick="viewParent(<?php echo htmlspecialchars(json_encode($parent)); ?>)"
                                                            title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-primary btn-icon"
                                                            onclick="editParent(<?php echo htmlspecialchars(json_encode($parent)); ?>)"
                                                            title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <form method="POST" style="display: inline;"
                                                            onsubmit="return confirm('Toggle parent status?')">
                                                            <input type="hidden" name="action" value="toggle_status">
                                                            <input type="hidden" name="parent_id"
                                                                value="<?php echo $parent['parent_id']; ?>">
                                                            <button type="submit" class="btn btn-sm btn-warning btn-icon"
                                                                title="Toggle Status">
                                                                <i class="fas fa-toggle-on"></i>
                                                            </button>
                                                        </form>
                                                        <form method="POST" style="display: inline;"
                                                            onsubmit="return confirm('Are you sure you want to delete this parent?')">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="parent_id"
                                                                value="<?php echo $parent['parent_id']; ?>">
                                                            <button type="submit" class="btn btn-sm btn-danger btn-icon"
                                                                title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </form>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a
                                    href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status_filter; ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            <?php endif; ?>

                            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status_filter; ?>"
                                    class="<?php echo $i === $page ? 'active' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                                <a
                                    href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo $status_filter; ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Parent Modal -->
<div id="addParentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Add New Parent</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="add">

                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>

                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Occupation</label>
                    <input type="text" name="occupation" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Save Parent
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Parent Modal -->
<div id="editParentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Edit Parent</h3>
            <button class="modal-close">&times;</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="parent_id" id="edit_parent_id">

                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" id="edit_email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" id="edit_phone" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Occupation</label>
                    <input type="text" name="occupation" id="edit_occupation" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Address</label>
                    <textarea name="address" id="edit_address" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Parent
                </button>
            </div>
        </form>
    </div>
</div>

<!-- View Parent Modal -->
<div id="viewParentModal" class="modal detail-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Parent Details</h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Full Name</span>
                    <span class="detail-value" id="view_name"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value" id="view_email"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Phone</span>
                    <span class="detail-value" id="view_phone"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Occupation</span>
                    <span class="detail-value" id="view_occupation"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Assigned Children</span>
                    <span class="detail-value" id="view_children"></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value" id="view_status"></span>
                </div>
                <div class="detail-item full-width">
                    <span class="detail-label">Address</span>
                    <span class="detail-value" id="view_address"></span>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary modal-close">Close</button>
        </div>
    </div>
</div>

<script>
    // Modal functionality
    document.querySelectorAll('.modal-trigger').forEach(trigger => {
        trigger.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            document.querySelector(targetId).classList.add('active');
        });
    });

    document.querySelectorAll('.modal-close').forEach(closeBtn => {
        closeBtn.addEventListener('click', function () {
            this.closest('.modal').classList.remove('active');
        });
    });

    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function (e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });
    });

    // Edit parent function
    function editParent(parent) {
        document.getElementById('edit_parent_id').value = parent.parent_id;
        document.getElementById('edit_name').value = parent.name;
        document.getElementById('edit_email').value = parent.email;
        document.getElementById('edit_phone').value = parent.phone || '';
        document.getElementById('edit_occupation').value = parent.occupation || '';
        document.getElementById('edit_address').value = parent.address || '';
        document.getElementById('editParentModal').classList.add('active');
    }

    // View parent function
    function viewParent(parent) {
        document.getElementById('view_name').textContent = parent.name;
        document.getElementById('view_email').textContent = parent.email;
        document.getElementById('view_phone').textContent = parent.phone || 'N/A';
        document.getElementById('view_occupation').textContent = parent.occupation || 'N/A';
        document.getElementById('view_address').textContent = parent.address || 'N/A';
        document.getElementById('view_children').textContent = parent.children_count > 0 ?
            `${parent.children_count} ${parent.children_count == 1 ? 'Child' : 'Children'}` : 'No Children Assigned';
        document.getElementById('view_status').innerHTML =
            `<span class="badge badge-${parent.status === 'active' ? 'success' : 'danger'}">${parent.status.toUpperCase()}</span>`;
        document.getElementById('viewParentModal').classList.add('active');
    }

    // Bulk actions
    function toggleSelectAll(checkbox) {
        document.querySelectorAll('.parent-checkbox').forEach(cb => {
            cb.checked = checkbox.checked;
        });
        updateBulkActions();
    }

    function updateBulkActions() {
        const checkedBoxes = document.querySelectorAll('.parent-checkbox:checked');
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');

        if (checkedBoxes.length > 0) {
            bulkActions.classList.add('active');
            selectedCount.textContent = `${checkedBoxes.length} selected`;
        } else {
            bulkActions.classList.remove('active');
            document.getElementById('selectAll').checked = false;
        }
    }

    function clearSelection() {
        document.querySelectorAll('.parent-checkbox').forEach(cb => {
            cb.checked = false;
        });
        document.getElementById('selectAll').checked = false;
        updateBulkActions();
    }

    function bulkDelete() {
        if (confirm('Are you sure you want to delete selected parents?')) {
            document.getElementById('bulkForm').submit();
        }
    }

    // Export to CSV
    function exportToCSV() {
        const table = document.getElementById('parentsTable');
        let csv = [];
        const rows = table.querySelectorAll('tr');

        // Get headers (skip checkbox column)
        const headers = [];
        rows[0].querySelectorAll('th').forEach((th, index) => {
            if (index > 0 && index < rows[0].querySelectorAll('th').length - 1) {
                headers.push(th.textContent.trim());
            }
        });
        csv.push(headers.join(','));

        // Get data rows
        for (let i = 1; i < rows.length; i++) {
            const row = [];
            const cols = rows[i].querySelectorAll('td');

            if (cols.length > 1) {
                // Parent name and email
                const parentInfo = cols[1].querySelector('.parent-details');
                if (parentInfo) {
                    const name = parentInfo.querySelector('.parent-name').textContent.trim();
                    const email = parentInfo.querySelector('.parent-email').textContent.trim();
                    row.push(`"${name}"`);
                    row.push(`"${email}"`);
                }

                // Phone
                row.push(`"${cols[2].textContent.trim()}"`);

                // Occupation
                row.push(`"${cols[3].textContent.trim()}"`);

                // Children
                row.push(`"${cols[4].textContent.trim()}"`);

                // Status
                row.push(`"${cols[5].textContent.trim()}"`);

                csv.push(row.join(','));
            }
        }

        // Download CSV
        const csvContent = csv.join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `parents_${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    }

    // Sidebar toggle
    document.querySelector('.sidebar-toggle').addEventListener('click', function () {
        document.querySelector('.sidebar').classList.toggle('active');
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>

<?php include '../includes/footer.php'; ?>