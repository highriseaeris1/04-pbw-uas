<?php
// admin/dashboard.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Mundur satu folder untuk mengambil koneksi.php di root
include_once __DIR__ . '/../koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

// Proses hapus event jika tombol hapus diklik
if (isset($_GET['delete'])) {
    $id_del = intval($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM event WHERE id_event = '$id_del'");
    if ($del) {
        echo "<script>alert('Event berhasil dihapus!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus event.');</script>";
    }
}

$query = mysqli_query($conn, "SELECT * FROM event ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Dhikara Nirmala</title>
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
        /* Mengubah bar hitam jomplang menjadi putih bersih premium */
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
        /* Styling Kartu Tabel */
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
        /* Badge Jenis Event Custom */
        .badge-gratis {
            background-color: #E8F5E9;
            color: #2E7D32;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 8px;
        }
        .badge-berbayar {
            background-color: #EFEBE9;
            color: #4E342E;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 8px;
        }
        /* Tombol Aksi */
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-4">
                <li class="nav-item"><a class="nav-link text-dark fw-medium" href="dashboard.php">Kelola Event</a></li>
                <li class="nav-item"><a class="nav-link text-dark fw-medium" href="peserta.php">Data Peserta</a></li>
                <li class="nav-item"><a class="nav-link text-dark fw-medium" href="kelola_registrasi.php">Registrasi</a></li>
                <li class="nav-item"><a class="nav-link text-dark fw-medium" href="kelola_pembayaran.php">Pembayaran</a></li>
            </ul>
            <div class="d-flex align-items-center mt-3 mt-lg-0">
                <a class="btn btn-outline-secondary btn-sm me-3 px-3 fw-semibold" href="../index.php" target="_blank" style="border-radius: 8px; font-size: 13px;">
                    👁️ Pratinjau Beranda
                </a>
                <span class="me-3 small text-secondary fw-medium">Login sebagai: <strong class="text-dark"><?= htmlspecialchars($_SESSION['nama_admin']); ?></strong></span>
                <a class="btn btn-outline-danger btn-sm px-3 fw-semibold" href="../logout.php" style="border-radius: 8px; font-size: 13px;">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.5px;">Kelola Event Kampus</h2>
            <p class="text-muted small m-0">Tambah, ubah, atau hapus data event operasional dengan mudah.</p>
        </div>
        <a href="tambah_event.php" class="btn text-white px-4 py-2.5 fw-bold shadow-sm" style="background-color: #E53935; border: none; border-radius: 10px; font-size: 15px;">
            + Tambah Event Baru
        </a>
    </div>

    <div class="card main-card p-2">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3 py-3">Nama Event</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="fw-bold text-dark ps-3"><?= htmlspecialchars($row['nama_event']); ?></td>
                            <td class="text-secondary"><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                            <td>
                                <?php if ($row['jenis_event'] == 'Gratis'): ?>
                                    <span class="badge-gratis">Gratis</span>
                                <?php else: ?>
                                    <span class="badge-berbayar">Berbayar</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-dark">
                                <?= $row['jenis_event'] == 'Gratis' ? 'Rp 0' : 'Rp ' . number_format($row['harga'], 0, ',', '.'); ?>
                            </td>
                            <td class="text-center">
                                <a href="edit_event.php?id=<?= $row['id_event']; ?>" class="btn btn-action-edit btn-sm me-1 text-decoration-none">Edit</a>
                                <a href="dashboard.php?delete=<?= $row['id_event']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus event ini?')" class="btn btn-action-delete btn-sm text-decoration-none">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Belum ada data event di database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>