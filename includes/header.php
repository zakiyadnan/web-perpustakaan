<!-- includes/header.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Perpustakaan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons (pastikan ganti 'yourkit.js' dengan kit asli jika digunakan) -->
    <!-- <script src="https://kit.fontawesome.com/yourkit.js" crossorigin="anonymous"></script> -->

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/style.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
        }
        .navbar {
            background: linear-gradient(45deg, #007bff, #0056b3);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: #fff;
        }
        .navbar-brand:hover {
            color: #e2e6ea;
        }
        .sidebar .list-group-item {
            border: none;
            border-radius: 0;
            font-weight: 500;
        }
        .sidebar .list-group-item:hover {
            background-color: #0d6efd;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="#">
                <i class="fas fa-book-reader me-2"></i> Perpustakaan Digital
            </a>
        </div>
    </nav>

    <!-- Container Start -->
    <div class="container-fluid">
        <div class="row">
