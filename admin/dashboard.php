<?php
// Start the session
session_start();

// Prevent caching of this page
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");

// Check if the user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}



// Include database connection
require_once '../includes/db_connect.php';
require_once '../includes/config.php';

// Fetch statistics
$stats = [
    'appointments' => 0,
    'blood_requests' => 0,
    'contact_messages' => 0,
    'unread_messages' => 0
];

// Count appointments
$sql = "SELECT COUNT(*) as count FROM appointments";
$result = $conn->query($sql);
if ($result && $row = $result->fetch_assoc()) {
    $stats['appointments'] = $row['count'];
}

// Count blood requests
$sql = "SELECT COUNT(*) as count FROM blood_requests";
$result = $conn->query($sql);
if ($result && $row = $result->fetch_assoc()) {
    $stats['blood_requests'] = $row['count'];
}

// Count contact messages and unread messages
$sql = "SELECT COUNT(*) as count FROM contact_messages";
$result = $conn->query($sql);
if ($result && $row = $result->fetch_assoc()) {
    $stats['contact_messages'] = $row['count'];
}

$sql = "SELECT COUNT(*) as count FROM contact_messages WHERE is_read = 0";
$result = $conn->query($sql);
if ($result && $row = $result->fetch_assoc()) {
    $stats['unread_messages'] = $row['count'];
}

// Get recent appointments
$recent_appointments = [];
$sql = "SELECT * FROM appointments ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $recent_appointments[] = $row;
    }
}

// Get recent blood requests
$recent_requests = [];
$sql = "SELECT * FROM blood_requests ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $recent_requests[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - LifeFlow Blood Bank</title>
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
        .stats-card {
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            text-align: center;
            height: 100%;
        }
        .stats-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .stats-label {
            color: var(--gray-600);
        }
        .admin-panel {
            display: flex;
            margin-top: 2rem;
        }
        .sidebar {
            width: 300px;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-right: 2rem;
            height:auto;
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
                <h1>Admin Dashboard</h1>
                <div>
                    <span class="mr-4">Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                </div>
            </div>
        </div>
    </header>
    
    <div class="admin-container">
        <div class="container">
            <!-- Statistics Cards -->
            <div class="row">
                <div class="col col-md-6 col-lg-3 mb-4">
                    <div class="stats-card">
                        <div class="stats-icon text-primary">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stats-number"><?php echo $stats['appointments']; ?></div>
                        <div class="stats-label">Total Appointments</div>
                    </div>
                </div>
                
                <div class="col col-md-6 col-lg-3 mb-4">
                    <div class="stats-card">
                        <div class="stats-icon text-primary">
                            <i class="fas fa-tint"></i>
                        </div>
                        <div class="stats-number"><?php echo $stats['blood_requests']; ?></div>
                        <div class="stats-label">Blood Requests</div>
                    </div>
                </div>
                
                <div class="col col-md-6 col-lg-3 mb-4">
                    <div class="stats-card">
                        <div class="stats-icon text-primary">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="stats-number"><?php echo $stats['contact_messages']; ?></div>
                        <div class="stats-label">Contact Messages</div>
                    </div>
                </div>
                
                <div class="col col-md-6 col-lg-3 mb-4">
                    <div class="stats-card">
                        <div class="stats-icon text-primary">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        <div class="stats-number"><?php echo $stats['unread_messages']; ?></div>
                        <div class="stats-label">Unread Messages</div>
                    </div>
                </div>
            </div>
            
            <!-- Admin Panel -->
            <div class="admin-panel">
                <!-- Sidebar -->
                <div class="sidebar">
                    <ul>
                        <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
                        <li><a href="blood-requests.php"><i class="fas fa-tint"></i> Blood Requests</a></li>
                        <li><a href="blood-inventory.php"><i class="fas fa-warehouse"></i> Blood Inventory</a></li>
                        <li><a href="events.php"><i class="fas fa-calendar-alt"></i> Events</a></li>
                        <li><a href="testimonials.php"><i class="fas fa-quote-right"></i> Testimonials</a></li>
                        <li><a href="blog.php"><i class="fas fa-newspaper"></i> Blog Posts</a></li>
                        <li><a href="faqs.php"><i class="fas fa-question-circle"></i> FAQs</a></li>
                        <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li> 
                    </ul>
                </div>
                
                <!-- Main Content -->
                <div class="main-content">
                    <!-- Recent Appointments -->
                    <div class="admin-card">
                        <div class="admin-card-header d-flex justify-content-between align-items-center">
                            <h2>Recent Appointments</h2>
                            <a href="appointments.php" class="btn btn-primary btn-sm">View All</a>
                        </div>
                        <div class="admin-card-body">
                            <?php if (count($recent_appointments) > 0): ?>
                                <div class="table-container">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Blood Type</th>
                                                <th>Status</th>
                                                <th>Created</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_appointments as $appointment): ?>
                                                <tr>
                                                    <td><?php echo $appointment['first_name'] . ' ' . $appointment['last_name']; ?></td>
                                                    <td><?php echo $appointment['date']; ?></td>
                                                    <td><?php echo $appointment['time']; ?></td>
                                                    <td><?php echo $appointment['blood_type'] ?: 'Unknown'; ?></td>
                                                    <td>
                                                        <?php
                                                        $status_class = '';
                                                        switch ($appointment['status']) {
                                                            case 'pending':
                                                                $status_class = 'bg-yellow-100';
                                                                break;
                                                            case 'approved':
                                                                $status_class = 'bg-green-100';
                                                                break;
                                                            case 'rejected':
                                                                $status_class = 'bg-red-100';
                                                                break;
                                                            default:
                                                                $status_class = '';
                                                                break;
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $status_class; ?>">
                                                            <?php echo ucfirst($appointment['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo date('M j, Y', strtotime($appointment['created_at'])); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p>No appointments found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Recent Blood Requests -->
                    <div class="admin-card">
                        <div class="admin-card-header d-flex justify-content-between align-items-center">
                            <h2>Recent Blood Requests</h2>
                            <a href="blood-requests.php" class="btn btn-primary btn-sm">View All</a>
                        </div>
                        <div class="admin-card-body">
                            <?php if (count($recent_requests) > 0): ?>
                                <div class="table-container">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Blood Type</th>
                                                <th>Units</th>
                                                <th>Hospital</th>
                                                <th>Status</th>
                                                <th>Created</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_requests as $request): ?>
                                                <tr>
                                                    <td><?php echo $request['name']; ?></td>
                                                    <td><?php echo $request['blood_type']; ?></td>
                                                    <td><?php echo $request['units']; ?></td>
                                                    <td><?php echo $request['hospital_name']; ?></td>
                                                    <td>
                                                        <?php
                                                        $status_class = '';
                                                        switch ($request['status']) {
                                                            case 'pending':
                                                                $status_class = 'bg-yellow-100';
                                                                break;
                                                            case 'approved':
                                                                $status_class = 'bg-green-100';
                                                                break;
                                                            case 'rejected':
                                                                $status_class = 'bg-red-100';
                                                                break;
                                                            default:
                                                                $status_class = '';
                                                                break;
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $status_class; ?>">
                                                            <?php echo ucfirst($request['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo date('M j, Y', strtotime($request['created_at'])); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p>No blood requests found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="py-4 bg-white border-top">
        <div class="container text-center">
            <p class="mb-0" style="background-color: #0c1016; height: 90%">&copy; <?php echo date('Y'); ?> LifeFlow Blood Bank. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>