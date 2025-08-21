<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>

        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h3>Data Transaksi Peminjaman</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Gambar</th> <!-- Kolom baru untuk gambar buku -->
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
                        // Ambil data transaksi dari tabel peminjaman
                        // Menambahkan GROUP_CONCAT(b.gambar) untuk mendapatkan nama file gambar
                        $query = db()->query("
                            SELECT 
                                p.id, 
                                p.tanggal_pinjam, 
                                p.tanggal_kembali, 
                                p.status, 
                                a.nama, 
                                COALESCE(pg.denda, 0) AS denda,
                                COALESCE(pg.keterlambatan, 0) AS keterlambatan,
                                GROUP_CONCAT(b.judul SEPARATOR ', ') AS judul_buku,
                                GROUP_CONCAT(b.gambar SEPARATOR ', ') AS gambar_buku
                            FROM peminjaman p 
                            JOIN anggota a ON p.id_anggota = a.id
                            LEFT JOIN pengembalian pg ON p.id = pg.id_peminjaman
                            JOIN peminjaman_detail pd ON p.id = pd.id_peminjaman
                            JOIN buku b ON pd.id_buku = b.id
                            GROUP BY 
                                p.id, 
                                p.tanggal_pinjam, 
                                p.tanggal_kembali, 
                                p.status, 
                                a.nama, 
                                pg.denda, 
                                pg.keterlambatan
                            ORDER BY p.tanggal_pinjam DESC
                        ");
                        ?>
                        <?php if ($query->rowCount() > 0): ?>
                            <?php foreach ($query as $row): ?>
                                <tr>
                                    <td>
                                        <?php 
                                        // Memecah string gambar_buku menjadi array dan mengambil yang pertama
                                        if (!empty($row['gambar_buku'])) {
                                            $gambar_array = explode(', ', $row['gambar_buku']);
                                            $first_image = $gambar_array[0];
                                            echo '<img src="../assets/images/buku/' . htmlspecialchars($first_image) . '" alt="' . htmlspecialchars($row['judul_buku']) . '" style="width: 50px; height: auto;">';
                                        } else {
                                            echo '<span class="text-muted">Tidak ada</span>';
                                        }
                                        ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['judul_buku']) ?></td>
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
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data transaksi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
 
<?php include '../includes/footer.php'; ?>
