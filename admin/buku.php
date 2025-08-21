<?php
session_start();
// Pastikan user adalah admin atau memiliki hak akses yang sesuai
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
include '../config/db.php';
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>

        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h3>Manajemen Buku</h3>
            <a href="tambah_buku.php" class="btn btn-primary mb-2">Tambah Buku</a>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Gambar</th> <th>Kode</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil data buku
                        $buku = db()->query("SELECT * FROM buku ORDER BY id DESC");
                        foreach($buku as $row):
                        ?>
                        <tr>
                            <td>
                                <?php if (!empty($row['gambar'])): ?>
                                    <img src="../assets/images/buku/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>" style="width: 50px; height: auto;">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada gambar</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['kode_buku'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['judul'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['pengarang'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['tahun'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['stok'] ?? '-') ?></td>
                            <td>
                                <a href="edit_buku.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus_buku.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus buku ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>