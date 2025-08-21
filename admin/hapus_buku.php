<?php
session_start();
include '../config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: buku.php?error=1");
    exit;
}

// Hapus dari tabel buku (otomatis hapus juga dari peminjaman_detail karena ON DELETE CASCADE)
$stmt = db()->prepare("DELETE FROM buku WHERE id = ?");
$stmt->execute([$id]);

header("Location: buku.php?hapus=1");
exit;
