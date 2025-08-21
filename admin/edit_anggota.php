<?php 
session_start();
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar_admin.php';

// Pastikan parameter ID tersedia
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan');window.location='anggota.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil data anggota dari database
$stmt = db()->prepare("SELECT * FROM anggota WHERE id = ?");
$stmt->execute([$id]);
$anggota = $stmt->fetch();

// Jika data anggota tidak ditemukan
if (!$anggota) {
    echo "<script>alert('Data anggota tidak ditemukan');window.location='anggota.php';</script>";
    exit;
}

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = $_POST['nama'] ?? '';
    $nisn     = $_POST['nisn'] ?? '';
    $username = $_POST['username'] ?? '';
    $jk       = $_POST['jk'] ?? '';
    $alamat   = $_POST['alamat'] ?? '';
    $no_hp    = $_POST['no_hp'] ?? '';
    $kelas    = $_POST['kelas'] ?? '';

    if ($nama && $nisn && $username && $jk && $alamat && $no_hp && $kelas) {
        $stmt = db()->prepare("UPDATE anggota SET nama=?, nisn=?, username=?, jk=?, alamat=?, no_hp=?, kelas=? WHERE id=?");
        $stmt->execute([$nama, $nisn, $username, $jk, $alamat, $no_hp, $kelas, $id]);

        echo "<script>alert('Data berhasil diperbarui');window.location='anggota.php';</script>";
        exit;
    } else {
        echo "<script>alert('Semua field harus diisi!');</script>";
    }
}
?>

<div class="container mt-4">
    <h3>Edit Data Anggota</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($anggota['nama'] ?? '') ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>NISN</label>
            <input type="text" name="nisn" value="<?= htmlspecialchars($anggota['nisn'] ?? '') ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($anggota['username'] ?? '') ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jk" class="form-control" required>
                <option value="L" <?= ($anggota['jk'] ?? '') == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="P" <?= ($anggota['jk'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required><?= htmlspecialchars($anggota['alamat'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label>No. HP</label>
            <input type="text" name="no_hp" value="<?= htmlspecialchars($anggota['no_hp'] ?? '') ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kelas</label>
            <input type="text" name="kelas" value="<?= htmlspecialchars($anggota['kelas'] ?? '') ?>" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="anggota.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
