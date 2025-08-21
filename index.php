<?php
session_start();

// Redirect jika sudah login
if (isset($_SESSION['user']['level'])) {
    if ($_SESSION['user']['level'] == 'admin') header("Location: admin/");
    elseif ($_SESSION['user']['level'] == 'user') header("Location: user/");
    elseif ($_SESSION['user']['level'] == 'siswa') header("Location: siswa/");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero {
            background: linear-gradient(90deg, #007bff, #00c6ff);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        .login-box {
            max-width: 420px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        footer {
            margin-top: 60px;
            background: #343a40;
            color: white;
            padding: 20px 0;
        }

        /* --- Gaya Kustom untuk Input dan Toggle Password --- */
        /* Ini memastikan spasi dan posisi yang tepat untuk ikon mata */
        .input-group-custom {
            position: relative;
            margin-bottom: 1rem; /* Meniru spasi mb-3 Bootstrap */
        }
        .input-group-custom .form-control {
            padding-right: 3rem; /* Memberi ruang untuk ikon mata */
        }
        .password-toggle {
            position: absolute;
            right: 15px; /* Sesuaikan posisi kanan */
            top: 70%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d; /* Warna teks abu-abu Bootstrap */
            font-size: 1.1rem; /* Ukuran ikon sedikit lebih besar */
            z-index: 10; /* Pastikan ikon bisa diklik di atas input */
        }
        .form-label {
            font-weight: 600;
            color: #343a40;
        }
        .alert {
            margin-bottom: 1rem;
        }
        .btn-outline-primary {
            border-width: 2px;
            font-weight: 500;
        }
        /* Gaya untuk pesan sukses, konsisten dengan register_siswa.php */
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }

        /* Coba sembunyikan ikon password bawaan Chrome */
        /* Perhatian: Ini mungkin tidak selalu berhasil atau bisa berubah seiring update browser */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none !important;
        }
        input[type="password"]::-webkit-contacts-auto-fill-button {
            visibility: hidden;
            display: none !important;
            pointer-events: none;
            position: absolute;
            right: 0;
        }
        input[type="password"]::-webkit-credentials-auto-fill-button {
            visibility: hidden;
            display: none !important;
            pointer-events: none;
            position: absolute;
            right: 0;
        }
        /* Akhir dari percobaan sembunyikan ikon bawaan browser */
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">Perpustakaan</a>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>Selamat Datang di Perpustakaan Digital</h1>
        <p>Pinjam dan Kelola Buku dengan Mudah</p>
    </div>
</section>

<div class="login-box">
    <h4 class="text-center mb-3">Login Akun</h4>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error'];
            unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success_message'];
            unset($_SESSION['success_message']); ?>
        </div>
    <?php endif; ?>

    <form action="auth/proses_login.php" method="POST">
        <div class="mb-3">
            <label for="username_login" class="form-label">Username</label>
            <input type="text" name="username" id="username_login" class="form-control" required placeholder="Masukkan username"
                   value="" autocomplete="off" spellcheck="false"> </div>

        <div class="input-group-custom">
            <label for="password_login" class="form-label">Password</label>
            <input type="password" name="password" id="password_login" class="form-control" required placeholder="Masukkan password"
                   value="" autocomplete="new-password" spellcheck="false" data-lpignore="true"> <span class="password-toggle" onclick="togglePasswordVisibility('password_login')">
                <i class="fas fa-eye"></i>
            </span>
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-3">Login</button>
    </form>

    <div class="text-center mt-3">
        <p>Belum punya akun?</p>
        <a href="auth/register.php" class="btn btn-outline-primary">Daftar sebagai Siswa</a>
    </div>
</div>

<footer class="text-center">
    <div class="container">
        <p>&copy; <?= date('Y') ?> Perpustakaan Digital. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Fungsi JavaScript untuk tampil/sembunyikan password
    function togglePasswordVisibility(id) {
        const passwordField = document.getElementById(id);
        const toggleIcon = passwordField.nextElementSibling.querySelector('i');

        if (passwordField.type === "password") {
            passwordField.type = "text";
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = "password";
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // JavaScript untuk mengosongkan input setelah halaman dimuat (pendekatan lebih agresif)
    window.addEventListener('load', function() {
        document.getElementById('username_login').value = '';
        document.getElementById('password_login').value = '';
        setTimeout(function() {
            document.getElementById('username_login').value = '';
            document.getElementById('password_login').value = '';
        }, 100);
    });
</script>
</body>
</html>