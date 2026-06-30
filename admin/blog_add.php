<?php
include '../includes/db_connect.php';

$success = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']);
    $date = $_POST['date'];
    $excerpt = trim($_POST['excerpt']);
    $content = trim($_POST['content']);
    $image_url = trim($_POST['image_url']);

    if ($title && $slug && $date && $excerpt && $content && $image_url) {
        $stmt = $conn->prepare("INSERT INTO blog_posts (title, slug, date, excerpt, content, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $title, $slug, $date, $excerpt, $content, $image_url);
        if ($stmt->execute()) {
            $success = "✅ Blog post added successfully!";
        } else {
            $error = "❌ Failed to add blog post. Try again.";
        }
        $stmt->close();
    } else {
        $error = "⚠️ Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Blog Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f2f6fa, #e9eef4);
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            max-width: 800px;
        }
        .form-section {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px 40px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            margin-top: 30px;
        }
        h2 {
            font-weight: 600;
            color: #2b6777;
        }
        label {
            font-weight: 500;
            color: #495057;
        }
        .btn-success {
            background-color: #2b6777;
            border-color: #2b6777;
        }
        .btn-success:hover {
            background-color: #225263;
        }
        .alert {
            border-radius: 10px;
        }
        textarea.form-control {
            resize: vertical;
        }
    </style>
</head>
<body class="p-4">
<div class="container">
    <h2 class="mb-4">📝 Add New Blog Post</h2>

    <?php if ($success): ?>
        <div class="alert alert-success shadow-sm"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger shadow-sm"><?= $error ?></div>
    <?php endif; ?>

    <div class="form-section">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">📌 Title</label>
                <input type="text" class="form-control" name="title" required>
            </div>
            <div class="mb-3">
                <label class="form-label">🔗 Slug (URL-Friendly)</label>
                <input type="text" class="form-control" name="slug" required>
            </div>
            <div class="mb-3">
                <label class="form-label">📅 Date</label>
                <input type="date" class="form-control" name="date" required>
            </div>
            <div class="mb-3">
                <label class="form-label">🗒️ Excerpt</label>
                <textarea class="form-control" name="excerpt" rows="2" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">🧾 Full Content</label>
                <textarea class="form-control" name="content" rows="6" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">🖼️ Image URL</label>
                <input type="text" class="form-control" name="image_url" required>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-success px-4">💾 Save</button>
                <a href="blog.php" class="btn btn-outline-secondary">← Back</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>

