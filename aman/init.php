<?php
// C:\xampp\htdocs\UTS\aman\init.php

// 1. Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Koneksi Database (Contoh Sederhana, Sesuaikan dengan DB Anda)
try {
    $host = 'localhost'; // <--- PASTIKAN BARIS INI ADA
    $db   = 'uts_demo';  // Sesuaikan
    $user = 'root';      // Sesuaikan
    $pass = '';          // Sesuaikan
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// 3. Fungsi CSRF (Contoh Sederhana)
if (!function_exists('csrf_token')) {
    function csrf_token() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}
?>