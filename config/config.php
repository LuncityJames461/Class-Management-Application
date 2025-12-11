<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'class_management');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site configuration
define('SITE_NAME', 'Class Management System');
define('SITE_URL', 'http://localhost/class_management');

// Start session
session_start();

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>