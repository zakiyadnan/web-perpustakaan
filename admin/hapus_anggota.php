<?php
session_start();
include '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: anggota.php");
    exit;
}

$id = $_GET['id'];

// Hapus data anggota berdasarkan ID
$stmt = db()->prepare("DELETE FROM anggota WHERE id = ?");
$stmt->execute([$id]);

header("Location: anggota.php");
exit;
