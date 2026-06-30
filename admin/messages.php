<?php
include '../includes/db_connect.php';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
}

// Fetch messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Contact Messages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 20px;
        }
        h1 {
            font-size: 2rem;
            font-weight: 600;
            color: #d9534f; /* Red color */
        }
        .btn-outline-danger {
            border-radius: 30px;
            transition: 0.3s;
        }
        .btn-outline-danger:hover {
            background-color: #d9534f;
            color: white;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .modal-body p {
            font-size: 1rem;
            margin: 10px 0;
        }
        .modal-header {
            background-color: #d9534f; /* Red color */
            color: white;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }
        .btn-danger {
            background-color: #d9534f;
            border-color: #d9534f;
        }
        .btn-danger:hover {
            background-color: #c9302c;
            border-color: #c9302c;
        }
        .btn-info {
            background-color: #5bc0de;
            border-color: #5bc0de;
        }
        .btn-info:hover {
            background-color: #31b0d5;
            border-color: #31b0d5;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- DASHBOARD NAVIGATION -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Manage Contact Messages</h1>
            <a href="dashboard.php" class="btn btn-outline-danger fw-semibold shadow-sm">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Contact Messages Table -->
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['subject']) ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick='viewMessage(<?= json_encode($row) ?>)'>View</button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this message?')">
                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- View Modal -->
        <div class="modal fade" id="viewModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Message</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Name:</strong> <span id="msg-name"></span></p>
                        <p><strong>Email:</strong> <span id="msg-email"></span></p>
                        <p><strong>Phone:</strong> <span id="msg-phone"></span></p>
                        <p><strong>Subject:</strong> <span id="msg-subject"></span></p>
                        <p><strong>Message:</strong></p>
                        <p id="msg-message"></p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewMessage(data) {
            document.getElementById('msg-name').textContent = data.name;
            document.getElementById('msg-email').textContent = data.email;
            document.getElementById('msg-phone').textContent = data.phone;
            document.getElementById('msg-subject').textContent = data.subject;
            document.getElementById('msg-message').textContent = data.message;

            const modal = new bootstrap.Modal(document.getElementById('viewModal'));
            modal.show();
        }
    </script>
</body>
</html>
