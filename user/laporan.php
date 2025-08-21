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
            <h3>Laporan Peminjaman Buku</h3>
            <a href="cetak_laporan.php" class="btn btn-danger mb-3" target="_blank">Cetak PDF</a>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Gambar Buku</th>
                            <th>Nama</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Keterlambatan (Hari)</th>
                            <th>Denda (Rp)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil data peminjaman + detail peminjaman + buku + anggota + pengembalian
                        // Menambahkan kolom b.gambar untuk mengambil nama file gambar
                        $data = db()->query("
                            SELECT 
                                p.*, 
                                b.judul,
                                b.gambar,
                                a.nama,
                                COALESCE(pg.denda, 0) AS denda,
                                COALESCE(pg.keterlambatan, 0) AS keterlambatan
                            FROM peminjaman p 
                            JOIN peminjaman_detail pd ON p.id = pd.id_peminjaman
                            JOIN buku b ON pd.id_buku = b.id 
                            JOIN anggota a ON p.id_anggota = a.id
                            LEFT JOIN pengembalian pg ON p.id = pg.id_peminjaman
                            ORDER BY p.id DESC
                        ");
                        $no = 0; foreach ($data as $row): $no++; ?>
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
                                <td><?= htmlspecialchars($row['tanggal_kembali'] ?: '-') ?></td>
                                <td>
                                    <span class="badge bg-<?= $row['status'] == 'dipinjam' ? 'warning' : 'success' ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['keterlambatan']) ?> hari</td>
                                <td><?= $row['denda'] > 0 ? number_format(htmlspecialchars($row['denda']), 0, ',', '.') : '-' ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#previewModal<?= $no ?>">Preview</button>
                                </td>
                            </tr>

                            <div class="modal fade" id="previewModal<?= $no ?>" tabindex="-1" aria-labelledby="previewModalLabel<?= $no ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title" id="previewModalLabel<?= $no ?>">Detail Peminjaman</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Menambahkan gambar buku di dalam modal -->
                                            <?php if (!empty($row['gambar'])): ?>
                                                <div class="d-flex justify-content-center mb-3">
                                                    <img src="../assets/images/buku/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>" class="img-fluid" style="max-height: 200px;">
                                                </div>
                                            <?php endif; ?>
                                            
                                            <p><strong>Nama Anggota:</strong> <?= htmlspecialchars($row['nama']) ?></p>
                                            <p><strong>Judul Buku:</strong> <?= htmlspecialchars($row['judul']) ?></p>
                                            <p><strong>Tanggal Pinjam:</strong> <?= htmlspecialchars($row['tanggal_pinjam']) ?></p>
                                            <p><strong>Tanggal Kembali:</strong> <?= htmlspecialchars($row['tanggal_kembali'] ?: '-') ?></p>
                                            <p><strong>Status:</strong> <?= htmlspecialchars($row['status']) ?></p>
                                            <p><strong>Keterlambatan:</strong> <?= htmlspecialchars($row['keterlambatan']) ?> hari</p>
                                            <p><strong>Denda:</strong> Rp <?= number_format(htmlspecialchars($row['denda']), 0, ',', '.') ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
