<?php
session_start();

// Cek apakah sudah login sebagai petugas
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

require '../config/db.php';
include '../includes/header.php';

// Mengambil statistik dari database
$total_buku       = db()->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$total_anggota    = db()->query("SELECT COUNT(*) FROM anggota")->fetchColumn();
$total_peminjaman = db()->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'")->fetchColumn();
$total_kembali    = db()->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'kembali'")->fetchColumn();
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_user.php'; ?>

        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Dashboard Petugas</h4>
                </div>
                <div class="card-body">
                    <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['user']['nama']) ?? 'Petugas'; ?></strong>!</p>
                    <div class="alert alert-info">
                        Gunakan menu di sidebar untuk mengelola sistem perpustakaan.
                    </div>
                </div>
            </div>

            <div class="row text-white">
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
                    <div class="card bg-warning">
                        <div class="card-body">
                            <h5>Peminjaman Aktif</h5>
                            <h2><?= $total_peminjaman ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-primary">
                        <div class="card-body">
                            <h5>Total Dikembalikan</h5>
                            <h2><?= $total_kembali ?></h2>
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
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0">Status Peminjaman</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="donutChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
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
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📌 5 Transaksi Terakhir</h5>
                </div>
                <div class="card-body">
                    <?php
                    // Mengambil 5 transaksi peminjaman terakhir, sama seperti di dashboard admin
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const primaryColor = 'rgba(100, 181, 246, 0.7)';
    const successColor = 'rgba(129, 199, 132, 0.7)';
    const warningColor = 'rgba(255, 202, 40, 0.7)';

    // Data dan Konfigurasi untuk Diagram Lingkaran Status Peminjaman
    const donutData = {
        labels: ['Dipinjam', 'Sudah Kembali'],
        datasets: [{
            label: 'Jumlah Transaksi',
            data: [<?= $total_peminjaman ?>, <?= $total_kembali ?>],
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
    
    // Data dan Konfigurasi untuk Diagram Batang Kelas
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