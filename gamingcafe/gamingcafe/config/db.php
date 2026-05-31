<?php
// config/db.php - MySQL Version for XAMPP
$host = 'localhost';
$dbname = 'gamingcafe';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

session_start();

// Helper function for date formatting
function formatDate($date) {
    if($date) {
        return date('Y-m-d H:i:s', strtotime($date));
    }
    return null;
}
?>