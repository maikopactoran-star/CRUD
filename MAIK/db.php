<?php
$host = 'localhost';
$db   = 'simple_login';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
        
    );
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>