<?php
session_start();

// Proteksi session admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../login.php");
    exit();
}

include '../koneksi.php';

// 1. $koneksi → $conn
$total = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM peserta")
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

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
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0d6efd;
        }
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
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
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Admin Panel</span>
        <div class="navbar-nav ms-auto">
            <a class="nav-link active" href="dashboard.php">Dashboard</a>
            <a class="nav-link" href="peserta.php">Data Peserta</a>
            <a class="nav-link" href="../logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <!-- Greeting -->
    <div class="mb-4">
        <h4 class="fw-semibold mb-0">Selamat datang, Admin 👋</h4>
        <p class="text-muted">Kelola data peserta dari halaman ini.</p>
    </div>

    <!-- Stat card -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card p-4">
                <div class="stat-number"><?= $total ?></div>
                <div class="stat-label">Total Peserta Terdaftar</div>
            </div>
        </div>
    </div>

    <!-- Menu -->
    <div class="row g-3">
        <div class="col-md-4">
            <a href="peserta.php" class="card menu-card p-4 d-block">
                <div class="fs-3 mb-2">👥</div>
                <div class="fw-semibold">Kelola Peserta</div>
                <div class="text-muted" style="font-size:0.85rem">
                    Tambah, edit, dan hapus data peserta
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="tambah_peserta.php" class="card menu-card p-4 d-block">
                <div class="fs-3 mb-2">➕</div>
                <div class="fw-semibold">Tambah Peserta</div>
                <div class="text-muted" style="font-size:0.85rem">
                    Daftarkan peserta baru ke sistem
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="../logout.php" class="card menu-card p-4 d-block">
                <div class="fs-3 mb-2">🚪</div>
                <div class="fw-semibold">Logout</div>
                <div class="text-muted" style="font-size:0.85rem">
                    Keluar dari sesi admin
                </div>
            </a>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>