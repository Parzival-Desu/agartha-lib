<?php
// Database configuration
$host = 'localhost';
$user = 'root';  // Ubah sesuai database user Anda
$pass = '';      // Ubah sesuai password database Anda
$db = 'db_perpustakaan';

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . mysqli_connect_error()]));
}

// Set charset to UTF-8
mysqli_set_charset($conn, 'utf8');

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
