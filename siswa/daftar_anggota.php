<?php
session_start();
// Pastikan user sudah login dan levelnya adalah siswa
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

require '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar_siswa.php';

// Pastikan username user dari tabel users sudah tersimpan di sesi saat login
// Jika belum, Anda harus menambahkan $_SESSION['user']['username'] di auth/login.php
$username_from_session = $_SESSION['user']['username'] ?? '';

$message = '';
$message_type = '';

// Cek apakah siswa ini sudah terdaftar di tabel anggota berdasarkan username
$stmt_check_anggota = db()->prepare("SELECT id FROM anggota WHERE username = ?");
$stmt_check_anggota->execute([$username_from_session]);
$is_already_anggota = $stmt_check_anggota->fetch(PDO::FETCH_ASSOC);

if ($is_already_anggota) {
    $message = "Anda sudah terdaftar sebagai anggota perpustakaan. Anda bisa langsung meminjam buku.";
    $message_type = "info";
} else {
    // Proses pendaftaran anggota jika form disubmit
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama = $_POST['nama'] ?? '';
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
        $nisn = $_POST['nisn'] ?? '';
        $kelas = $_POST['kelas'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $no_hp = $_POST['no_hp'] ?? '';

        // Validasi sederhana: semua field wajib diisi
        if (empty($nama) || empty($jenis_kelamin) || empty($nisn) || empty($kelas) || empty($alamat) || empty($no_hp)) {
            $message = "Semua field harus diisi.";
            $message_type = "danger";
        } else {
            try {
                // Simpan data ke tabel anggota
                // Kolom 'jk' di tabel anggota kemungkinan adalah 'jenis_kelamin'
                // Kolom 'password' di tabel anggota biarkan NULL atau atur default jika tidak digunakan
                $stmt_insert_anggota = db()->prepare(
                    "INSERT INTO anggota (nama, jk, username, nisn, kelas, alamat, no_hp) VALUES (?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt_insert_anggota->execute([
                    $nama,
                    $jenis_kelamin,
                    $username_from_session, // Gunakan username dari sesi untuk menghubungkan
                    $nisn,
                    $kelas,
                    $alamat,
                    $no_hp
                ]);

                $message = "Pendaftaran anggota berhasil! Anda sekarang bisa meminjam buku.";
                $message_type = "success";
                // Redirect untuk mencegah double submit dan memperbarui status
                header("Location: daftar_anggota.php?status=success");
                exit;

            } catch (PDOException $e) {
                // Cek jika error karena duplikasi username (jika username di anggota unik)
                if ($e->getCode() == '23000') { // SQLSTATE for Integrity Constraint Violation
                    $message = "Gagal mendaftar: Username ini mungkin sudah terdaftar sebagai anggota. (Error code: " . $e->getCode() . ")";
                } else {
                    $message = "Terjadi kesalahan saat pendaftaran: " . $e->getMessage();
                }
                $message_type = "danger";
            }
        }
    }
}
?>

<div class="container mt-4">
    <h4>Form Pendaftaran Anggota Perpustakaan</h4>

    <?php if ($message): ?>
        <div class="alert alert-<?= $message_type; ?>"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if (!$is_already_anggota): ?>
        <p>Silakan lengkapi data diri Anda untuk menjadi anggota perpustakaan.</p>
        <form action="daftar_anggota.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username (dari Akun Login)</label>
                <input type="text" id="username" class="form-control" value="<?= htmlspecialchars($username_from_session); ?>" readonly>
                <small class="form-text text-muted">Username ini akan digunakan untuk menghubungkan akun login Anda dengan data anggota.</small>
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="nisn" class="form-label">NISN</label>
                <input type="text" name="nisn" id="nisn" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="kelas" class="form-label">Kelas</label>
                <input type="text" name="kelas" id="kelas" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="no_hp" class="form-label">Nomor HP</label>
                <input type="text" name="no_hp" id="no_hp" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
        </form>
    <?php else: ?>
        <a href="peminjaman.php" class="btn btn-primary mt-3">Lanjutkan ke Peminjaman Buku</a>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>