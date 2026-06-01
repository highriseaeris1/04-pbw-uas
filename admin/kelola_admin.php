<?php
// admin/kelola_admin.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . '/../koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

// Ambil data semua admin dari database
$query = mysqli_query($conn, "SELECT * FROM admin ORDER BY id_admin DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Admin - Dhikara Nirmala</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        :root {
            --primary-red: #E53935;
            --bg-light: #F8F9FA;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: #333;
        }
        .admin-navbar {
            background: #ffffff !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
            border-bottom: 1px solid #efeef0;
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-red) !important;
            font-size: 20px;
            display: flex;
            align-items: center;
        }
        .logo-dot {
            background: var(--primary-red);
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
        }
        .main-card {
            background: #ffffff;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 24px rgba(0,0,0,0.02);
            overflow: hidden;
        }
        .table thead {
            background-color: #FFF5F5;
        }
        .table th {
            color: var(--primary-red);
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: none;
        }
        .table td {
            font-size: 15px;
            color: #495057;
            padding: 16px 12px;
        }
        .btn-action-edit {
            background-color: #FFB300;
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
            transition: all 0.2s;
        }
        .btn-action-edit:hover {
            background-color: #FF9800;
            color: white;
        }
        .btn-action-delete {
            background-color: var(--primary-red);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
            transition: all 0.2s;
        }
        .btn-action-delete:hover {
            background-color: #C62828;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg admin-navbar py-3 mb-5">
    <div class="container">
        <a class="navbar-brand text-decoration-none" href="../index.php">
            <span class="logo-dot"></span>Panel Admin Dhikara
        </a>
        <div class="ms-auto d-flex align-items-center">
            <a class="btn btn-outline-secondary btn-sm me-3 px-3 fw-semibold" href="../index.php" target="_blank" style="border-radius: 8px; font-size: 13px;">
                👁️ Pratinjau Beranda
            </a>
            <span class="me-3 small text-secondary fw-medium">Login sebagai: <strong class="text-dark"><?= htmlspecialchars($_SESSION['nama_admin']); ?></strong></span>
            <a class="btn btn-outline-danger btn-sm px-3 fw-semibold" href="../logout.php" style="border-radius: 8px; font-size: 13px;">Logout</a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.5px;">Kelola Admin</h2>
            <p class="text-muted small m-0">Tambah, ubah, atau hapus data admin sistem dengan mudah.</p>
            <div class="mt-3 gap-2 d-flex flex-wrap">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Event</a>
                <a href="peserta.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Data Peserta</a>
                <a href="kelola_registrasi.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Registrasi</a>
                <a href="kelola_pembayaran.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Pembayaran</a>
                <a href="kelola_admin.php" class="btn btn-outline-dark btn-sm fw-semibold" style="border-radius: 8px;">Kelola Admin</a>
            </div>
        </div>
        <a href="tambah_admin.php" class="btn text-white px-4 py-2 fw-bold shadow-sm" style="background-color: #E53935; border: none; border-radius: 10px; font-size: 15px;">
            + Tambah Admin Baru
        </a>
    </div>

    <div class="card main-card p-2">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3 py-3">ID</th>
                        <th>Username</th>
                        <th>Nama Admin</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="fw-bold text-dark ps-3">#<?= $row['id_admin']; ?></td>
                            <td class="text-dark"><strong><?= htmlspecialchars($row['username']); ?></strong></td>
                            <td class="text-secondary"><?= htmlspecialchars($row['nama_admin']); ?></td>
                            <td class="text-center">
                                <a href="edit_admin.php?id=<?= $row['id_admin']; ?>" class="btn btn-action-edit btn-sm me-1 text-decoration-none">Edit</a>
                                <a href="hapus_admin.php?id=<?= $row['id_admin']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus admin ini?')" class="btn btn-action-delete btn-sm text-decoration-none">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">Belum ada data admin di database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
