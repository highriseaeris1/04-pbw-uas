<?php
// peserta/dashboard.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../koneksi.php';

// Proteksi halaman peserta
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
    <title>Dashboard Peserta - Dhikara Nirmala</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
        .peserta-navbar {
            background: #ffffff;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
            border-bottom: 1px solid #efeef0;
        }
        .logo-dot {
            background: #E53935;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg peserta-navbar py-3 mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger d-flex align-items-center text-decoration-none" href="../index.php">
            <span class="logo-dot"></span>Dhikara Nirmala
        </a>
        <div class="ms-auto d-flex align-items-center">
            <span class="me-3 small text-secondary fw-medium">Hi, <strong class="text-dark"><?= htmlspecialchars($_SESSION['nama_peserta']); ?></strong> 👋</span>
            <a class="btn btn-outline-danger btn-sm px-3 fw-semibold" href="../logout.php" style="border-radius: 8px; font-size: 13px;">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="card p-4 p-md-5 shadow-sm" style="border-radius: 16px; border: none; max-width: 600px; margin: auto;">
        <h4 class="fw-bold mb-1">Selamat Datang, <?= htmlspecialchars($_SESSION['nama_peserta']); ?>! 🎉</h4>
        <p class="text-muted small mb-4">Silakan lihat profil Anda, tiket event, atau kelola pembayaran Anda.</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="profile.php" class="btn btn-danger fw-semibold px-4" style="background-color: #E53935; border: none; border-radius: 8px;">
                Profil Saya
            </a>
            <a href="dashboard-peserta.php" class="btn btn-outline-success fw-semibold px-4" style="border-radius: 8px;">
                Tiket Saya
            </a>
            <a href="pembayaran.php" class="btn btn-outline-primary fw-semibold px-4" style="border-radius: 8px;">
                Pembayaran
            </a>
            <a href="../index.php" class="btn btn-outline-secondary fw-semibold px-4" style="border-radius: 8px;">
                Cari Event
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>