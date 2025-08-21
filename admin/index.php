<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
include '../config/db.php';
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_admin.php'; ?>

        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Dashboard Admin</h4>
                </div>
                <div class="card-body">
                    <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['user']['nama']) ?? 'Admin'; ?></strong>!</p>
                    <div class="alert alert-info">
                        Gunakan menu di sidebar untuk mengelola sistem perpustakaan.
                    </div>
                </div>
            </div>

            <div class="row text-white">
                <?php
                // Mengambil statistik dari database
                $total_buku = db()->query("SELECT COUNT(*) FROM buku")->fetchColumn();
                $total_anggota = db()->query("SELECT COUNT(*) FROM anggota")->fetchColumn();
                $total_petugas = db()->query("SELECT COUNT(*) FROM users WHERE level = 'user'")->fetchColumn();
                $total_aktif = db()->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'")->fetchColumn();
                $total_kembali = db()->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'kembali'")->fetchColumn();
                
                // Menghitung total denda dari tabel pengembalian
                $total_denda = db()->query("SELECT SUM(denda) FROM pengembalian")->fetchColumn();

                // Mengambil data anggota per kelas untuk diagram
                $kelas_data_query = db()->query("SELECT kelas, COUNT(*) AS total FROM anggota GROUP BY kelas ORDER BY kelas ASC");
                $kelas_labels = [];
                $kelas_values = [];
                while ($row = $kelas_data_query->fetch(PDO::FETCH_ASSOC)) {
                    $kelas_labels[] = $row['kelas'];
                    $kelas_values[] = $row['total'];
                }
                ?>
                <div class="col-md-3 mb-3">
                    <div class="card bg-success">
                        <div class="card-body">
                            <h5>Total Buku</h5>
                            <h2><?= $total_buku ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-info">
                        <div class="card-body">
                            <h5>Total Anggota</h5>
                            <h2><?= $total_anggota ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-secondary">
                        <div class="card-body">
                            <h5>Total Petugas</h5>
                            <h2><?= $total_petugas ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-warning">
                        <div class="card-body">
                            <h5>Transaksi Aktif</h5>
                            <h2><?= $total_aktif ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-danger">
                        <div class="card-body">
                            <h5>Total Denda</h5>
                            <h2>Rp <?= number_format($total_denda ?? 0, 0, ',', '.') ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0">Perbandingan Statistik</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0">Status Peminjaman</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="donutChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0">Jumlah Anggota per Kelas</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="kelasChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">5 Transaksi Terakhir</h5>
                </div>
                <div class="card-body">
                    <?php
                    $transaksi = db()->query("
                        SELECT 
                            p.*, 
                            a.nama AS nama_anggota,
                            COALESCE(pg.denda, 0) AS denda
                        FROM peminjaman p 
                        JOIN anggota a ON p.id_anggota = a.id
                        LEFT JOIN pengembalian pg ON p.id = pg.id_peminjaman
                        ORDER BY p.id DESC 
                        LIMIT 5
                    ")->fetchAll();
                    ?>
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Nama Anggota</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transaksi as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
                                    <td><?= $row['tanggal_pinjam'] ?></td>
                                    <td><?= $row['tanggal_kembali'] ?? '-' ?></td>
                                    <td>
                                        <span class="badge bg-<?= $row['status'] == 'dipinjam' ? 'warning' : 'success' ?>">
                                            <?= ucfirst($row['status']) ?>
                                        </span>
                                    </td>
                                    <td>Rp <?= number_format($row['denda'] ?? 0, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const primaryColor = 'rgba(100, 181, 246, 0.7)';
    const secondaryColor = 'rgba(189, 189, 189, 0.7)';
    const successColor = 'rgba(129, 199, 132, 0.7)';
    const warningColor = 'rgba(255, 202, 40, 0.7)';
    const dangerColor = 'rgba(239, 83, 80, 0.7)';

    const barData = {
        labels: ['Total Buku', 'Total Anggota', 'Total Petugas', 'Transaksi Aktif'],
        datasets: [{
            label: 'Jumlah',
            data: [<?= $total_buku ?>, <?= $total_anggota ?>, <?= $total_petugas ?>, <?= $total_aktif ?>],
            backgroundColor: [successColor, primaryColor, secondaryColor, warningColor],
            borderColor: [successColor.replace('0.7', '1'), primaryColor.replace('0.7', '1'), secondaryColor.replace('0.7', '1'), warningColor.replace('0.7', '1')],
            borderWidth: 1
        }]
    };
    const barConfig = {
        type: 'bar',
        data: barData,
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Perbandingan Statistik Perpustakaan' }
            },
            scales: { y: { beginAtZero: true } }
        }
    };
    new Chart(document.getElementById('barChart'), barConfig);

    const donutData = {
        labels: ['Dipinjam', 'Sudah Kembali'],
        datasets: [{
            label: 'Jumlah Transaksi',
            data: [<?= $total_aktif ?>, <?= $total_kembali ?>],
            backgroundColor: [warningColor, successColor],
            hoverOffset: 4
        }]
    };
    const donutConfig = {
        type: 'doughnut',
        data: donutData,
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                title: { display: true, text: 'Perbandingan Status Peminjaman' }
            }
        },
    };
    new Chart(document.getElementById('donutChart'), donutConfig);
    
    const kelasData = {
        labels: <?= json_encode($kelas_labels) ?>,
        datasets: [{
            label: 'Jumlah Anggota',
            data: <?= json_encode($kelas_values) ?>,
            backgroundColor: primaryColor,
            borderColor: primaryColor.replace('0.7', '1'),
            borderWidth: 1
        }]
    };
    const kelasConfig = {
        type: 'bar',
        data: kelasData,
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Jumlah Anggota per Kelas' }
            },
            scales: { y: { beginAtZero: true } }
        }
    };
    new Chart(document.getElementById('kelasChart'), kelasConfig);

});
</script>

<?php include '../includes/footer.php'; ?>