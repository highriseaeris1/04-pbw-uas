<?php
// peserta/dashboard-peserta.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../koneksi.php'; 

// Proteksi halaman: Jika belum login sebagai peserta, tendang ke halaman login
if (!isset($_SESSION['id_peserta'])) { 
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../login.php';</script>";
    exit(); 
}

$id_peserta_aktif = $_SESSION['id_peserta'];
$nama_peserta_aktif = $_SESSION['nama_peserta'];

// DELETE: Membatalkan Pendaftaran
if (isset($_GET['batalkan'])) {
    $id_daftar = intval($_GET['batalkan']);
    
    // Validasi ketat: pastikan peserta hanya bisa menghapus datanya sendiri dengan nama kolom yang baru
    $batal = mysqli_query($conn, "DELETE FROM registrasi WHERE id_registrasi = '$id_daftar' AND id_peserta = '$id_peserta_aktif'");
    
    if ($batal) {
        echo "<script>alert('Pendaftaran berhasil dibatalkan.'); window.location='dashboard-peserta.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal membatalkan pendaftaran.');</script>";
    }
}

// READ: Ambil Riwayat Pendaftaran
$query_riwayat = mysqli_query($conn, "
    SELECT p.id_registrasi, p.tanggal_daftar, p.status_registrasi, e.nama_event, e.tanggal, e.waktu, e.lokasi, e.jenis_event, t.kode_tiket, t.id_tiket 
    FROM registrasi p
    JOIN event e ON p.id_event = e.id_event
    LEFT JOIN tiket_masuk t ON p.id_registrasi = t.id_registrasi
    WHERE p.id_peserta = '$id_peserta_aktif'
    ORDER BY p.tanggal_daftar DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya - Dhikara Nirmala</title>
    <link rel="shortcut icon" href="../favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
        .navbar-custom { background: #ffffff; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .card-tiket { border-radius: 12px; border: none; transition: transform 0.2s; }
        .card-tiket:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }
        .btn-dhikara { background-color: #E53935; color: white; border-radius: 8px; font-weight: 500; }
        .btn-dhikara:hover { background-color: #C62828; color: white; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom py-3 mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="../index.php">Dhikara<span style="color: #E53935;">Nirmala</span></a>
        <div class="ms-auto d-flex align-items-center">
            <span class="me-3 fw-semibold text-secondary">Hi, <?= htmlspecialchars($nama_peserta_aktif); ?>!</span>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm px-3" style="border-radius: 6px;">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">🎟️ Tiket & Riwayat Event</h3>
        <a href="../index.php" class="btn btn-dhikara px-4">Cari Event Lain</a>
    </div>

    <div class="row">
        <?php 
        if($query_riwayat && mysqli_num_rows($query_riwayat) > 0): 
            while($row = mysqli_fetch_assoc($query_riwayat)): 
        ?>
            <div class="col-lg-6 mb-4">
                <div class="card card-tiket shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="fw-bold mb-1"><?= htmlspecialchars($row['nama_event']); ?></h5>
                                <span class="badge bg-light text-dark border"><?= $row['jenis_event']; ?></span>
                            </div>
                            
                            <!-- Label Status Pendaftaran -->
                            <?php if($row['status_registrasi'] == 'Disetujui'): ?>
                                <span class="badge bg-success px-3 py-2" style="border-radius: 6px;">Disetujui</span>
                            <?php elseif($row['status_registrasi'] == 'Lunas'): ?>
                                <span class="badge bg-primary px-3 py-2" style="border-radius: 6px;">Lunas</span>
                            <?php elseif($row['status_registrasi'] == 'Menunggu Validasi'): ?>
                                <span class="badge bg-info text-dark px-3 py-2" style="border-radius: 6px;">Menunggu Validasi</span>
                            <?php elseif($row['status_registrasi'] == 'Menunggu Pembayaran'): ?>
                                <span class="badge bg-warning text-dark px-3 py-2" style="border-radius: 6px;">Menunggu Pembayaran</span>
                            <?php elseif($row['status_registrasi'] == 'Pembayaran Ditolak'): ?>
                                <span class="badge bg-danger px-3 py-2" style="border-radius: 6px;">Pembayaran Ditolak</span>
                            <?php else: ?>
                                <span class="badge bg-secondary px-3 py-2" style="border-radius: 6px;"><?= htmlspecialchars($row['status_registrasi']); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="text-muted small mb-3">
                            <div class="mb-1"><strong>📅 Waktu Acara:</strong> <?= date('d M Y', strtotime($row['tanggal'])); ?> - Pukul <?= $row['waktu']; ?> WIB</div>
                            <div><strong>📍 Lokasi:</strong> <?= htmlspecialchars($row['lokasi']); ?></div>
                        </div>
                        
                        <hr class="text-muted opacity-25">
                        
                        <?php 
                        // Tampilkan tiket jika sudah dibuat
                        if (!empty($row['kode_tiket'])) { 
                        ?>
                            <div class="mb-3 p-2 text-center" style="background-color: #f1f8e9; border: 1px dashed #7cb342; border-radius: 8px;">
                                <span class="small text-muted d-block mb-1">KODE TIKET MASUK:</span>
                                <strong class="fs-5 text-success" style="letter-spacing: 2px;"><?= htmlspecialchars($row['kode_tiket']); ?></strong>
                                <div class="mt-2">
                                    <a href="cetak_tiket.php?id_tiket=<?= $row['id_tiket']; ?>" class="btn btn-sm btn-success px-3" style="border-radius: 6px;" target="_blank">Download PDF</a>
                                </div>
                            </div>
                        <?php 
                        } elseif ($row['jenis_event'] == 'Berbayar' && ($row['status_registrasi'] == 'Menunggu Pembayaran' || $row['status_registrasi'] == 'Pembayaran Ditolak')) { 
                        ?>
                            <div class="mb-3 p-3 text-center" style="background-color: #fff3cd; border: 1px dashed #ffc107; border-radius: 8px;">
                                <span class="small text-dark d-block mb-2"><strong>Pembayaran Diperlukan:</strong> Silakan kirim bukti pembayaran transfer Anda</span>
                                <a href="pembayaran.php?id=<?= $row['id_registrasi']; ?>" class="btn btn-sm btn-warning text-dark px-3 fw-bold" style="border-radius: 6px;">Kirim Bukti Pembayaran</a>
                            </div>
                        <?php 
                        } elseif ($row['jenis_event'] == 'Berbayar' && $row['status_registrasi'] == 'Menunggu Validasi') { 
                        ?>
                            <div class="mb-3 p-3 text-center" style="background-color: #e0f7fa; border: 1px dashed #00acc1; border-radius: 8px;">
                                <span class="small text-dark d-block mb-1">Bukti pembayaran telah dikirim</span>
                                <span class="small text-muted">Sedang diverifikasi oleh admin</span>
                            </div>
                        <?php } ?>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted" style="font-size: 11px;">Didaftarkan: <?= date('d M Y, H:i', strtotime($row['tanggal_daftar'])); ?></span>
                            
                            <!-- PERBAIKAN PENTING: Tombol Batalkan hanya muncul jika status Menunggu Pembayaran -->
                            <?php if($row['status_registrasi'] == 'Menunggu Pembayaran'): ?>
                                <a href="?batalkan=<?= $row['id_registrasi']; ?>" class="btn btn-outline-danger btn-sm px-3" onclick="return confirm('Apakah kamu yakin ingin membatalkan pendaftaran event ini?');" style="border-radius: 6px;">Batalkan</a>
                            <?php else: ?>
                                <button class="btn btn-light btn-sm px-3 text-muted" disabled style="border-radius: 6px; font-size: 12px;">Tidak bisa dibatalkan</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
            endwhile; 
        else: 
        ?>
            <div class="col-12">
                <div class="alert alert-light text-center py-5 shadow-sm" style="border-radius: 12px; border: 1px dashed #ccc;">
                    <h5 class="text-muted mb-3">Belum ada tiket event.</h5>
                    <a href="../index.php" class="btn btn-dhikara px-4">Jelajahi Event Sekarang</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>