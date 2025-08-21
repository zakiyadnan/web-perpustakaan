<?php
session_start();
include '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar_user.php';

$buku = db()->query("SELECT * FROM buku WHERE stok > 0");
$siswa = db()->query("SELECT * FROM users WHERE level = 'siswa'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_user = $_POST['id_user'];
    $id_buku = $_POST['id_buku'];

    $stmt = db()->prepare("INSERT INTO peminjaman (id_user, id_buku, tanggal_pinjam, status) VALUES (?, ?, CURDATE(), 'dipinjam')");
    $stmt->execute([$id_user, $id_buku]);

    db()->prepare("UPDATE buku SET stok = stok - 1 WHERE id = ?")->execute([$id_buku]);

    echo "<script>alert('Peminjaman berhasil!'); location.href='peminjaman.php';</script>";
}
?>

<div class="container mt-4">
    <h3>Input Peminjaman Buku</h3>
    <form method="POST">
        <div class="mb-3">
            <label for="id_user">Nama Siswa</label>
            <select name="id_user" class="form-control" required>
                <?php foreach ($siswa as $row): ?>
                    <option value="<?= $row['id'] ?>"><?= $row['nama'] ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="id_buku">Judul Buku</label>
            <select name="id_buku" class="form-control" required>
                <?php foreach ($buku as $row): ?>
                    <option value="<?= $row['id'] ?>"><?= $row['judul'] ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Simpan</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
