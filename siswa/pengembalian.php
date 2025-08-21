<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

require '../config/db.php';
include '../includes/header.php';

// Ambil ID anggota dari tabel 'anggota' berdasarkan username login
$username = $_SESSION['user']['username'];
$stmtAnggota = db()->prepare("SELECT id FROM anggota WHERE username = ?");
$stmtAnggota->execute([$username]);
$anggota = $stmtAnggota->fetch(PDO::FETCH_ASSOC);

if (!$anggota) {
    echo "<div class='container-fluid'><div class='row'><main class='col-md-10 ms-sm-auto px-4 mt-4'><div class='alert alert-danger'>Data anggota tidak ditemukan.</div></main></div></div>";
    include '../includes/footer.php';
    exit;
}

$id_anggota = $anggota['id'];

// --- Konfigurasi Denda Baru ---
$denda_per_hari = 2250;
$batas_waktu_pinjam_hari = 1;

// Proses pengembalian
if (isset($_GET['kembali']) && is_numeric($_GET['kembali'])) {
    $id_peminjaman = $_GET['kembali'];

    // Cek data peminjaman
    $stmtPeminjaman = db()->prepare("SELECT tanggal_pinjam FROM peminjaman WHERE id = ? AND id_anggota = ? AND status = 'dipinjam'");
    $stmtPeminjaman->execute([$id_peminjaman, $id_anggota]);
    $peminjaman = $stmtPeminjaman->fetch(PDO::FETCH_ASSOC);

    if ($peminjaman) {
        $tanggal_pinjam = new DateTime($peminjaman['tanggal_pinjam']);
        $tanggal_kembali = new DateTime(); // sekarang

        // Hitung tanggal jatuh tempo
        $tanggal_jatuh_tempo = clone $tanggal_pinjam;
        $tanggal_jatuh_tempo->modify("+$batas_waktu_pinjam_hari days");

        // Hitung selisih hari
        $interval = $tanggal_kembali->diff($tanggal_jatuh_tempo);
        $total_hari_terlambat = 0;

        // Keterlambatan terjadi jika tanggal kembali lebih besar dari tanggal jatuh tempo
        if ($tanggal_kembali > $tanggal_jatuh_tempo) {
            $total_hari_terlambat = $interval->days;
        }

        // Hitung denda
        $denda = $total_hari_terlambat * $denda_per_hari;

        // Update peminjaman
        $updateStmt = db()->prepare("UPDATE peminjaman SET status = 'kembali', tanggal_kembali = ? WHERE id = ?");
        $updateStmt->execute([$tanggal_kembali->format('Y-m-d H:i:s'), $id_peminjaman]);

        // Simpan ke pengembalian
        $insertStmt = db()->prepare("INSERT INTO pengembalian (id_peminjaman, tanggal_kembali, keterlambatan, denda) VALUES (?, ?, ?, ?)");
        $insertStmt->execute([$id_peminjaman, $tanggal_kembali->format('Y-m-d H:i:s'), $total_hari_terlambat, $denda]);

        // Tambahkan stok buku
        $getBuku = db()->prepare("SELECT id_buku FROM peminjaman_detail WHERE id_peminjaman = ?");
        $getBuku->execute([$id_peminjaman]);
        while ($row = $getBuku->fetch()) {
            db()->prepare("UPDATE buku SET stok = stok + 1 WHERE id = ?")->execute([$row['id_buku']]);
        }

        header("Location: pengembalian.php?success=1&denda=$denda&terlambat=$total_hari_terlambat");
        exit;
    } else {
        header("Location: pengembalian.php?error=1");
        exit;
    }
}

// Ambil riwayat peminjaman, sekarang dengan kolom gambar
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
            <h4>Riwayat Peminjaman dan Pengembalian</h4>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    Buku berhasil dikembalikan.
                    <?php if ($_GET['denda'] > 0): ?>
                        Keterlambatan: <?= htmlspecialchars($_GET['terlambat']) ?> hari.
                        Denda: Rp <?= number_format(htmlspecialchars($_GET['denda']), 0, ',', '.') ?>.
                    <?php endif; ?>
                </div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="alert alert-danger">Gagal mengembalikan buku.</div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered mt-3">
                    <thead class="table-dark">
                        <tr>
                            <th>Gambar</th> <!-- Kolom baru untuk gambar buku -->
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
                        <?php if ($riwayat): ?>
                            <?php foreach ($riwayat as $r): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($r['gambar'])): ?>
                                            <img src="../assets/images/buku/<?= htmlspecialchars($r['gambar']) ?>" alt="<?= htmlspecialchars($r['judul']) ?>" style="width: 50px; height: auto;">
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
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center">Tidak ada data peminjaman.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
