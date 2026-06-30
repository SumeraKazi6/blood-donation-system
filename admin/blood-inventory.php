<?php
// Start the session
session_start();

// Check if not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Include database connection
require_once '../includes/db_connect.php';
require_once '../includes/config.php';

// Handle form submissions
$message = '';
$error = '';

// Update blood type status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_blood_type'])) {
    $id = (int) $_POST['id'];
    $status = clean_input($_POST['status']);
    $needed = isset($_POST['needed']) ? 1 : 0;
    $urgently_needed = isset($_POST['urgently_needed']) ? 1 : 0;
    
    $sql = "UPDATE blood_types SET status = ?, needed = ?, urgently_needed = ?, updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siii", $status, $needed, $urgently_needed, $id);
    
    if ($stmt->execute()) {
        $message = "Blood type status updated successfully.";
    } else {
        $error = "Error updating blood type: " . $conn->error;
    }
    
    $stmt->close();
}

// Get blood inventory
$blood_inventory = [];
$sql = "SELECT * FROM blood_types ORDER BY type";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $blood_inventory[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blood Inventory - LifeFlow Blood Bank</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body {
            background-color: #f9fafb;
        }
        .admin-header {
            background-color: var(--primary);
            color: white;
            padding: 1rem 0;
        }
        .admin-header h1 {
            margin-bottom: 0;
        }
        .admin-container {
            padding: 2rem 0;
        }
        .admin-panel {
            display: flex;
            margin-top: 2rem;
        }
        .sidebar {
            width: 250px;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-right: 2rem;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar li {
            margin-bottom: 0.5rem;
        }
        .sidebar a {
            display: block;
            padding: 0.75rem;
            border-radius: 0.375rem;
            color: var(--gray-800);
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: var(--gray-100);
            color: var(--primary);
        }
        .sidebar a.active {
            background-color: var(--primary);
            color: white;
        }
        .sidebar i {
            margin-right: 0.5rem;
        }
        .main-content {
            flex: 1;
        }
        .admin-card {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        .admin-card-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }
        .admin-card-header h2 {
            margin-bottom: 0;
        }
        .admin-card-body {
            padding: 1.5rem;
        }
        .blood-inventory-form {
            max-width: 400px;
            margin: 0 auto;
        }
        .blood-type-card {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .blood-type-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .blood-type {
            font-size: 2rem;
            font-weight: 700;
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-weight: 500;
        }
        .update-timestamp {
            font-size: 0.875rem;
            color: var(--gray-600);
            margin-bottom: 1rem;
        }
        .checkbox-group {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        @media (max-width: 768px) {
            .admin-panel {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                margin-right: 0;
                margin-bottom: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Manage Blood Inventory</h1>
                <div>
                    <span class="mr-4">Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                </div>
            </div>
        </div>
    </header>
    
    <div class="admin-container">
        <div class="container">
            <!-- Admin Panel -->
            <div class="admin-panel">
                <!-- Sidebar -->
                <div class="sidebar">
                    <ul>
                        <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
                        <li><a href="blood-requests.php"><i class="fas fa-tint"></i> Blood Requests</a></li>
                        <li><a href="blood-inventory.php" class="active"><i class="fas fa-warehouse"></i> Blood Inventory</a></li>
                        <li><a href="events.php"><i class="fas fa-calendar-alt"></i> Events</a></li>
                        <li><a href="testimonials.php"><i class="fas fa-quote-right"></i> Testimonials</a></li>
                        <li><a href="blog.php"><i class="fas fa-newspaper"></i> Blog Posts</a></li>
                        <li><a href="faqs.php"><i class="fas fa-question-circle"></i> FAQs</a></li>
                        <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                    
                    </ul>
                </div>
                
                <!-- Main Content -->
                <div class="main-content">
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-success mb-4">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger mb-4">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h2>Blood Inventory Status</h2>
                        </div>
                        <div class="admin-card-body">
                            <!-- Blood Inventory Overview 
                            <div class="mb-5">
                                <h3 class="mb-4">Current Inventory Status</h3>
                                <div class="row">
                                    <div class="col col-md-3 mb-3">
                                        <div class="stats-card">
                                            <div class="stats-icon text-primary">
                                                <i class="fas fa-tint"></i>
                                            </div>
                                            <div class="stats-number">
                                                <?php
                                                $low_count = 0;
                                                foreach ($blood_inventory as $blood) {
                                                    if ($blood['status'] === 'Low') {
                                                        $low_count++;
                                                    }
                                                }
                                                echo $low_count;
                                                ?>
                                            </div>
                                            <div class="stats-label">Low Stock Types</div>
                                        </div>
                                    </div>
                                    
                                    <div class="col col-md-3 mb-3">
                                        <div class="stats-card">
                                            <div class="stats-icon text-primary">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </div>
                                            <div class="stats-number">
                                                <?php
                                                $urgent_count = 0;
                                                foreach ($blood_inventory as $blood) {
                                                    if ($blood['urgently_needed']) {
                                                        $urgent_count++;
                                                    }
                                                }
                                                echo $urgent_count;
                                                ?>
                                            </div>
                                            <div class="stats-label">Urgently Needed</div>
                                        </div>
                                    </div>
                                    
                                    <div class="col col-md-3 mb-3">
                                        <div class="stats-card">
                                            <div class="stats-icon text-primary">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                            <div class="stats-number">
                                                <?php
                                                $good_count = 0;
                                                foreach ($blood_inventory as $blood) {
                                                    if ($blood['status'] === 'Good') {
                                                        $good_count++;
                                                    }
                                                }
                                                echo $good_count;
                                                ?>
                                            </div>
                                            <div class="stats-label">Good Stock</div>
                                        </div>
                                    </div>
                                    
                                    <div class="col col-md-3 mb-3">
                                        <div class="stats-card">
                                            <div class="stats-icon text-primary">
                                                <i class="fas fa-sync-alt"></i>
                                            </div>
                                            <div class="stats-number">
                                                <?php
                                                // Get the most recent update timestamp
                                                $latest_update = null;
                                                foreach ($blood_inventory as $blood) {
                                                    $timestamp = strtotime($blood['updated_at']);
                                                    if ($latest_update === null || $timestamp > $latest_update) {
                                                        $latest_update = $timestamp;
                                                    }
                                                }
                                                
                                                // Calculate time since last update
                                                $now = time();
                                                $diff = $now - $latest_update;
                                                $hours = floor($diff / 3600);
                                                
                                                echo $hours;
                                                ?>
                                            </div>
                                            <div class="stats-label">Hours Since Update</div>
                                        </div>
                                    </div>
                                </div>
                            </div>-->
                            
                            <!-- Blood Type Cards -->
                            <div class="row">
                                <?php foreach ($blood_inventory as $blood): ?>
                                    <div class="col col-md-6 col-lg-4">
                                        <div class="blood-type-card">
                                            <div class="blood-type-header">
                                                <div class="blood-type"><?php echo $blood['type']; ?></div>
                                                <?php
                                                $status_class = get_blood_type_status_class($blood['status']);
                                                ?>
                                                <div class="status-badge <?php echo $status_class; ?>">
                                                    <?php echo $blood['status']; ?>
                                                </div>
                                            </div>
                                            
                                            <div class="update-timestamp">
                                                <i class="fas fa-clock mr-1"></i> Last updated: <?php echo date('M j, Y, g:i a', strtotime($blood['updated_at'])); ?>
                                            </div>
                                            
                                            <form action="blood-inventory.php" method="POST">
                                                <input type="hidden" name="id" value="<?php echo $blood['id']; ?>">
                                                
                                                <div class="form-group">
                                                    <label for="status-<?php echo $blood['id']; ?>" class="form-label">Status</label>
                                                    <select class="form-select" id="status-<?php echo $blood['id']; ?>" name="status" required>
                                                        <option value="Low" <?php echo $blood['status'] === 'Low' ? 'selected' : ''; ?>>Low</option>
                                                        <option value="Moderate" <?php echo $blood['status'] === 'Moderate' ? 'selected' : ''; ?>>Moderate</option>
                                                        <option value="Good" <?php echo $blood['status'] === 'Good' ? 'selected' : ''; ?>>Good</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="checkbox-group">
                                                    <div class="form-check">
                                                        <input
                                                            type="checkbox"
                                                            id="needed-<?php echo $blood['id']; ?>"
                                                            name="needed"
                                                            class="form-check-input"
                                                            <?php echo $blood['needed'] ? 'checked' : ''; ?>
                                                        >
                                                        <label for="needed-<?php echo $blood['id']; ?>" class="form-label">Needed</label>
                                                    </div>
                                                    
                                                    <div class="form-check">
                                                        <input
                                                            type="checkbox"
                                                            id="urgently-needed-<?php echo $blood['id']; ?>"
                                                            name="urgently_needed"
                                                            class="form-check-input"
                                                            <?php echo $blood['urgently_needed'] ? 'checked' : ''; ?>
                                                        >
                                                        <label for="urgently-needed-<?php echo $blood['id']; ?>" class="form-label">Urgently Needed</label>
                                                    </div>
                                                </div>
                                                
                                                <button type="submit" name="update_blood_type" class="btn btn-primary">Update</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="py-4 bg-white border-top">
        <div class="container text-center">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> LifeFlow Blood Bank. All rights reserved.</p>
        </div>
    </footer>
    
    <script>
        // You can add JavaScript functionality here if needed
    </script>
</body>
</html>