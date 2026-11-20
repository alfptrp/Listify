<?php
// Pengaturan koneksi database (sesuai pengaturan default XAMPP)
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'listify';

try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Koneksi database gagal. Pastikan MySQL XAMPP berjalan dan database listify sudah dibuat.<br>Error: ' . $e->getMessage());
}
