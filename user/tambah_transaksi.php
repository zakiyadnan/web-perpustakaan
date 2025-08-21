<?php
session_start();
include '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar_user.php';

// Ambil daftar buku
$books = db()->query("SELECT * FROM buku WHERE stok > 0")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_anggota = $_SESSION['user']['id'];
    $id_buku = $_POST['id_buku'];
    $tanggal_pinjam = date('Y-m-d');
    $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));

    // Simpan ke tabel peminjaman
    $stmt = db()->prepare("INSERT INTO peminjaman (id_anggota, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, 'dipinjam')");
    $stmt->execute([$id_anggota, $tanggal_pinjam, $tanggal_kembali]);

    $id_peminjaman = db()->lastInsertId();

    // Cek dan buat tabel peminjaman_detail jika belum ada
    db()->exec("
        CREATE TABLE IF NOT EXISTS peminjaman_detail (
            id INT AUTO_INCREMENT PRIMARY KEY,
            id_peminjaman INT,
            id_buku INT,
            jumlah INT DEFAULT 1,
            FOREIGN KEY (id_peminjaman) REFERENCES peminjaman(id),
            FOREIGN KEY (id_buku) REFERENCES buku(id)
        )
    ");

    // Simpan ke tabel detail
    $stmt2 = db()->prepare("INSERT INTO peminjaman_detail (id_peminjaman, id_buku, jumlah) VALUES (?, ?, 1)");
    $stmt2->execute([$id_peminjaman, $id_buku]);

    // Kurangi stok buku
    $stmt3 = db()->prepare("UPDATE buku SET stok = stok - 1 WHERE id = ?");
    $stmt3->execute([$id_buku]);

    header("Location: transaksi.php?success=1");
    exit;
}
?>

<div class="container mt-4">
    <h3>Form Peminjaman Buku</h3>
    <form method="POST">
        <div class="mb-3">
            <label for="id_buku" class="form-label">Pilih Buku</label>
            <select name="id_buku" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                <?php foreach ($books as $book): ?>
                    <option value="<?= $book['id'] ?>"><?= $book['judul'] ?> (Stok: <?= $book['stok'] ?>)</option>
                <?php endforeach ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Pinjam</button>
        <a href="transaksi.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
