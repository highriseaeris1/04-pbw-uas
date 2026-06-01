<?php
// admin/kelola_registrasi.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Mundur satu folder untuk panggil koneksi
include_once __DIR__ . '/../koneksi.php';

// Proteksi: Hanya admin yang boleh masuk sini
if (!isset($_SESSION['username_admin'])) {
    header("Location: ../login.php");
    exit();
}

// ========================================================
// novellea: Removed approve/reject logic as free events are auto-approved 
// and paid events are handled in kelola_pembayaran.php
// ========================================================

// ========================================================
// 3. DELETE: Logika Hapus Data
// ========================================================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // novellea: changed table to registrasi
    $delete = mysqli_query($conn, "DELETE FROM registrasi WHERE id_registrasi = '$id'");
    if ($delete) {
        echo "<script>alert('Data registrasi berhasil dihapus.'); window.location='kelola_registrasi.php';</script>";
        exit();
    }
}

// ========================================================
// 4. READ: Ambil Data Pendaftar (JOIN 3 Tabel)
// ========================================================
// Kita gabungkan tabel registrasi, event, dan peserta biar namanya muncul (bukan cuma ID)
// novellea: changed table to registrasi and updated column names
$query = mysqli_query($conn, "
    SELECT p.id_registrasi, p.tanggal_daftar, p.status_registrasi, e.nama_event, e.jenis_event, ps.nama 
    FROM registrasi p
    JOIN event e ON p.id_event = e.id_event
    JOIN peserta ps ON p.id_peserta = ps.id_peserta
    ORDER BY p.tanggal_daftar DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Registrasi - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #F8F9FA; font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Kelola Registrasi Peserta</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #E53935; color: white;">
                    <tr>
                        <th class="p-3 text-center">No</th>
                        <th class="p-3">Nama Peserta</th>
                        <th class="p-3">Event</th>
                        <th class="p-3">Waktu Daftar</th>
                        <th class="p-3 text-center">Status</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if($query && mysqli_num_rows($query) > 0): 
                        while($row = mysqli_fetch_assoc($query)): 
                    ?>
                    <tr>
                        <td class="p-3 text-center"><?= $no++; ?></td>
                        <td class="p-3 fw-semibold"><?= htmlspecialchars($row['nama']); ?></td>
                        <td class="p-3">
                            <span class="fw-bold"><?= htmlspecialchars($row['nama_event']); ?></span><br>
                            <small class="text-muted"><?= $row['jenis_event']; ?></small>
                        </td>
                        <td class="p-3 small text-muted"><?= date('d M Y, H:i', strtotime($row['tanggal_daftar'])); ?></td>
                        <td class="p-3 text-center">
                            <?php if($row['status_registrasi'] == 'Disetujui'): ?>
                                <span class="badge bg-success">Disetujui</span>
                            <?php elseif($row['status_registrasi'] == 'Menunggu Pembayaran'): ?>
                                <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                            <?php elseif($row['status_registrasi'] == 'Lunas'): ?>
                                <span class="badge bg-primary">Lunas</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-3 text-center">
                            <a href="?delete=<?= $row['id_registrasi']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin mau hapus data ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                    <tr>
                        <td colspan="6" class="text-center p-5 text-muted">Belum ada peserta yang mendaftar.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>