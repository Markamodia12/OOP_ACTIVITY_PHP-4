<?php
// Database config
define('DB_HOST', 'localhost');
define('DB_NAME', 'OOP_ACTIVITY_4'); // your phpMyAdmin DB name
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    // Fail fast with a clear message
    die('Connection failed: ' . $e->getMessage());
}
