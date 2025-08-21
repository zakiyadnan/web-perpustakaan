<?php
session_start();
include '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar_admin.php';

$peminjaman = db()->query("
    SELECT p.*, b.judul, u.nama AS nama_anggota 
    FROM peminjaman p 
    JOIN buku b ON p.id_buku = b.id 
    JOIN users u ON p.id_user = u.id
    ORDER BY p.tanggal_pinjam DESC
");
?>

<div class="container mt-4">
    <h3>Data Peminjaman</h3>
    <a href="tambah_peminjaman.php" class="btn btn-primary mb-2">Tambah Peminjaman</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Anggota</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($peminjaman as $row): ?>
            <tr>
                <td><?= $row['nama_anggota'] ?></td>
                <td><?= $row['judul'] ?></td>
                <td><?= $row['tanggal_pinjam'] ?></td>
                <td><?= $row['tanggal_kembali'] ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <?php if ($row['status'] == 'dipinjam'): ?>
                    <a href="pengembalian.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Kembalikan</a>
                    <?php else: ?>
                    <span class="text-success">Selesai</span>
                    <?php endif ?>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
