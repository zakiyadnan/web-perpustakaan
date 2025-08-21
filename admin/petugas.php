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
            <h3>Tambah Petugas Baru</h3>

            <div class="card">
                <div class="card-header bg-success text-white">
                    Form Tambah Petugas
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </form>
                </div>
            </div>

            <?php
            // This alert will now appear correctly inside the main content area
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nama = trim($_POST['nama']);
                $username = trim($_POST['username']);
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

                $stmt = db()->prepare("INSERT INTO users (nama, username, password, level) VALUES (?, ?, ?, 'user')");
                $stmt->execute([$nama, $username, $password]);

                echo "<div class='alert alert-success mt-3'>Petugas berhasil ditambahkan.</div>";
            }
            ?>

        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>