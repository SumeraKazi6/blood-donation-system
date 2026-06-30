<?php
// Start session
//session_start();
// Start session only if it hasn't been started yet
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Define constants
define('SITE_NAME', 'LifeFlow Blood Bank ');
define('SITE_URL', 'http://localhost/php_website');

// Helper functions
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    if(isset($conn)) {
        $data = $conn->real_escape_string($data);
    }
    return $data;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Format date
function format_date($date) {
    return date("F j, Y", strtotime($date));
}

// Format time
function format_time($time) {
    return date("g:i A", strtotime($time));
}

// Get blood type status class
function get_blood_type_status_class($status) {
    switch(strtolower($status)) {
        case 'low':
            return 'bg-red-100 text-red-800';
        case 'moderate':
            return 'bg-yellow-100 text-yellow-800';
        case 'good':
            return 'bg-green-100 text-green-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
}
?>