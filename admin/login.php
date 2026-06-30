<?php
session_start();

// If already logged in, redirect
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit();
}

require_once '../includes/config.php';
require_once '../includes/db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username_or_email) || empty($password)) {
        $error = "Please enter both username/email and password.";
    } else {
        // Try finding the admin by username OR email
        $stmt = $conn->prepare("SELECT id, username, email, password FROM admins WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username_or_email, $username_or_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            // Verify hashed password
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_id'] = $admin['id'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - LifeFlow Blood Bank</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body { background-color: #f9fafb; font-family: 'Inter', sans-serif; }
        .login-container { max-width: 400px; margin: 100px auto; }
        .login-logo { text-align: center; margin-bottom: 2rem; }
        .login-logo i { font-size: 3rem; color: #dc3545; }
        .login-title { text-align: center; margin-bottom: 2rem; font-weight: 600; color: #333; }
        .form-group { margin-bottom: 1rem; }
        .form-label { font-weight: 500; color: #333; }
        .btn-primary {
            background-color: #dc3545; border: none; border-radius: 5px;
            padding: 0.75rem; font-weight: 600; width: 100%;
        }
        .btn-primary:hover { background-color: #b02a37; }
        .alert { border-radius: 5px; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-logo">
                <i class="fas fa-heartbeat"></i>
                <h1>LifeFlow</h1>
                <p>Blood Bank & Donation Center</p>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="login-title">Admin Login</h2>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger mb-4"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                        <div class="form-group">
                            <label for="username" class="form-label">Username or Email</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Login</button>
                    </form>

                    <div class="mt-4 text-center">
                        <a href="../index.php">Back to Website</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
