<?php
session_start();
include '../config/db.php';

// Pastikan parameter id ada
if (!isset($_GET['id'])) {
    header("Location: petugas.php");
    exit;
}

$id = $_GET['id'];

// Hapus hanya user dengan level 'user'
$stmt = db()->prepare("DELETE FROM users WHERE id = ? AND level = 'user'");
$stmt->execute([$id]);

// Kembali ke halaman manajemen petugas
header("Location: petugas.php");
exit;
?>
