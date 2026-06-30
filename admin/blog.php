<?php
include '../includes/db_connect.php';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $stmt = $conn->prepare("DELETE FROM blog_posts WHERE id = ?");
    $stmt->bind_param("i", $_POST['delete_id']);
    $stmt->execute();
    $stmt->close();
}

// Fetch blog posts
$result = $conn->query("SELECT * FROM blog_posts ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Blog Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff5f5;
            font-family: 'Segoe UI', sans-serif;
        }

        h2 {
            color: #d32f2f;
            font-weight: 700;
        }

        .blog-card {
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(211, 47, 47, 0.15);
            overflow: hidden;
            border: 1px solid #f8d7da;
            transition: transform 0.2s ease;
        }

        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(211, 47, 47, 0.25);
        }

        .blog-image {
            height: 180px;
            object-fit: cover;
            width: 100%;
            border-bottom: 2px solid #f8d7da;
        }

        .blog-body {
            padding: 16px;
        }

        .blog-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #b71c1c;
        }

        .blog-date {
            font-size: 0.9rem;
            color: #c62828;
        }

        .blog-excerpt {
            margin-top: 10px;
            font-size: 0.95rem;
            color: #5c0000;
        }

        .btn-danger {
            background-color: #d32f2f;
            border: none;
            border-radius: 20px;
        }

        .btn-danger:hover {
            background-color: #b71c1c;
        }

        .btn-primary {
            background-color: #ffffff;
            color: #d32f2f;
            border: 2px solid #d32f2f;
            border-radius: 20px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #d32f2f;
            color: #ffffff;
        }

        .btn-edit {
            background-color: #ffc107;
            color: #fff;
            border-radius: 20px;
        }

        .btn-edit:hover {
            background-color: #e0a800;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="p-4">
<div class="container">

    <!-- Top bar with page title and dashboard link -->
    <div class="top-bar">
        <h2>🔥 Manage Blog Posts</h2>
        <a href="dashboard.php" class="btn btn-primary">← Back to Dashboard</a>
    </div>

    <!-- Add button -->
    <div class="mb-4">
        <a href="blog_add.php" class="btn btn-danger">➕ Add New Blog Post</a>
    </div>

    <!-- Blog post cards -->
    <div class="row g-4">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="blog-card">
                    <img src="<?= htmlspecialchars($row['image_url']) ?>" class="blog-image" alt="Blog Image">
                    <div class="blog-body">
                        <div class="blog-title"><?= htmlspecialchars($row['title']) ?></div>
                        <div class="blog-date"><?= htmlspecialchars($row['date']) ?></div>
                        <div class="blog-excerpt"><?= htmlspecialchars($row['excerpt']) ?></div>
                        <form method="POST" class="mt-3 d-flex justify-content-between align-items-center" onsubmit="return confirm('Are you sure you want to delete this blog post?')">
                            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                            <div class="d-flex gap-2">
                                <a href="blog_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-edit">✏️ Edit</a>
                                <button type="submit" class="btn btn-sm btn-danger">🗑 Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>
