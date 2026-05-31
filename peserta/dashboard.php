<?php
// admin/dashboard.php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include_once __DIR__ . '/../koneksi.php'; // Mundur satu folder langsung ketemu koneksi.php

if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

$query = mysqli_query($conn, "SELECT * FROM event ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Dhikara Nirmala</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
        .admin-nav { background: #ffffff; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .logo-dot { background: #E53935; width: 14px; height: 14px; border-radius: 50%; display: inline-block; margin-right: 10px; }
        .table-card { background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: none; }
        .thead-dhikara { background: #FFF5F5; color: #E53935; }
    </style>
</head>
<body>

<nav class="navbar admin-nav py-3 mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger d-flex align-items-center text-decoration-none" href="../index.php">
            <span class="logo-dot"></span> Panel Admin Dhikara
        </a>
        <div class="d-flex align-items-center">
            <span class="me-3 small fw-semibold text-secondary">Hi, <?= $_SESSION['nama_admin']; ?> 👋</span>
            <a class="btn btn-sm btn-outline-danger px-3" href="../logout.php" style="border-radius:8px;">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kelola Event Kampus (CRUD)</h3>
            <p class="text-muted small mb-0">Halaman pengelolaan konten event aktif</p>
        </div>
        <a href="tambah_event.php" class="btn btn-danger px-4" style="background-color: #E53935; border:none; border-radius:8px; font-weight:600;">+ Tambah Event Baru</a>
    </div>

    <div class="card table-card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="thead-dhikara">
                    <tr>
                        <th class="py-3">Nama Event</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td class="fw-bold text-secondary"><?= $row['nama_event']; ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                        <td><span class="badge bg-secondary px-2 py-1"><?= $row['jenis_event']; ?></span></td>
                        <td class="fw-bold text-dark">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <a href="edit_event.php?id=<?= $row['id_event']; ?>" class="btn btn-sm btn-warning text-white fw-semibold px-3 me-1" style="border-radius:6px; background-color: #FFB300; border:none;">Edit</a>
                            <a href="dashboard.php?delete=<?= $row['id_event']; ?>" onclick="return confirm('Hapus event ini?')" class="btn btn-sm btn-danger fw-semibold px-3" style="border-radius:6px; background-color: #E53935; border:none;">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>