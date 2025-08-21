📚 Sistem Informasi Peminjaman Buku Perpustakaan
Sistem ini dirancang untuk membantu proses administrasi perpustakaan secara digital, mulai dari manajemen buku, peminjaman, pengembalian, laporan, hingga pengelolaan denda keterlambatan.

🎯 Fitur Utama
👤 Level Admin
Manajemen buku perpustakaan

Pendaftaran dan manajemen petugas

Proses peminjaman & pengembalian buku

Pengaturan hak akses

Manajemen anggota/siswa

Laporan dan cetak laporan

👨‍💼 Level User (Petugas)
Manajemen buku

Proses peminjaman & pengembalian

Manajemen anggota

Laporan dan cetak laporan

🎓 Level Siswa
Pencarian buku

Melakukan peminjaman & pengembalian

Melihat denda dan cetak bukti pinjam

🔐 Login Default
Admin:
Username: zaky
Password: 123

User (Petugas):
Username: farhan
Password: 123

🗂️ Struktur Folder
pgsql
Copy
Edit
├── admin/
├── user/
├── siswa/
├── auth/
├── includes/
├── assets/
├── config/
├── laporan/
├── index.php
└── README.md
💻 Teknologi yang Digunakan
PHP 8+

MySQL (PDO)

Bootstrap 5

HTML, CSS, JS

📎 Catatan
Denda dihitung otomatis jika siswa mengembalikan buku melebihi batas waktu.
Rumus: Rp. 2.250 x Jumlah Hari Terlambat per Buku

Sistem ini dirancang untuk user friendly dan efisien.