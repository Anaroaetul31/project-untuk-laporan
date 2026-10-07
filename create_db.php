<?php
$host = '127.0.0.1';
$port = '8889';
$user = 'root';
$pass = 'root';

try {
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "CREATE DATABASE IF NOT EXISTS sistem_absensi";
    $pdo->exec($sql);
    echo "Database created successfully\n";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
