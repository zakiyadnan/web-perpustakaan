<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: petugas.php");
    exit;
}

$id = $_GET['id'];

// Ambil data dari tabel users dengan level user
$stmt = db()->prepare("SELECT * FROM users WHERE id = ? AND level = 'user'");
$stmt->execute([$id]);
$petugas = $stmt->fetch();

if (!$petugas) {
    echo "<div class='alert alert-danger'>Petugas tidak ditemukan!</div>";
    exit;
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars($_POST['nama']);
    $username = htmlspecialchars($_POST['username']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $petugas['password'];

    $stmt = db()->prepare("UPDATE users SET nama = ?, username = ?, password = ? WHERE id = ? AND level = 'user'");
    $stmt->execute([$nama, $username, $password, $id]);

    header("Location: petugas.php");
    exit;
}
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>

        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h3>Edit Petugas</h3>
            <div class="card">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" value="<?= htmlspecialchars($petugas['nama']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" value="<?= htmlspecialchars($petugas['username']) ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password <small>(Kosongkan jika tidak diubah)</small></label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="petugas.php" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>