<?php
session_start();
// Pastikan user sudah login dan levelnya adalah siswa
if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/db.php';
include '../includes/header.php';

// Ambil username dari sesi
$username_from_session = $_SESSION['user']['username'] ?? '';

// Cek apakah siswa ini sudah terdaftar di tabel anggota berdasarkan username
$stmt_check_anggota = db()->prepare("SELECT id FROM anggota WHERE username = ?");
$stmt_check_anggota->execute([$username_from_session]);
// fetchColumn() akan mengembalikan nilai kolom pertama (ID) atau FALSE jika tidak ditemukan
$id_anggota_valid = $stmt_check_anggota->fetchColumn(); 

?>

<style>
    /* Styling for the custom dropdown */
    .custom-dropdown {
        position: relative;
        width: 100%;
    }

    .dropdown-selected {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #212529;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid #ced4da;
        appearance: none;
        border-radius: 0.25rem;
        cursor: pointer;
        user-select: none;
    }
    
    .dropdown-selected::after {
        content: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        margin-left: auto;
        display: inline-block;
        width: 1em;
        height: 1em;
        vertical-align: middle;
        transition: transform 0.2s ease-in-out;
    }
    
    .dropdown-selected.open::after {
        transform: rotate(-180deg);
    }

    .dropdown-list {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 1000;
        display: none;
        width: 100%;
        padding: 0;
        margin-top: 0.125rem;
        font-size: 1rem;
        color: #212529;
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        list-style: none;
        max-height: 250px;
        overflow-y: auto;
    }

    .dropdown-list li {
        padding: 0.5rem 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .dropdown-list li:hover {
        background-color: #e9ecef;
    }

    .dropdown-list li img {
        margin-right: 10px;
    }

</style>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar_siswa.php'; ?>
        
        <main class="col-md-10 ms-sm-auto px-4 mt-4">
            <h4>Form Peminjaman Buku</h4>

            <?php if (!$id_anggota_valid): ?>
                <div class="alert alert-warning" role="alert">
                    Anda belum terdaftar sebagai anggota perpustakaan. Silakan daftar terlebih dahulu untuk dapat meminjam buku.
                    <br><br>
                    <a href="daftar_anggota.php" class="btn btn-warning">Daftar Sekarang</a>
                </div>
            <?php else: ?>
                <?php
                // Hanya query buku jika user sudah terdaftar sebagai anggota
                $buku = db()->query("SELECT id, judul, stok, gambar FROM buku WHERE stok > 0")->fetchAll(PDO::FETCH_ASSOC);
                ?>

                <form action="proses_pinjam.php" method="POST">
                    <div class="mb-3">
                        <label for="buku_display" class="form-label">Pilih Buku</label>
                        <!-- Hidden input to store the book ID -->
                        <input type="hidden" name="id_buku" id="id_buku" required>
                        
                        <!-- Custom dropdown display -->
                        <div class="custom-dropdown">
                            <div class="dropdown-selected" id="buku_display">
                                -- Pilih Buku --
                            </div>
                            <ul class="dropdown-list" id="buku_list">
                                <?php if (count($buku) > 0): ?>
                                    <?php foreach ($buku as $row): ?>
                                        <li data-id="<?= htmlspecialchars($row['id']); ?>" data-judul="<?= htmlspecialchars($row['judul']); ?>">
                                            <?php if (!empty($row['gambar'])): ?>
                                                <img src="../assets/images/buku/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>" style="width: 30px; height: auto;">
                                            <?php endif; ?>
                                            <span><?= htmlspecialchars($row['judul']); ?> (Stok: <?= htmlspecialchars($row['stok']); ?>)</span>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li class="text-muted" disabled>Tidak ada buku tersedia saat ini.</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" <?= (count($buku) == 0) ? 'disabled' : ''; ?>>Pinjam</button>
                </form>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
<script>
    // JavaScript to handle the custom dropdown functionality
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownDisplay = document.getElementById('buku_display');
        const dropdownList = document.getElementById('buku_list');
        const hiddenInput = document.getElementById('id_buku');
        const listItems = dropdownList.querySelectorAll('li');

        // Toggle the dropdown list visibility
        dropdownDisplay.addEventListener('click', function() {
            dropdownList.style.display = dropdownList.style.display === 'block' ? 'none' : 'block';
            dropdownDisplay.classList.toggle('open');
        });

        // Handle item selection
        listItems.forEach(item => {
            item.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const judul = this.getAttribute('data-judul');
                
                // Update the hidden input value
                hiddenInput.value = id;
                
                // Update the display text and image
                const img = this.querySelector('img');
                let displayHtml = '';
                if (img) {
                    displayHtml += `<img src="${img.src}" alt="${img.alt}" style="width: 30px; height: auto; margin-right: 10px;">`;
                }
                displayHtml += `<span>${judul}</span>`;
                dropdownDisplay.innerHTML = displayHtml;
                
                // Close the dropdown
                dropdownList.style.display = 'none';
                dropdownDisplay.classList.remove('open');
            });
        });

        // Close the dropdown if the user clicks outside of it
        window.addEventListener('click', function(e) {
            if (!dropdownDisplay.contains(e.target) && !dropdownList.contains(e.target)) {
                dropdownList.style.display = 'none';
                dropdownDisplay.classList.remove('open');
            }
        });
    });
</script>
