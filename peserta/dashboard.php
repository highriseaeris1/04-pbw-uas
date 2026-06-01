<?php
// peserta/dashboard.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../login.php");
    exit();
}

$id_peserta = $_SESSION['id_peserta'];

// Ambil data registrasi peserta
$query = mysqli_query($conn, "
    SELECT r.id_registrasi, r.status_registrasi, e.nama_event, e.tanggal, e.lokasi, e.jenis_event
    FROM registrasi r
    JOIN event e ON r.id_event = e.id_event
    WHERE r.id_peserta = '$id_peserta'
    ORDER BY e.tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
        .navbar { background: #ffffff; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg py-3">
    <div class="container">
        <span class="navbar-brand" style="color: #E53935; font-weight: 700;">Dashboard Peserta</span>
        <div class="ms-auto">
            <a href="profile.php" class="btn btn-outline-secondary btn-sm me-2">👤 Profil</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h3 class="fw-bold mb-4">Event yang Diikuti</h3>

    <div class="row">
        <?php if ($query && mysqli_num_rows($query) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($query)): ?>
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($row['nama_event']); ?></h5>
                            <p class="text-muted small mb-2">
                                📅 <?= date('d M Y', strtotime($row['tanggal'])); ?><br>
                                📍 <?= htmlspecialchars($row['lokasi']); ?>
                            </p>
                            <p class="mb-2">
                                Status: 
                                <span class="badge 
                                    <?php 
                                        if ($row['status_registrasi'] == 'Disetujui') echo 'bg-success';
                                        elseif ($row['status_registrasi'] == 'Menunggu Pembayaran') echo 'bg-warning text-dark';
                                        elseif ($row['status_registrasi'] == 'Lunas') echo 'bg-primary';
                                        else echo 'bg-secondary';
                                    ?>
                                ">
                                    <?= $row['status_registrasi']; ?>
                                </span>
                            </p>
                            <?php if ($row['jenis_event'] == 'Berbayar' && $row['status_registrasi'] == 'Menunggu Pembayaran'): ?>
                                <a href="pembayaran.php?id=<?= $row['id_registrasi']; ?>" class="btn btn-sm btn-danger">Bayar Sekarang</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Anda belum mengikuti event apapun. <a href="../index.php">Cari event di sini</a></div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
