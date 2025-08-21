<?php
session_start();
// Pastikan user adalah admin atau memiliki hak akses yang sesuai
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
include '../config/db.php';
include '../includes/header.php';

// Direktori untuk menyimpan gambar
$target_dir = "../assets/images/buku/";
$gambar_buku = null;

// Proses simpan jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul      = $_POST['judul'];
    $pengarang  = $_POST['pengarang'];
    $penerbit   = $_POST['penerbit'];
    $tahun      = $_POST['tahun'];
    $stok       = $_POST['stok'];

    // Proses upload gambar
    if (isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] == UPLOAD_ERR_OK) {
        // Pengecekan dan pembuatan direktori jika belum ada
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        // Mendapatkan ekstensi file
        $file_extension = pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION);
        // Membuat nama file unik untuk menghindari duplikasi
        $gambar_buku = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $gambar_buku;

        // Memindahkan file dari direktori sementara ke direktori tujuan
        if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            // Jika gagal upload, berikan pesan error dan hentikan proses
            $error_message = "Gagal mengunggah gambar. Pastikan folder 'buku' di dalam 'assets/images' memiliki izin tulis (write permission).";
            echo "<script>alert('{$error_message}'); window.location='tambah_buku.php';</script>";
            exit;
        }
    }

    // Generate kode_buku otomatis
    $last = db()->query("SELECT MAX(id) as maxid FROM buku")->fetch();
    $nextId = $last ? $last['maxid'] + 1 : 1;
    $kode_buku = 'BK' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

    // Simpan data ke database
    $stmt = db()->prepare("INSERT INTO buku (kode_buku, judul, pengarang, penerbit, tahun, stok, gambar)
                             VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$kode_buku, $judul, $pengarang, $penerbit, $tahun, $stok, $gambar_buku]);

    header("Location: buku.php?success=1");
    exit;
}
?>

<!-- Kontainer utama untuk sidebar dan konten -->
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar ditempatkan di kolom pertama -->
        <?php include '../includes/sidebar_admin.php'; ?>

        <!-- Konten utama (form tambah buku) ditempatkan di kolom kedua -->
        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h3 class="h2">Tambah Buku</h3>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="pengarang" class="form-label">Pengarang</label>
                    <input type="text" name="pengarang" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="penerbit" class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="tahun" class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="gambar" class="form-label">Gambar Buku</label>
                    <input type="file" name="gambar" id="gambar" class="form-control">
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="buku.php" class="btn btn-secondary">Kembali</a>
            </form>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
