<?php
/**
 * Database Configuration for Custom Shop
 * Simple and beginner-friendly MySQL connection
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'custom_shop');

// Create database connection
function getDBConnection() {
    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }
    
    // Set charset to UTF-8
    $connection->set_charset("utf8");
    
    return $connection;
}

// Start session for cart
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function to sanitize input
function sanitize($input) {
    $conn = getDBConnection();
    return htmlspecialchars(stripslashes(trim($conn->real_escape_string($input))));
}
?>
