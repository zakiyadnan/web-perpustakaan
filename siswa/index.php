<?php
session_start();
// Cek apakah sudah login sebagai siswa
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';
include '../includes/header.php';

// Ambil ID anggota dari tabel 'anggota' berdasarkan username login
$username = $_SESSION['user']['username'];
$stmtAnggota = db()->prepare("SELECT id FROM anggota WHERE username = ?");
$stmtAnggota->execute([$username]);
$anggota = $stmtAnggota->fetch(PDO::FETCH_ASSOC);

if (!$anggota) {
    // Jika belum ada data anggota, insert otomatis dengan default jk = 'L'
    $stmtInsert = db()->prepare("
        INSERT INTO anggota (username, nama, jk, kelas, alamat, no_hp) 
        VALUES (?, ?, 'L', '', '', '')
    ");
    $stmtInsert->execute([$username, $_SESSION['user']['nama']]);

    // Ambil ulang data anggota
    $stmtAnggota = db()->prepare("SELECT id FROM anggota WHERE username = ?");
    $stmtAnggota->execute([$username]);
    $anggota = $stmtAnggota->fetch(PDO::FETCH_ASSOC);
}

$id_anggota = $anggota['id'];

// Ambil riwayat peminjaman dengan detail denda, keterlambatan, dan gambar buku
$stmt = db()->prepare("
    SELECT p.id AS id_peminjaman, b.judul, b.gambar, p.tanggal_pinjam, p.tanggal_kembali, p.status,
            COALESCE(pg.keterlambatan, 0) AS keterlambatan,
            COALESCE(pg.denda, 0) AS denda
    FROM peminjaman p
    JOIN peminjaman_detail pd ON p.id = pd.id_peminjaman
    JOIN buku b ON pd.id_buku = b.id
    LEFT JOIN pengembalian pg ON p.id = pg.id_peminjaman
    WHERE p.id_anggota = ?
    ORDER BY p.id DESC
");
$stmt->execute([$id_anggota]);
$riwayat = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_siswa.php'; ?>
        
        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h4 class="mb-4">Selamat datang, <strong><?= htmlspecialchars($_SESSION['user']['nama']) ?></strong>!</h4>
            
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <strong>📚 Riwayat Peminjaman dan Pengembalian</strong>
                </div>
                <div class="card-body">
                    <?php if (count($riwayat) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Gambar Buku</th>
                                        <th>Judul Buku</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                        <th>Keterlambatan</th>
                                        <th>Denda</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($riwayat as $r): ?>
                                        <tr>
                                            <td>
                                                <?php if (!empty($r['gambar'])): ?>
                                                    <img src="../assets/images/buku/<?= htmlspecialchars($r['gambar']) ?>" 
                                                         alt="<?= htmlspecialchars($r['judul']) ?>" 
                                                         style="width: 50px; height: auto;">
                                                <?php else: ?>
                                                    <span class="text-muted">Tidak ada</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= htmlspecialchars($r['judul']) ?></td>
                                            <td><?= htmlspecialchars($r['tanggal_pinjam']) ?></td>
                                            <td><?= htmlspecialchars($r['tanggal_kembali'] ?: '-') ?></td>
                                            <td>
                                                <span class="badge bg-<?= $r['status'] === 'dipinjam' ? 'warning' : 'success' ?>">
                                                    <?= ucfirst($r['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($r['keterlambatan']) ?> hari</td>
                                            <td>Rp <?= number_format(htmlspecialchars($r['denda']), 0, ',', '.') ?></td>
                                            <td>
                                                <?php if ($r['status'] === 'dipinjam'): ?>
                                                    <a href="pengembalian.php?kembali=<?= $r['id_peminjaman'] ?>"
                                                       onclick="return confirm('Yakin ingin mengembalikan buku ini?')"
                                                       class="btn btn-sm btn-success">Kembalikan</a>
                                                <?php else: ?>
                                                    <span class="text-muted">Selesai</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">Belum ada riwayat peminjaman.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
