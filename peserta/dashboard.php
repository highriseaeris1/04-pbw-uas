<?php
session_start();

if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
        }
        .navbar-brand {
            font-weight: 600;
        }
        .menu-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.2s;
            text-decoration: none;
            color: inherit;
        }
        .menu-card:hover {
            transform: translateY(-3px);
            color: inherit;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <span class="navbar-brand">Portal Peserta</span>
        <div class="navbar-nav ms-auto">
            <a class="nav-link active" href="dashboard.php">Dashboard</a>
            <a class="nav-link" href="profile.php">Profil Saya</a>
            <a class="nav-link" href="../logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <!-- Greeting -->
    <div class="mb-4">
        <h4 class="fw-semibold mb-0">
            Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?> 👋
        </h4>
        <p class="text-muted">Kelola profil dan informasi akun kamu di sini.</p>
    </div>

    <!-- Menu cards -->
    <div class="row g-3">
        <div class="col-md-4">
            <a href="profile.php" class="card menu-card p-4 d-block">
                <div class="fs-3 mb-2">👤</div>
                <div class="fw-semibold">Profil Saya</div>
                <div class="text-muted" style="font-size:0.85rem">
                    Lihat dan edit data profil kamu
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="profile.php?edit=1" class="card menu-card p-4 d-block">
                <div class="fs-3 mb-2">✏️</div>
                <div class="fw-semibold">Edit Profil</div>
                <div class="text-muted" style="font-size:0.85rem">
                    Perbarui informasi dan password akun
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="../logout.php" class="card menu-card p-4 d-block">
                <div class="fs-3 mb-2">🚪</div>
                <div class="fw-semibold">Logout</div>
                <div class="text-muted" style="font-size:0.85rem">
                    Keluar dari sesi peserta
                </div>
            </a>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>