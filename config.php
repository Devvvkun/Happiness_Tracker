<?php
// Database credentials
$host = "localhost";
$username = "root";
$password = "";
$database = "user_app";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    // For API calls, return JSON error
    if (strpos($_SERVER['REQUEST_URI'], '.php') !== false && $_SERVER['REQUEST_URI'] !== '/config.php') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit();
    }
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset('utf8mb4');
?>