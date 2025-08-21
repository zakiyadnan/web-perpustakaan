<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_user.php'; ?>

        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h3>Data Siswa / Anggota</h3>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil data dari tabel anggota
                        $data = db()->query("SELECT * FROM anggota ORDER BY nama ASC");
                        foreach($data as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['nisn']) ?></td>
                            <td><?= htmlspecialchars($row['kelas']) ?></td>
                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                        </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>