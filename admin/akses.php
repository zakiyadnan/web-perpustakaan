<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';

// Logika hapus di atas sebelum tampilan
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = db()->prepare("DELETE FROM users WHERE id = ? AND level = 'user'");
    $stmt->execute([$id]);

    // Redirect kembali ke akses.php tanpa parameter
    header("Location: akses.php?deleted=1");
    exit;
}

include '../includes/header.php';
// The sidebar include is moved inside the main responsive container
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>

        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h3>Manajemen Hak Akses Petugas</h3>

            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success">Petugas berhasil dihapus.</div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Akses</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil semua user dengan level user (petugas)
                        $petugas = db()->query("SELECT * FROM users WHERE level = 'user' ORDER BY id DESC");
                        foreach ($petugas as $row):
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><span class="badge bg-primary"><?= ucfirst($row['level']) ?></span></td>
                            <td>
                                <a href="edit_petugas.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="akses.php?id=<?= $row['id'] ?>&hapus=1"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus petugas ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>