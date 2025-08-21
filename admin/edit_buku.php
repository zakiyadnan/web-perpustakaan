<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan.";
    exit;
}

$id = $_GET['id'];
$stmt = db()->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->execute([$id]);
$buku = $stmt->fetch();

if (!$buku) {
    echo "Data buku tidak ditemukan.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_buku = htmlspecialchars($_POST['kode_buku']);
    $judul = htmlspecialchars($_POST['judul']);
    $pengarang = htmlspecialchars($_POST['pengarang']);
    $tahun = htmlspecialchars($_POST['tahun']);
    $stok = htmlspecialchars($_POST['stok']);

    $gambar_buku = $buku['gambar']; // Ambil gambar lama sebagai default

    // Direktori untuk menyimpan gambar
    $target_dir = "../assets/images/buku/";

    // Proses upload gambar baru jika ada
    if (isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] == UPLOAD_ERR_OK) {
        // Hapus gambar lama jika ada
        if ($gambar_buku && file_exists($target_dir . $gambar_buku)) {
            unlink($target_dir . $gambar_buku);
        }

        // Mendapatkan ekstensi file
        $file_extension = pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION);
        // Membuat nama file unik
        $gambar_buku = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $gambar_buku;

        // Memindahkan file yang diunggah
        if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            echo "<script>alert('Gagal mengunggah gambar baru!'); window.location='edit_buku.php?id={$id}';</script>";
            exit;
        }
    }

    // Perbarui data di database
    $update = db()->prepare("UPDATE buku SET kode_buku = ?, judul = ?, pengarang = ?, tahun = ?, stok = ?, gambar = ? WHERE id = ?");
    $update->execute([$kode_buku, $judul, $pengarang, $tahun, $stok, $gambar_buku, $id]);

    header("Location: buku.php");
    exit;
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>

        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h3>Edit Buku</h3>
            <div class="card">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Kode Buku</label>
                            <input type="text" name="kode_buku" value="<?= htmlspecialchars($buku['kode_buku']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pengarang</label>
                            <input type="text" name="pengarang" value="<?= htmlspecialchars($buku['pengarang']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="tahun" value="<?= htmlspecialchars($buku['tahun']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" value="<?= htmlspecialchars($buku['stok']) ?>" class="form-control" required>
                        </div>
                        
                        <!-- Bagian untuk menampilkan dan mengganti gambar -->
                        <div class="mb-3">
                            <label class="form-label">Gambar Saat Ini</label>
                            <?php if (!empty($buku['gambar'])): ?>
                                <img src="../assets/images/buku/<?= htmlspecialchars($buku['gambar']) ?>" alt="<?= htmlspecialchars($buku['judul']) ?>" class="img-thumbnail" style="width: 150px;">
                            <?php else: ?>
                                <p>Tidak ada gambar saat ini.</p>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ganti Gambar</label>
                            <input type="file" name="gambar" class="form-control">
                            <div class="form-text">Biarkan kosong jika tidak ingin mengganti gambar.</div>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="buku.php" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
