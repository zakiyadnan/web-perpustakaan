<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';
include '../includes/header.php';
?>
<style>
    /* Styling dasar untuk kartu buku */
    .book-card .card-img-top {
        height: 250px; /* Tinggi gambar yang konsisten */
        object-fit: cover; /* Memastikan gambar pas di dalam container tanpa terdistorsi */
        transition: transform 0.3s ease; /* Transisi halus untuk efek hover */
    }

    .book-card .card-img-top:hover {
        transform: scale(1.05); /* Gambar sedikit membesar saat kursor di atasnya */
    }

    .book-card {
        overflow: hidden; /* Mengatasi gambar yang membesar saat hover */
        border-radius: 8px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_user.php'; ?>

        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h3 class="mb-4">📚 Koleksi Buku</h3>
            <div class="row">
                <?php
                $data = db()->query("SELECT * FROM buku ORDER BY id DESC");
                foreach($data as $buku): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm book-card">
                        <?php if (!empty($buku['gambar'])): ?>
                            <img src="../assets/images/buku/<?= htmlspecialchars($buku['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($buku['judul']) ?>">
                        <?php else: ?>
                            <!-- Tampilkan placeholder jika tidak ada gambar -->
                            <img src="https://placehold.co/400x250/EAEAEA/808080?text=Gambar+Tidak+Tersedia" class="card-img-top" alt="Placeholder">
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <h5 class="card-title text-primary"><?= htmlspecialchars($buku['judul']) ?></h5>
                            <p class="card-text mb-1"><strong>Pengarang:</strong> <?= htmlspecialchars($buku['pengarang']) ?></p>
                            <p class="card-text mb-1"><strong>Penerbit:</strong> <?= htmlspecialchars($buku['penerbit'] ?? '-') ?></p>
                            <p class="card-text"><strong>Stok:</strong> <?= (int)$buku['stok'] ?> buku</p>
                        </div>
                        <div class="card-footer text-end bg-white border-top-0">
                            <span class="badge bg-<?= $buku['stok'] > 0 ? 'success' : 'danger' ?>">
                                <?= $buku['stok'] > 0 ? 'Tersedia' : 'Kosong' ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
