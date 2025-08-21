<?php
session_start();
include '../config/db.php';

$id = $_GET['id'] ?? 0;

$stmt = db()->prepare("UPDATE peminjaman SET status = 'dikembalikan', tanggal_kembali = CURDATE() WHERE id = ?");
$stmt->execute([$id]);

header('Location: peminjaman.php');
