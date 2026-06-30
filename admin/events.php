<?php
include '../includes/db_connect.php';

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle Delete
    if (isset($_POST['delete_id'])) {
        $delete_id = $_POST['delete_id'];
        $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        header("Location: events.php");
        exit;
    }

    // Handle Add/Edit
    $title = $_POST['title'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $address = $_POST['address'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $id = $_POST['id'];

    if ($id) {
        $stmt = $conn->prepare("UPDATE events SET title=?, date=?, time=?, address=?, location=?, description=? WHERE id=?");
        $stmt->bind_param("ssssssi", $title, $date, $time, $address, $location, $description, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO events (title, date, time, address, location, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $title, $date, $time, $address, $location, $description);
    }

    $stmt->execute();
    header("Location: events.php");
    exit;
}

// Fetch all events
$events = $conn->query("SELECT * FROM events ORDER BY date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #ffffff,rgb(172, 193, 238));
            font-family: 'Segoe UI', sans-serif;
        }

        h1, h4 {
            color: #0c1016;
        }

        .table thead th {
            background-color: #0c1016;
            color: white;
            border: none;
        }

        .table tbody tr:hover {
            background-color: #fcebea;
            transition: 0.3s;
        }

        .card-form {
            background: #fff;
            border: 2px solid #f5c6cb;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .table td, .table th {
            padding: 12px 16px;
            vertical-align: middle;
        }

        .btn-primary, .btn-success {
            background-color: #0c1016;
            border: none;
        }

        .btn-primary:hover, .btn-success:hover {
            background-color: #0c1016;
        }

        .btn-danger {
            background-color: #b02a37#b02a37;
            border: none;
        }

        .btn-danger:hover {
            background-color: #842029;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
            color: #000;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-secondary {
            background-color: #0c1016;
            color:rgb(255, 255, 255);
            border: none;
        }

        .btn-secondary:hover {
            background-color: #0c1016;
        }

        .table-responsive {
            border-radius: 12px;
            background: #fff;
            border: 1px solid #f5c6cb;
        }

        label {
            font-weight: 500;
            color: #0c1016;
        }

        input.form-control, textarea.form-control, select.form-select {
            border: 1px solid #f5c6cb;
        }

        input.form-control:focus, textarea.form-control:focus, select.form-select:focus {
            border-color: #0c1016;
            box-shadow: 0 0 0 0.2rem rgba(220,53,69,.25);
        }

        .btn {
            border-radius: 25px;
            margin-bottom: 5px;
            padding: 6px 16px;
            font-weight: 500;
        }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Event Management</h1>
            <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
        </div>

        <button class="btn btn-primary mb-3" onclick="showForm()">+ Add New Event</button>

        <div class="table-responsive p-3 shadow-sm mb-5">
            <table class="table table-bordered table-hover align-middle">
                <thead class="text-center">
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Address</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $events->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['date']) ?></td>
                            <td><?= htmlspecialchars($row['time']) ?></td>
                            <td><?= htmlspecialchars($row['address']) ?></td>
                            <td><?= htmlspecialchars($row['location']) ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning me-1" onclick='editEvent(<?= json_encode($row) ?>)'>Edit</button>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                    <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger"> Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Event Form -->
        <div id="event-form" class="card card-form p-4 d-none">
            <h4 class="mb-3">Add / Edit Event</h4>
            <form method="POST">
                <input type="hidden" name="id" id="event-id">
                <div class="mb-2">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" id="event-title" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Date</label>
                    <input type="date" class="form-control" name="date" id="event-date" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Time</label>
                    <input type="text" class="form-control" name="time" id="event-time">
                </div>
                <div class="mb-2">
                    <label class="form-label">Address</label>
                    <input type="text" class="form-control" name="address" id="event-address">
                </div>
                <div class="mb-2">
                    <label class="form-label">Location</label>
                    <input type="text" class="form-control" name="location" id="event-location">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" id="event-description"></textarea>
                </div>
                <button class="btn btn-success" type="submit">Save</button>
                <button class="btn btn-secondary" type="button" onclick="hideForm()">Cancel</button>
            </form>
        </div>
    </div>

<script>
    function showForm() {
        document.getElementById('event-form').classList.remove('d-none');
        document.querySelector('#event-form form').reset();
        document.getElementById('event-id').value = "";
    }

    function hideForm() {
        document.getElementById('event-form').classList.add('d-none');
    }

    function editEvent(data) {
        showForm();
        document.getElementById('event-id').value = data.id;
        document.getElementById('event-title').value = data.title;
        document.getElementById('event-date').value = data.date;
        document.getElementById('event-time').value = data.time;
        document.getElementById('event-address').value = data.address;
        document.getElementById('event-location').value = data.location;
        document.getElementById('event-description').value = data.description;
    }
</script>
</body>
</html>
