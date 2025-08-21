<?php
session_start();
include '../config/db.php'; // koneksi ke database

// Kalau sudah login langsung redirect ke dashboard
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['level'] === 'admin') {
        header("Location: ../admin/index.php");
        exit;
    } elseif ($_SESSION['user']['level'] === 'siswa') {
        header("Location: ../siswa/index.php");
        exit;
    }
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];

    // Ambil data user dari database
    $stmt = db()->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Login berhasil, simpan data user ke sesi
        $_SESSION['user'] = $user;

        // Jika siswa, pastikan ada datanya di tabel anggota
        if ($user['level'] === 'siswa') {
            $stmtAnggota = db()->prepare("SELECT id FROM anggota WHERE username = ?");
            $stmtAnggota->execute([$user['username']]);
            $anggota = $stmtAnggota->fetch(PDO::FETCH_ASSOC);

            if (!$anggota) {
                // Insert otomatis anggota baru dengan jk default 'L'
                $stmtInsert = db()->prepare("
                    INSERT INTO anggota (username, nama, jk, kelas, alamat, no_hp) 
                    VALUES (?, ?, 'L', '', '', '')
                ");
                $stmtInsert->execute([$user['username'], $user['nama']]);
            }

            header("Location: ../siswa/index.php");
        } else {
            header("Location: ../admin/index.php");
        }
        exit;
    } else {
        $error_message = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6dd5ed, #2193b0);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #333;
        }
        .login-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }
        h2 {
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 700;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .input-group {
            position: relative;
        }
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #2193b0;
            box-shadow: 0 0 0 3px rgba(33, 147, 176, 0.2);
        }
        button[type="submit"] {
            background-color: #2193b0;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-weight: 600;
        }
        button[type="submit"]:hover {
            background-color: #1a7b93;
            transform: translateY(-2px);
        }
        .error-message {
            background-color: #ffe0e0;
            color: #cc0000;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #ffb3b3;
            font-size: 14px;
        }
        .register-link {
            display: block;
            margin-top: 25px;
            color: #2193b0;
            text-decoration: none;
            font-weight: 500;
        }
        .register-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login Perpustakaan</h2>
        <?php if (!empty($error_message)): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <form action="" method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <a href="register.php" class="register-link">Daftar Akun Siswa</a>
    </div>
</body>
</html>
