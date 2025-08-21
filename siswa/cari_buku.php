<?php
session_start();
// This page should be accessible to all logged-in users, so a simple check is enough
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';
include '../includes/header.php';

$cari = $_GET['cari'] ?? '';

// Menggunakan db() function dari kode yang Anda berikan dan PDO untuk keamanan
// Menambahkan kolom 'gambar' ke dalam query SQL
if ($cari) {
    $query = db()->prepare("SELECT kode_buku, judul, pengarang, penerbit, tahun, stok, gambar FROM buku WHERE judul LIKE ?");
    $query->execute(["%$cari%"]);
} else {
    $query = db()->prepare("SELECT kode_buku, judul, pengarang, penerbit, tahun, stok, gambar FROM buku");
    $query->execute();
}
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_siswa.php'; ?>
        
        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h4>Cari Buku</h4>
            <form class="mb-3" method="GET">
                <div class="input-group">
                    <input type="text" name="cari" class="form-control" placeholder="Judul Buku" value="<?= htmlspecialchars($cari); ?>">
                    <button class="btn btn-outline-secondary" type="submit">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Gambar</th> <!-- Kolom baru untuk gambar -->
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($buku = $query->fetch(PDO::FETCH_ASSOC)) : ?>
                        <tr>
                            <td>
                                <?php if (!empty($buku['gambar'])): ?>
                                    <img src="../assets/images/buku/<?= htmlspecialchars($buku['gambar']) ?>" alt="<?= htmlspecialchars($buku['judul']) ?>" style="width: 50px; height: auto;">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($buku['judul']); ?></td>
                            <td><?= htmlspecialchars($buku['pengarang']); ?></td>
                            <td><?= htmlspecialchars($buku['stok']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
