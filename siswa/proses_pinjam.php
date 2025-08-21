<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

require '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_SESSION['user']['username'];

    try {
        // Cari ID anggota berdasarkan username
        $stmt = db()->prepare("SELECT id FROM anggota WHERE username = ?");
        $stmt->execute([$username]);
        $anggota = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$anggota) {
            echo "Data anggota tidak ditemukan.";
            exit;
        }

        $id_anggota = $anggota['id'];
        $id_buku = $_POST['id_buku'];

        // Cek stok buku
        $stmt = db()->prepare("SELECT stok FROM buku WHERE id = ?");
        $stmt->execute([$id_buku]);
        $stok = $stmt->fetchColumn();

        if ($stok <= 0) {
            echo "Stok buku tidak tersedia.";
            exit;
        }

        $tanggal_pinjam = date('Y-m-d H:i:s');
        $tanggal_batas = date('Y-m-d H:i:s', strtotime('+1 minute'));
        $status = 'dipinjam';

        db()->beginTransaction();

        // Simpan ke peminjaman
        $stmt = db()->prepare("INSERT INTO peminjaman (id_anggota, tanggal_pinjam, tanggal_batas, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_anggota, $tanggal_pinjam, $tanggal_batas, $status]);
        $id_peminjaman = db()->lastInsertId();

        // Simpan ke detail peminjaman
        $stmt = db()->prepare("INSERT INTO peminjaman_detail (id_peminjaman, id_buku) VALUES (?, ?)");
        $stmt->execute([$id_peminjaman, $id_buku]);

        // Update stok
        db()->prepare("UPDATE buku SET stok = stok - 1 WHERE id = ?")->execute([$id_buku]);

        db()->commit();

        header("Location: pengembalian.php?pinjam=1");
        exit;
    } catch (PDOException $e) {
        if (db()->inTransaction()) db()->rollBack();
        echo "Terjadi kesalahan: " . $e->getMessage();
    }
} else {
    header("Location: peminjaman.php");
    exit;
}
