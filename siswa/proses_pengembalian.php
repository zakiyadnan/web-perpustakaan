<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
    echo "Akses ditolak.";
    exit;
}

require '../config/db.php';

$id_peminjaman = $_GET['id'] ?? null;

if (!$id_peminjaman) {
    header("Location: pengembalian.php?error=1");
    exit;
}

// Ambil data peminjaman
$stmt = db()->prepare("SELECT * FROM peminjaman WHERE id = ?");
$stmt->execute([$id_peminjaman]);
$peminjaman = $stmt->fetch();

if (!$peminjaman) {
    header("Location: pengembalian.php?error=1");
    exit;
}

// Hitung keterlambatan dan denda
$tgl_kembali = date('Y-m-d');
$tgl_pinjam = $peminjaman['tanggal_pinjam'];
$selisih = (strtotime($tgl_kembali) - strtotime($tgl_pinjam)) / (60 * 60 * 24);
$keterlambatan = max(0, $selisih - 7); // batas pinjam 7 hari
$denda = $keterlambatan * 1000;

// Insert ke tabel pengembalian
$insert = db()->prepare("INSERT INTO pengembalian (id_peminjaman, tanggal_kembali, keterlambatan, denda) VALUES (?, ?, ?, ?)");
$insert->execute([$id_peminjaman, $tgl_kembali, $keterlambatan, $denda]);

// Update status peminjaman jadi 'selesai' (bukan 'dikembalikan')
$update = db()->prepare("UPDATE peminjaman SET status = 'selesai', tanggal_kembali = ? WHERE id = ?");
$update->execute([$tgl_kembali, $id_peminjaman]);

// Update stok buku berdasarkan data di peminjaman_detail
$detail = db()->prepare("SELECT id_buku FROM peminjaman_detail WHERE id_peminjaman = ?");
$detail->execute([$id_peminjaman]);

while ($row = $detail->fetch()) {
    db()->prepare("UPDATE buku SET stok = stok + 1 WHERE id = ?")->execute([$row['id_buku']]);
}

// Redirect
header("Location: pengembalian.php?success=1");
exit;
?>
