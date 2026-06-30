<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
require_once '../includes/db_connect.php';
require_once '../includes/config.php';

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: appointments.php?deleted=1");
    exit();
}

// Handle approve/reject
if (isset($_GET['action']) && in_array($_GET['action'], ['approve', 'reject']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $status = $_GET['action'] === 'approve' ? 'approved' : 'rejected';
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    header("Location: appointments.php?status_updated=1");
    exit();
}

// Pagination and search
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$where_clause = '';
$params = [];
$types = '';

if (!empty($search)) {
    $where_clause = "WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ? OR blood_type LIKE ?";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param, $search_param,$search_param];
    $types = "sssss";
}

$count_sql = "SELECT COUNT(*) as total FROM appointments $where_clause";
$total_appointments = 0;

if (!empty($params)) {
    $stmt = $conn->prepare($count_sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $total_appointments = $row['total'];
    }
} else {
    $result = $conn->query($count_sql);
    if ($row = $result->fetch_assoc()) {
        $total_appointments = $row['total'];
    }
}

$total_pages = ceil($total_appointments / $limit);
$sql = "SELECT * FROM appointments $where_clause ORDER BY created_at DESC LIMIT ? OFFSET ?";
$appointments = [];

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $all_params = array_merge($params, [$limit, $offset]);
    $all_types = $types . "ii";
    $stmt->bind_param($all_types, ...$all_params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
}

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .status-badge {
            padding: 0.35rem 0.6rem;
            border-radius: 0.4rem;
            font-size: 0.85rem;
        }
        .status-approved { background-color: #28a745; color: white; }
        .status-rejected { background-color: #dc3545; color: white; }
        .status-pending { background-color: #ffc107; color: black; }
        .action-btn {
            padding: 0.3rem 0.6rem;
            font-size: 0.85rem;
            border: none;
            border-radius: 0.25rem;
        }
        .btn-approve { background-color: #198754; color: white; }
        .btn-reject { background-color: #dc3545; color: white; }
        .btn-delete { background-color: #6c757d; color: white; }
        .table-responsive { margin-top: 20px; }
        .pagination a.active {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="text-danger">Manage Appointments</h2>
            <a href="dashboard.php" class="btn btn-outline-primary">Back to Dashboard</a>
        </div>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert alert-success">Appointment deleted successfully.</div>
        <?php elseif (isset($_GET['status_updated'])): ?>
            <div class="alert alert-success">Appointment status updated successfully.</div>
        <?php endif; ?>

        <form method="GET" class="mb-3 d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Search by name, email, phone..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if (!empty($search)): ?>
                <a href="appointments.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>

        <?php if (count($appointments) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Name</th><th>Email</th><th>Phone</th>
                        <th>Blood Type</th><th>Date</th><th>Time</th>
                        <th>Status</th><th>Created</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><?php echo $appointment['first_name'] . ' ' . $appointment['last_name']; ?></td>
                            <td><?php echo $appointment['email']; ?></td>
                            <td><?php echo $appointment['phone']; ?></td>
                            <td><?php echo $appointment['blood_type'] ?: 'Unknown'; ?></td>
                            <td><?php echo $appointment['date']; ?></td>
                            <td><?php echo $appointment['time']; ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $appointment['status']; ?>">
                                    <?php echo ucfirst($appointment['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($appointment['created_at'])); ?></td>
                            <td>
                                <?php if($appointment['status'] === 'pending'): ?>
                                    <a href="appointments.php?action=approve&id=<?php echo $appointment['id']; ?>" class="action-btn btn-approve" onclick="return confirm('Approve this appointment?')">Approve</a>
                                    <a href="appointments.php?action=reject&id=<?php echo $appointment['id']; ?>" class="action-btn btn-reject" onclick="return confirm('Reject this appointment?')">Reject</a>
                                <?php endif; ?>
                                <a href="appointments.php?action=delete&id=<?php echo $appointment['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Delete this appointment?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Previous</a></li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($page < $total_pages): ?>
                        <li class="page-item"><a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Next</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>

        <?php else: ?>
            <p class="text-center mt-4">No appointments found.</p>
        <?php endif; ?>
    </div>

    <footer class="text-center py-4 border-top">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> LifeFlow Blood Bank. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
