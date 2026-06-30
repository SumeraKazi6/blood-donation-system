<?php
include '../includes/db_connect.php';

// Handle form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'] ?? null;
    $question = $_POST['question'];
    $answer = $_POST['answer'];
    $order = $_POST['order'];

    if ($id) {
        $stmt = $conn->prepare("UPDATE faqs SET question=?, answer=?, `order`=? WHERE id=?");
        $stmt->bind_param("ssii", $question, $answer, $order, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO faqs (question, answer, `order`) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $question, $answer, $order);
    }
    $stmt->execute();
    header("Location: faqs.php");
    exit;
}

// Delete
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM faqs WHERE id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: faqs.php");
    exit;
}

// Fetch FAQs
$faqs = $conn->query("SELECT * FROM faqs ORDER BY `order` ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage FAQs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fff5f5;
            font-family: 'Inter', sans-serif;
        }

        .container {
            margin-top: 20px;
        }

        .page-header {
            background: linear-gradient(90deg, #d32f2f, #ff6f6f);
            color: white;
            border-radius: 12px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card-hover {
            transition: all 0.2s ease-in-out;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
        }

        .card-title {
            font-weight: 600;
            color: #d32f2f;
        }

        .card-text {
            color: #444;
        }

        .btn-primary {
            background-color: #d32f2f;
            border-color: #d32f2f;
        }

        .modal-header {
            background-color: #d32f2f;
            color: white;
        }

        .btn {
            border-radius: 8px;
        }

        .btn-warning, .btn-danger {
            padding: 4px 10px;
            font-size: 0.9rem;
        }

        .btn-primary:hover {
            background-color: #c62828;
        }

        .btn-outline-primary {
            border-radius: 30px;
            transition: 0.3s;
        }

        .btn-outline-primary:hover {
            background-color: #d32f2f;
            color: white;
        }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <!-- DASHBOARD NAVIGATION -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-danger">📘 FAQ Management</h2>
            <a href="dashboard.php" class="btn btn-outline-primary fw-semibold shadow-sm">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Add FAQ Button -->
        <div class="mb-4">
            <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#faqModal" onclick="resetForm()">➕ Add FAQ</button>
        </div>

        <!-- FAQ List -->
        <div class="row g-3">
            <?php while ($row = $faqs->fetch_assoc()): ?>
                <div class="col-md-6">
                    <div class="card card-hover p-3 shadow-sm bg-white rounded">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="card-title mb-2"><?= htmlspecialchars($row['order']) ?>. <?= htmlspecialchars($row['question']) ?></h5>
                            <div>
                                <button class="btn btn-sm btn-warning" onclick='editFAQ(<?= json_encode($row) ?>)' title="Edit">✏️</button>
                                <a href="faqs.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this FAQ?')" class="btn btn-sm btn-danger" title="Delete">🗑️</a>
                            </div>
                        </div>
                        <p class="card-text"><?= htmlspecialchars($row['answer']) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="faqModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">FAQ Form</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body bg-light">
                    <input type="hidden" name="id" id="faq-id">
                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" class="form-control" name="order" id="faq-order" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Question</label>
                        <input type="text" class="form-control" name="question" id="faq-question" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Answer</label>
                        <textarea class="form-control" name="answer" id="faq-answer" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">💾 Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function resetForm() {
            document.getElementById('faq-id').value = "";
            document.getElementById('faq-order').value = "";
            document.getElementById('faq-question').value = "";
            document.getElementById('faq-answer').value = "";
        }

        function editFAQ(data) {
            const modal = new bootstrap.Modal(document.getElementById('faqModal'));
            modal.show();
            document.getElementById('faq-id').value = data.id;
            document.getElementById('faq-order').value = data.order;
            document.getElementById('faq-question').value = data.question;
            document.getElementById('faq-answer').value = data.answer;
        }
    </script>
</body>
</html>
