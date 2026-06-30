<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'LifeFlow Blood Bank connects donors to recipients, saving lives through the gift of blood donation. Schedule an appointment, request blood, or learn about upcoming blood drives.'; ?>">
    
    <!-- Open Graph tags -->
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?>">
    <meta property="og:description" content="<?php echo isset($page_description) ? $page_description : 'Saving lives through the gift of blood donation. Schedule an appointment, request blood, or learn about upcoming blood drives.'; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL . $_SERVER['REQUEST_URI']; ?>">
    
    <!-- Styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-container">
                <div class="logo">
                    <i class="fas fa-heartbeat text-primary"></i>
                    <div>
                        <h1>LifeFlow</h1>
                        <p>Blood Bank Service System</p>
                    </div>
                </div>
                
                <!-- Desktop Navigation -->
                <nav class="nav">
                    <ul>
                        <li><a href="index.php#home">Home</a></li>
                        <li><a href="index.php#about">About Us</a></li>
                        <li><a href="index.php#donate">Donate</a></li>
                        <li><a href="index.php#request">Request Blood</a></li>
                        <li><a href="index.php#events">Events</a></li>
                        <li><a href="index.php#contact">Contact</a></li>
                    </ul>
                </nav>
                
                <!-- Mobile Menu Button -->
                <button class="mobile-menu-btn" id="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <!-- Mobile Navigation -->
            <div class="mobile-nav" id="mobile-nav" style="display: none;">
                <a href="index.php#home">Home</a>
                <a href="index.php#about">About Us</a>
                <a href="index.php#donate">Donate</a>
                <a href="index.php#request">Request Blood</a>
                <a href="index.php#events">Events</a>
                <a href="index.php#contact">Contact</a>
            </div>
        </div>
    </header>
    
    <!-- Main content starts here -->