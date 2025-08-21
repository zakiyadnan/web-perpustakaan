<?php
// config/db.php

$host = "localhost";
$dbname = "perpustakaan_db";
$username = "root";
$password = "zakyadnan1411";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Enable error mode
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Fungsi untuk ambil koneksi global
function db() {
    global $pdo;
    return $pdo;
}
?>
