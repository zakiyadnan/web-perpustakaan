<?php
session_start();
include '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar_siswa.php';

$nis = $_SESSION['nis'];

$query = $pdo->prepare("SELECT * FROM denda WHERE nis = ?");
$query->execute([$nis]);
$denda = $query->fetchAll();
?>

<div class="container mt-4">
    <h4>Info Denda Anda</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Buku</th>
                <th>Terlambat</th>
                <th>Total Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($denda as $d) : ?>
                <tr>
                    <td><?= $d['judul_buku']; ?></td>
                    <td><?= $d['hari_terlambat']; ?> hari</td>
                    <td>Rp <?= number_format($d['total_denda']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
