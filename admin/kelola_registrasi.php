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
<?php include_once '../header.php'; ?>
<div class="container my-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.5px;">Kelola Registrasi Event</h2>
            <p class="text-muted small m-0">Validasi pendaftaran peserta secara manual.</p>
            <div class="mt-3 gap-2 d-flex flex-wrap">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Event</a>
                <a href="peserta.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Data Peserta</a>
                <a href="kelola_registrasi.php" class="btn btn-outline-dark btn-sm fw-semibold" style="border-radius: 8px;">Kelola Registrasi</a>
                <a href="kelola_pembayaran.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Pembayaran</a>
                <a href="kelola_admin.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Admin</a>
            </div>
        </div>
        <div>
            <a href="export_pdf.php" class="btn text-white px-4 py-2 fw-bold shadow-sm me-2" style="background-color: #E53935; border: none; border-radius: 10px; font-size: 15px;" target="_blank">📄 Export PDF</a>
            <a href="export_excel.php" class="btn text-white px-4 py-2 fw-bold shadow-sm" style="background-color: #E53935; border: none; border-radius: 10px; font-size: 15px;" target="_blank">📊 Export Excel</a>
        </div>
    </div>

    <div class="card main-card p-2">
        <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3 py-3 text-center">No</th>
                            <th  >Nama Peserta</th>
                            <th  >Event</th>
                            <th  >Waktu Daftar</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if(mysqli_num_rows($query) > 0): 
                        while($row = mysqli_fetch_assoc($query)): 
                    ?>
                    <tr>
                        <td class="fw-bold text-dark ps-3 text-center"><?= $no++; ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama']); ?></td>
                        <td  >
                            <span class="fw-bold"><?= htmlspecialchars($row['nama_event']); ?></span><br>
                            <small class="text-muted"><?= $row['jenis_event']; ?></small>
                        </td>
                        <td class="small text-muted"><?= date('d M Y, H:i', strtotime($row['tanggal_daftar'])); ?></td>
                        <td class="text-center">
                            <?php if($row['status_registrasi'] == 'Disetujui' || $row['status_registrasi'] == 'Lunas'): ?>
                                <span class="badge badge-status badge-status-success"><?= $row['status_registrasi'] == 'Lunas' ? 'Lunas' : 'Disetujui'; ?></span>
                            <?php elseif($row['status_registrasi'] == 'Menunggu Validasi'): ?>
                                <span class="badge badge-status badge-status-info">Menunggu Validasi</span>
                            <?php elseif($row['status_registrasi'] == 'Menunggu Pembayaran'): ?>
                                <span class="badge badge-status badge-status-warning">Menunggu Pembayaran</span>
                            <?php elseif($row['status_registrasi'] == 'Pembayaran Ditolak'): ?>
                                <span class="badge badge-status badge-status-danger">Pembayaran Ditolak</span>
                            <?php else: ?>
                                <span class="badge badge-status badge-status-danger">Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if($row['status_registrasi'] == 'Menunggu Pembayaran' || $row['status_registrasi'] == 'Menunggu Validasi' || $row['status_registrasi'] == 'Pembayaran Ditolak'): ?>
                                <a href="?approve=<?= $row['id_registrasi']; ?>" class="btn btn-action-edit btn-sm me-1 text-decoration-none" onclick="return confirm('Apakah kamu yakin ingin menyetujui pendaftaran ini?');">Setujui</a>
                            <?php endif; ?>
                            
                            <a href="?delete=<?= $row['id_registrasi']; ?>" class="btn btn-action-delete btn-sm text-decoration-none" onclick="return confirm('Apakah Anda yakin ingin menghapus data registrasi ini?');">Hapus</a>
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

<?php include_once '../footer.php'; ?>