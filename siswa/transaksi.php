<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar_siswa.php';

// Ambil username dari sesi
$username_from_session = $_SESSION['user']['username'] ?? '';

// Cek dan ambil ID anggota yang valid dari tabel 'anggota'
$id_anggota_valid = null;
try {
    $stmt_check_anggota = db()->prepare("SELECT id FROM anggota WHERE username = ?");
    $stmt_check_anggota->execute([$username_from_session]);
    $anggota_data = $stmt_check_anggota->fetch(PDO::FETCH_ASSOC);

    if ($anggota_data) {
        $id_anggota_valid = $anggota_data['id']; // Ini adalah ID yang benar dari tabel 'anggota'
    } else {
        // Jika data anggota tidak ditemukan, mungkin ada masalah dengan data atau user belum daftar
        // Anda bisa mengarahkan user atau menampilkan pesan
        echo "<div class='container mt-4'><div class='alert alert-warning'>Data anggota tidak ditemukan untuk user ini. Silakan hubungi admin atau daftar sebagai anggota jika belum.</div></div>";
        include '../includes/footer.php';
        exit;
    }
} catch (PDOException $e) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Terjadi kesalahan database saat mengambil data anggota: " . $e->getMessage() . "</div></div>";
    include '../includes/footer.php';
    exit;
}

// Ambil data peminjaman user menggunakan id_anggota_valid
$data = db()->prepare("
    SELECT p.*, b.judul
    FROM peminjaman p
    JOIN peminjaman_detail pd ON p.id = pd.id_peminjaman
    JOIN buku b ON pd.id_buku = b.id
    WHERE p.id_anggota = ?
    ORDER BY p.id DESC
");
$data->execute([$id_anggota_valid]); // Gunakan id_anggota_valid di sini
?>

<div class="container mt-4">
    <h3>Riwayat Transaksi Peminjaman</h3>
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Berhasil meminjam buku.</div>
    <?php endif; ?>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($data->rowCount() > 0): // Cek apakah ada data ?>
                <?php foreach ($data as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal_pinjam']) ?></td>
                        <td><?= $row['tanggal_kembali'] ? htmlspecialchars($row['tanggal_kembali']) : '-' ?></td>
                        <td>
                            <span class="badge bg-<?= $row['status'] == 'dipinjam' ? 'warning' : 'success' ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">Tidak ada riwayat peminjaman ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>