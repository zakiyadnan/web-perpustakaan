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
            <h3>Laporan Peminjaman</h3>
            <a href="cetak_laporan.php" class="btn btn-danger mb-3" target="_blank">Cetak PDF</a>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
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
                        // Menambahkan GROUP_CONCAT(b.gambar) untuk mendapatkan nama file gambar
                        $data = db()->query("
                            SELECT 
                                p.id, 
                                a.nama, 
                                GROUP_CONCAT(b.judul SEPARATOR ', ') AS judul_buku,
                                GROUP_CONCAT(b.gambar SEPARATOR ', ') AS gambar_buku,
                                p.tanggal_pinjam, 
                                p.tanggal_kembali, 
                                p.status,
                                COALESCE(pg.denda, 0) AS denda,
                                COALESCE(pg.keterlambatan, 0) AS keterlambatan
                            FROM peminjaman p
                            JOIN peminjaman_detail dp ON p.id = dp.id_peminjaman
                            JOIN buku b ON dp.id_buku = b.id
                            JOIN anggota a ON p.id_anggota = a.id
                            LEFT JOIN pengembalian pg ON p.id = pg.id_peminjaman
                            GROUP BY 
                                p.id, 
                                a.nama, 
                                p.tanggal_pinjam, 
                                p.tanggal_kembali, 
                                p.status,
                                pg.denda, 
                                pg.keterlambatan
                            ORDER BY p.id DESC
                        ");
                        $no = 0; foreach ($data as $row): $no++; ?>
                            <tr>
                                <td>
                                    <?php 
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
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#previewModal<?= $no ?>">Preview</button>
                                </td>
                            </tr>

                            <!-- Modal Preview -->
                            <div class="modal fade" id="previewModal<?= $no ?>" tabindex="-1" aria-labelledby="previewModalLabel<?= $no ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title" id="previewModalLabel<?= $no ?>">Detail Peminjaman</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Nama Anggota:</strong> <?= htmlspecialchars($row['nama']) ?></p>
                                            <p><strong>Tanggal Pinjam:</strong> <?= htmlspecialchars($row['tanggal_pinjam']) ?></p>
                                            <p><strong>Tanggal Kembali:</strong> <?= htmlspecialchars($row['tanggal_kembali'] ?: '-') ?></p>
                                            <p><strong>Status:</strong> <?= htmlspecialchars($row['status']) ?></p>
                                            <p><strong>Keterlambatan:</strong> <?= htmlspecialchars($row['keterlambatan']) ?> hari</p>
                                            <p><strong>Denda:</strong> Rp <?= number_format(htmlspecialchars($row['denda']), 0, ',', '.') ?></p>
                                            <hr>
                                            <h6>Detail Buku:</h6>
                                            <?php 
                                            $judul_array = explode(', ', $row['judul_buku']);
                                            $gambar_array = explode(', ', $row['gambar_buku']);
                                            
                                            for ($i = 0; $i < count($judul_array); $i++) {
                                                echo '<div class="d-flex align-items-center mb-2">';
                                                if (!empty($gambar_array[$i])) {
                                                    echo '<img src="../assets/images/buku/' . htmlspecialchars($gambar_array[$i]) . '" alt="' . htmlspecialchars($judul_array[$i]) . '" style="width: 50px; height: auto; margin-right: 10px;">';
                                                }
                                                echo '<span>' . htmlspecialchars($judul_array[$i]) . '</span>';
                                                echo '</div>';
                                            }
                                            ?>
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
