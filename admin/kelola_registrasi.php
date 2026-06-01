<?php
// admin/kelola_registrasi.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../koneksi.php';

// Pastikan hanya admin yang bisa mengakses halaman ini
if (!isset($_SESSION['username_admin'])) {
    header("Location: ../login.php");
    exit();
}

// ==========================================
// UPDATE: Proses Penyetujuan Pendaftaran
// ==========================================
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    // Mengubah status peserta menjadi 'Disetujui'
    $update = mysqli_query($conn, "UPDATE registrasi SET status_registrasi = 'Disetujui' WHERE id_registrasi = '$id'");
    if ($update) {
        // novellea: also generate a ticket when admin manually approves a registration
        // check if a ticket already exists to prevent duplicates
        $check_ticket = mysqli_query($conn, "SELECT id_tiket FROM tiket_masuk WHERE id_registrasi = '$id'");
        if (mysqli_num_rows($check_ticket) === 0) {
            // fetch event and participant ids to form the ticket code
            $query_reg = mysqli_query($conn, "SELECT id_event, id_peserta FROM registrasi WHERE id_registrasi = '$id'");
            if ($row_reg = mysqli_fetch_assoc($query_reg)) {
                $random_string = strtoupper(substr(md5(uniqid(rand(), true)), 0, 5));
                $kode_tiket = "TKT-{$row_reg['id_event']}-{$row_reg['id_peserta']}-{$random_string}";
                mysqli_query($conn, "INSERT INTO tiket_masuk (id_registrasi, kode_tiket, status_tiket) VALUES ('$id', '$kode_tiket', 'Aktif')");
            }
        }

        echo "<script>alert('Pendaftaran berhasil disetujui! Tiket peserta sekarang aktif.'); window.location='kelola_registrasi.php';</script>";
        exit();
    }
}

// ==========================================
// DELETE: Proses Penghapusan Data Pendaftaran
// ==========================================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete = mysqli_query($conn, "DELETE FROM registrasi WHERE id_registrasi = '$id'");
    if ($delete) {
        echo "<script>alert('Data registrasi berhasil dihapus.'); window.location='kelola_registrasi.php';</script>";
        exit();
    }
}

// READ: Mengambil data registrasi lengkap
$query = mysqli_query($conn, "
    SELECT r.id_registrasi, r.tanggal_daftar, r.status_registrasi, e.nama_event, e.jenis_event, ps.nama 
    FROM registrasi r
    JOIN event e ON r.id_event = e.id_event
    JOIN peserta ps ON r.id_peserta = ps.id_peserta
    ORDER BY r.tanggal_daftar DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Registrasi - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        body { background-color: #F8F9FA; font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body>
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark" style="letter-spacing: -0.5px;">Kelola Registrasi Event</h3>
        <div>
            <a href="export_pdf.php" class="btn btn-outline-danger me-2" target="_blank">📄 Export PDF</a>
            <a href="export_excel.php" class="btn btn-outline-success me-2" target="_blank">📊 Export Excel</a>
            <a href="dashboard.php" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
        </div>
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
                    if(mysqli_num_rows($query) > 0): 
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
                            <?php elseif($row['status_registrasi'] == 'Menunggu Validasi'): ?>
                                <span class="badge bg-info text-dark">Menunggu Validasi</span>
                            <?php elseif($row['status_registrasi'] == 'Menunggu Pembayaran'): ?>
                                <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-3 text-center">
                            <?php if($row['status_registrasi'] == 'Menunggu Pembayaran' || $row['status_registrasi'] == 'Menunggu Validasi'): ?>
                                <a href="?approve=<?= $row['id_registrasi']; ?>" class="btn btn-sm btn-success me-1" onclick="return confirm('Apakah kamu yakin ingin menyetujui pendaftaran ini?');">Setujui</a>
                            <?php endif; ?>
                            
                            <a href="?delete=<?= $row['id_registrasi']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data registrasi ini?');">Hapus</a>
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