<?php
// config.php
session_start();

$DB_HOST = 'localhost';
$DB_NAME = 'todo_app'; // đổi nếu DB bạn khác
$DB_USER = 'root';
$DB_PASS = ''; // đổi theo cấu hình của bạn

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, $options);
} catch (Exception $e) {
    die('Database connection error: ' . $e->getMessage());
}
?>
