<?php
// config.php - PDO database connection and session handling
// Put this file in the project root and include it from other files.

session_start();

$DB_HOST = '127.0.0.1';
$DB_NAME = 'bookstore';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default is empty; change if needed

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // In production don't echo errors; for development this is helpful
    die('Database connection failed: ' . $e->getMessage());
}

function is_logged_in() {
    return !empty($_SESSION['user']);
}

function is_admin() {
    return !empty($_SESSION['user']) && !empty($_SESSION['user']['is_admin']);
}
