<?php
include '../includes/db_connect.php';

// Handle Add/Edit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    $content = $_POST['content'];
    $avatar_url = $_POST['avatar_url'];

    if ($id) {
        $stmt = $conn->prepare("UPDATE testimonials SET name=?, role=?, content=?, avatar_url=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $role, $content, $avatar_url, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO testimonials (name, role, content, avatar_url) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $role, $content, $avatar_url);
    }

    $stmt->execute();
    header("Location: testimonials.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM testimonials WHERE id=$id");
    header("Location: testimonials.php");
    exit;
}

// Fetch testimonials
$testimonials = $conn->query("SELECT * FROM testimonials ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Testimonials Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #ffffff, #f8d7da);
            font-family: 'Segoe UI', sans-serif;
        }

        h2 {
            color: #b02a37;
        }

        .testimonial-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: 2px solid #f5c6cb;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .testimonial-card:hover {
            transform: scale(1.02);
        }

        .avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #dc3545;
        }

        .form-section {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: 2px solid #f5c6cb;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        .btn {
            border-radius: 25px;
            font-weight: 500;
        }

        .btn-primary, .btn-success {
            background-color: #dc3545;
            border: none;
        }

        .btn-primary:hover, .btn-success:hover {
            background-color: #c82333;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #000;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-danger {
            background-color: #b02a37;
            border: none;
        }

        .btn-danger:hover {
            background-color: #842029;
        }

        .btn-outline-primary {
            border-color: #dc3545;
            color: #dc3545;
        }

        .btn-outline-primary:hover {
            background-color: #dc3545;
            color: white;
        }

        label {
            font-weight: 500;
            color: #b02a37;
        }

        input.form-control, textarea.form-control {
            border: 1px solid #f5c6cb;
        }

        input.form-control:focus, textarea.form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
    </style>
</head>
<body class="p-4">
<div class="container">

    <!-- Navigation -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>❤️ Manage Testimonials</h2>
        <a href="dashboard.php" class="btn btn-outline-primary">← Back to Dashboard</a>
    </div>

    <!-- Add Testimonial Button -->
    <button class="btn btn-primary mb-3" onclick="showForm()">➕ Add Testimonial</button>

    <!-- Testimonials Display -->
    <div class="row g-4">
        <?php while ($row = $testimonials->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?= htmlspecialchars($row['avatar_url']) ?>" class="avatar me-3" alt="Avatar">
                        <div>
                            <h6 class="mb-0"><?= htmlspecialchars($row['name']) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($row['role']) ?></small>
                        </div>
                    </div>
                    <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
                    <div class="d-flex justify-content-between mt-3">
                        <button class="btn btn-sm btn-warning"
                            onclick='editTestimonial(
                                <?= json_encode([
                                    "id" => $row["id"],
                                    "name" => $row["name"],
                                    "role" => $row["role"],
                                    "content" => $row["content"],
                                    "avatar_url" => $row["avatar_url"]
                                ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>✏️ Edit</button>
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this testimonial?')">🗑️ Delete</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Testimonial Form -->
    <div id="testimonial-form" class="form-section mt-5 d-none">
        <h5 class="mb-3">Add / Edit Testimonial</h5>
        <form method="POST">
            <input type="hidden" name="id" id="testimonial-id">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" name="name" id="testimonial-name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <input type="text" class="form-control" name="role" id="testimonial-role" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea class="form-control" name="content" id="testimonial-content" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Avatar Image URL</label>
                <input type="text" class="form-control" name="avatar_url" id="testimonial-avatar" required>
            </div>
            <div class="d-flex justify-content-between">
                <button class="btn btn-success" type="submit">💾 Save</button>
                <button class="btn btn-secondary" type="button" onclick="hideForm()"> Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showForm() {
        document.getElementById('testimonial-form').classList.remove('d-none');
        document.querySelector('#testimonial-form form').reset();
        document.getElementById('testimonial-id').value = '';
    }

    function hideForm() {
        document.getElementById('testimonial-form').classList.add('d-none');
    }

    function editTestimonial(data) {
        showForm();
        document.getElementById('testimonial-id').value = data.id;
        document.getElementById('testimonial-name').value = data.name;
        document.getElementById('testimonial-role').value = data.role;
        document.getElementById('testimonial-content').value = data.content;
        document.getElementById('testimonial-avatar').value = data.avatar_url;
    }
</script>
</body>
</html>

