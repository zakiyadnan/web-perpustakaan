<?php
session_start();
include '../config/db.php'; // Pastikan path ke file koneksi database Anda benar

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        // Siapkan statement SQL untuk mengambil user berdasarkan username
        $stmt = db()->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifikasi password jika user ditemukan
        if ($user && password_verify($password, $user['password'])) {
            // Login berhasil: Set session user
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'username' => $user['username'],
                'level' => $user['level']
            ];

            // Arahkan ke halaman sesuai level pengguna
            if ($user['level'] == 'admin') {
                header("Location: ../admin/");
            } elseif ($user['level'] == 'user') {
                header("Location: ../user/"); // Jika ada level 'user' selain admin/siswa
            } elseif ($user['level'] == 'siswa') {
                header("Location: ../siswa/");
            }
            exit; // Penting: Hentikan eksekusi script setelah redirect
        } else {
            // Login gagal: Username atau password salah
            $_SESSION['error'] = "Username atau password salah.";
            header("Location: ../index.php"); // Arahkan kembali ke index.php
            exit; // Penting: Hentikan eksekusi script setelah redirect
        }
    } catch (PDOException $e) {
        // Tangani kesalahan database
        $_SESSION['error'] = "Terjadi kesalahan database: " . $e->getMessage();
        header("Location: ../index.php"); // Arahkan kembali ke index.php
        exit; // Penting: Hentikan eksekusi script setelah redirect
    }
} else {
    // Jika script diakses langsung tanpa metode POST, arahkan ke halaman login utama
    header("Location: ../index.php");
    exit;
}
?>