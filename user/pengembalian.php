<?php
session_start();
include '../config/db.php';

$id = $_GET['id'] ?? 0;

$stmt = db()->prepare("UPDATE peminjaman SET status = 'dikembalikan', tanggal_kembali = CURDATE() WHERE id = ?");
$stmt->execute([$id]);

// Tambah stok buku
$buku = db()->prepare("SELECT id_buku FROM peminjaman WHERE id = ?");
$buku->execute([$id]);
$id_buku = $buku->fetch()['id_buku'];

db()->prepare("UPDATE buku SET stok = stok + 1 WHERE id = ?")->execute([$id_buku]);

header('Location: peminjaman.php');
