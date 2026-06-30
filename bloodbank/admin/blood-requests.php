<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../includes/db_connect.php';

// Handle Add
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isset($_POST['action'])) {
    $stmt = $conn->prepare("INSERT INTO blood_requests (name, relation, email, phone, blood_type, units, hospital_name, needed_by_date, medical_reason, doctor_info, verify, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param(
        "sssssissssi",
        $_POST['name'],
        $_POST['relation'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['blood_type'],
        $_POST['units'],
        $_POST['hospital_name'],
        $_POST['needed_by_date'],
        $_POST['medical_reason'],
        $_POST['doctor_info'],
        $_POST['verify']
    );
    
    if (!$stmt->execute()) {
        die("Insert failed: " . $stmt->error);
    }
    $stmt->close();
    header("Location: blood-requests.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM blood_requests WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: blood-requests.php");
    exit;
}

// Handle Approve/Reject
if (isset($_POST['action']) && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("SELECT * FROM blood_requests WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows !== 1) {
        die("Invalid request ID");
    }
    $request = $result->fetch_assoc();
    $stmt->close();

    $to = $request['email'];
    $headers = "From: no-reply@yourdomain.com\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    if ($_POST['action'] === 'approve') {
        $stmt = $conn->prepare("UPDATE blood_requests SET status = 'approved' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $subject = "Your Blood Request Has Been Approved";
        $message = "
            <html>
            <head>
              <title>Blood Request Approved</title>
            </head>
            <body style='font-family: Arial, sans-serif; color: #333;'>
              <div style='max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                <h2 style='color: #b30000;'>LifeFlow Blood Bank</h2>
                <p>Dear " . htmlspecialchars($request['name']) . ",</p>
                <p>Your blood request for <strong>" . htmlspecialchars($request['blood_type']) . "</strong> (" . intval($request['units']) . " units) has been <strong>approved</strong>.</p>
                <p>We will contact you soon with further details. Thank you for using our service.</p>
                <p>Best regards,<br>LifeFlow Blood Bank Team</p>
                <hr>
                <p style='font-size: 12px; color: #777;'>This is an automated message. Please do not reply to this email.</p>
              </div>
            </body>
            </html>
        ";
    } elseif ($_POST['action'] === 'reject') {
        $stmt = $conn->prepare("UPDATE blood_requests SET status = 'rejected' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $subject = "Your Blood Request Has Been Rejected";
        $message = "
            <html>
            <head>
              <title>Blood Request Rejected</title>
            </head>
            <body style='font-family: Arial, sans-serif; color: #333;'>
              <div style='max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                <p>Dear " . htmlspecialchars($request['name']) . ",</p>
                <p>We regret to inform you that your blood request for <strong>" . htmlspecialchars($request['blood_type']) . "</strong> (" . intval($request['units']) . " units) has been <strong>rejected</strong>.</p>
                <p>If you have questions, please contact us.</p>
                <p>Best regards,<br>LifeFlow Blood Bank Team</p>
                <hr>
                <p style='font-size: 12px; color: #777;'>This is an automated message. Please do not reply to this email.</p>
              </div>
            </body>
            </html>
        ";
    }

    mail($to, $subject, $message, $headers);
    header("Location: blood-requests.php");
    exit;
}

$requests = $conn->query("SELECT * FROM blood_requests ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Blood Requests Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
    body {
        background-color: #fff0f0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
        padding: 2rem 1rem;
    }
    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    h2.text-danger {
        font-weight: 700;
        font-size: 1.8rem;
    }
    .btn-outline-primary {
        border-radius: 30px;
        border-color: #dc3545;
        color: #dc3545;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-outline-primary:hover {
        background-color: #dc3545;
        color: #fff;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.5);
    }
    .form-container {
        background: #fff;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 8px 20px rgba(220, 53, 69, 0.12);
        max-width: 700px;
        margin: 0 auto 3rem;
        transition: all 0.3s ease;
    }
    .form-container h5 {
        color: #dc3545;
        font-weight: 700;
        margin-bottom: 1.5rem;
        text-align: center;
    }
    .form-control,
    .form-select {
        border-radius: 0.5rem;
        border: 1.5px solid #dc3545;
        transition: border-color 0.3s ease;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: #bb2d3b;
        box-shadow: 0 0 5px rgba(187, 45, 59, 0.6);
        outline: none;
    }
    .btn-success {
        background-color: #dc3545;
        border: none;
        border-radius: 30px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    .btn-success:hover {
        background-color: #bb2d3b;
    }
    .btn-secondary {
        border-radius: 30px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    .btn-secondary:hover {
        background-color: #f0f0f0;
    }
    .card-custom {
        background: #fff;
        border-left: 6px solid #dc3545;
        border-radius: 1rem;
        padding: 1.5rem 2rem;
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .card-custom:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 30px rgba(220, 53, 69, 0.25);
    }
    .card-custom h5 {
        color: #dc3545;
        font-weight: 700;
        margin-bottom: 0.75rem;
    }
    .card-custom p {
        margin-bottom: 0.35rem;
        font-size: 0.9rem;
        color: #333;
    }
    .badge {
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.3em 0.6em;
        border-radius: 1rem;
        user-select: none;
    }
    .badge-verified {
        background-color: #28a745;
        color: #fff;
    }
    .badge-unverified {
        background-color: #ffc107;
        color: #212529;
    }
    .badge-status-pending {
        background-color: #ffc107;
        color: #212529;
    }
    .badge-status-approved {
        background-color: #28a745;
        color: #fff;
    }
    .badge-status-rejected {
        background-color: #dc3545;
        color: #fff;
    }
    .btn-sm {
        border-radius: 30px;
        font-weight: 600;
        padding: 0.25rem 0.9rem;
        box-shadow: none !important;
    }
    .btn-sm.btn-success {
        background-color: #28a745;
        border: none;
        transition: background-color 0.3s ease;
    }
    .btn-sm.btn-success:hover {
        background-color: #1e7e34;
    }
    .btn-sm.btn-danger {
        background-color: #dc3545;
        border: none;
        transition: background-color 0.3s ease;
    }
    .btn-sm.btn-danger:hover {
        background-color: #a71d2a;
    }
    .btn-outline-danger {
        border-radius: 30px;
        border: 1.5px solid #dc3545;
        color: #dc3545;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-outline-danger:hover {
        background-color: #dc3545;
        color: #fff;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.5);
    }
</style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h2>🔥 Blood Requests</h2>
        <div>
            <button id="showFormBtn" class="btn btn-primary">Add New Request</button>
            <a href="dashboard.php" class="btn btn-primary">← Back to Dashboard</a>
        </div>
    </div>

    <!-- Add Request Form (Hidden by default) -->
    <div id="requestForm" class="form-container" style="display:none;">
        <h5>Add New Blood Request</h5>
        <form method="POST" action="blood-requests.php" novalidate>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control" required />
                </div>
                <div class="col-md-6">
                    <label for="relation" class="form-label">Relation with Patient <span class="text-danger">*</span></label>
                    <input type="text" name="relation" id="relation" class="form-control" required />
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control" required />
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="tel" name="phone" id="phone" class="form-control" required pattern="[0-9+()-\s]{7,15}" />
                </div>
                <div class="col-md-4">
                    <label for="blood_type" class="form-label">Blood Type <span class="text-danger">*</span></label>
                    <select name="blood_type" id="blood_type" class="form-select" required>
                        <option value="" disabled selected>Select blood type</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="units" class="form-label">Units Needed <span class="text-danger">*</span></label>
                    <input type="number" name="units" id="units" class="form-control" min="1" max="100" required />
                </div>
                <div class="col-md-4">
                    <label for="hospital_name" class="form-label">Hospital Name <span class="text-danger">*</span></label>
                    <input type="text" name="hospital_name" id="hospital_name" class="form-control" required />
                </div>
                <div class="col-md-6">
                    <label for="needed_by_date" class="form-label">Needed By Date <span class="text-danger">*</span></label>
                    <input type="date" name="needed_by_date" id="needed_by_date" class="form-control" required />
                </div>
                <div class="col-md-6">
                    <label for="medical_reason" class="form-label">Medical Reason <span class="text-danger">*</span></label>
                    <input type="text" name="medical_reason" id="medical_reason" class="form-control" required />
                </div>
                <div class="col-md-6">
                    <label for="doctor_info" class="form-label">Doctor Info <span class="text-danger">*</span></label>
                    <input type="text" name="doctor_info" id="doctor_info" class="form-control" required />
                </div>
                <div class="col-md-6">
                    <label for="verify" class="form-label">Verification <span class="text-danger">*</span></label>
                    <select name="verify" id="verify" class="form-select" required>
                        <option value="" disabled selected>Select verification</option>
                        <option value="1">Verified</option>
                        <option value="0">Unverified</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-success">Submit Request</button>
                <button type="button" id="cancelFormBtn" class="btn btn-secondary">Cancel</button>
            </div>
        </form>
    </div>

    <!-- Requests Grid -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php while ($row = $requests->fetch_assoc()): ?>
            <div class="col">
                <div class="card card-custom">
                    <h5><?= htmlspecialchars($row['name']) ?></h5>
                    <p><strong>Relation:</strong> <?= htmlspecialchars($row['relation']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
                    <p><strong>Blood Type:</strong> <?= htmlspecialchars($row['blood_type']) ?></p>
                    <p><strong>Units Needed:</strong> <?= intval($row['units']) ?></p>
                    <p><strong>Hospital:</strong> <?= htmlspecialchars($row['hospital_name']) ?></p>
                    <p><strong>Needed By:</strong> <?= htmlspecialchars($row['needed_by_date']) ?></p>
                    <p><strong>Reason:</strong> <?= htmlspecialchars($row['medical_reason']) ?></p>
                    <p><strong>Doctor Info:</strong> <?= htmlspecialchars($row['doctor_info']) ?></p>
                    <p>
                        <strong>Verification:</strong>
                        <?php if ($row['verify'] === '1'): ?>
                            <span class="badge badge-verified">Verified</span>
                        <?php else: ?>
                            <span class="badge badge-unverified">Unverified</span>
                        <?php endif; ?>
                    </p>
                    <p>
                        <strong>Status:</strong>
                        <?php if ($row['status'] === 'pending'): ?>
                            <span class="badge badge-status-pending">Pending</span>
                        <?php elseif ($row['status'] === 'approved'): ?>
                            <span class="badge badge-status-approved">Approved</span>
                        <?php else: ?>
                            <span class="badge badge-status-rejected">Rejected</span>
                        <?php endif; ?>
                    </p>

                    <form method="POST" action="blood-requests.php" class="d-flex justify-content-between mt-3 gap-2">
                        <input type="hidden" name="id" value="<?= intval($row['id']) ?>" />
                        <?php if ($row['status'] === 'pending'): ?>
                            <button type="submit" name="action" value="approve" class="btn btn-sm btn-success" title="Approve Request">Approve</button>
                            <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger" title="Reject Request">Reject</button>
                        <?php endif; ?>
                        <a href="?delete=<?= intval($row['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this request?');" title="Delete Request">Delete</a>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
    const showFormBtn = document.getElementById('showFormBtn');
    const cancelFormBtn = document.getElementById('cancelFormBtn');
    const formContainer = document.getElementById('requestForm');

    showFormBtn.addEventListener('click', () => {
        formContainer.style.display = 'block';
        showFormBtn.style.display = 'none';
        window.scrollTo({ top: formContainer.offsetTop - 20, behavior: 'smooth' });
    });

    cancelFormBtn.addEventListener('click', () => {
        formContainer.style.display = 'none';
        showFormBtn.style.display = 'inline-block';
    });
</script>

</body>
</html>