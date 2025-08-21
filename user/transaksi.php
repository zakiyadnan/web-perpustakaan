<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_user.php'; ?>

        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h3>Data Transaksi Peminjaman</h3>
            <a href="tambah_transaksi.php" class="btn btn-primary mb-3">Tambah Transaksi</a>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Gambar Buku</th> <!-- Kolom baru untuk gambar -->
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Keterlambatan (Hari)</th>
                            <th>Denda (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil data transaksi peminjaman (join ke detail, anggota, dan pengembalian)
                        // Menambahkan kolom b.gambar untuk mengambil nama file gambar
                        $data = db()->query("
                            SELECT 
                                p.id, 
                                a.nama, 
                                b.judul,
                                b.gambar,  
                                p.tanggal_pinjam, 
                                p.tanggal_kembali, 
                                p.status,
                                COALESCE(pg.denda, 0) AS denda,
                                COALESCE(pg.keterlambatan, 0) AS keterlambatan
                            FROM peminjaman p
                            JOIN peminjaman_detail pd ON p.id = pd.id_peminjaman
                            JOIN buku b ON pd.id_buku = b.id
                            JOIN anggota a ON p.id_anggota = a.id
                            LEFT JOIN pengembalian pg ON p.id = pg.id_peminjaman
                            ORDER BY p.id DESC
                        ");
                        
                        foreach ($data as $row): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($row['gambar'])): ?>
                                        <img src="../assets/images/buku/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>" style="width: 50px; height: auto;">
                                    <?php else: ?>
                                        <span class="text-muted">Tidak ada</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['judul']) ?></td>
                                <td><?= htmlspecialchars($row['tanggal_pinjam']) ?></td>
                                <td><?= $row['tanggal_kembali'] ? htmlspecialchars($row['tanggal_kembali']) : '-' ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['status'] == 'dipinjam' ? 'warning' : 'success' ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['keterlambatan']) ?> hari</td>
                                <td><?= $row['denda'] > 0 ? number_format(htmlspecialchars($row['denda']), 0, ',', '.') : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
