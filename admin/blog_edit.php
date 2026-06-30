<?php
include '../includes/db_connect.php';

if (!isset($_GET['id'])) {
    die("Blog post ID not provided.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
    die("Blog post not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $slug = $_POST['slug'];
    $content = $_POST['content'];
    $image_url = $_POST['image_url'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("UPDATE blog_posts SET title=?, slug=?, content=?, image_url=?, date=? WHERE id=?");
    $stmt->bind_param("sssssi", $title, $slug, $content, $image_url, $date, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: blog.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff;
            color: #d9534f;
            font-family: 'Segoe UI', sans-serif;
        }
        .form-container {
            max-width: 700px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #d9534f;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 0 10px rgba(217, 83, 79, 0.15);
        }
        .btn-primary {
            background-color: #d9534f;
            border: none;
        }
        .btn-primary:hover {
            background-color: #c9302c;
        }
        .form-label {
            font-weight: 600;
        }
    </style>
</head>
<body class="p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Blog Post</h2>
        <a href="blog.php" class="btn btn-outline-secondary">← Back</a>
    </div>

    <div class="form-container">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($post['title']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" required value="<?= htmlspecialchars($post['slug']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Image URL</label>
                <input type="text" name="image_url" class="form-control" value="<?= htmlspecialchars($post['image_url']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" required value="<?= htmlspecialchars($post['date']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content" rows="6" class="form-control" required><?= htmlspecialchars($post['content']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">💾 Save Changes</button>
        </form>
    </div>
</div>
</body>
</html>



