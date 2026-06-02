<?php
// novellea: this file handles the admin side of payment validation.
// it displays all pending payments, allows validation (lunas) which triggers ticket generation, or rejection.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../koneksi.php';

// novellea: secure the page to ensure only logged in admins can access it.
if (!isset($_SESSION['username_admin']) || !isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit();
}

$id_admin_aktif = $_SESSION['id_admin'];

// novellea: handle payment validation (approve) and ticket generation.
if (isset($_GET['approve'])) {
    $id_pembayaran = intval($_GET['approve']);
    
    // novellea: fetch payment details to know which registration it belongs to.
    $query_pembayaran = mysqli_query($conn, "SELECT id_registrasi FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'");
    if (mysqli_num_rows($query_pembayaran) > 0) {
        $data_pembayaran = mysqli_fetch_assoc($query_pembayaran);
        $id_registrasi = $data_pembayaran['id_registrasi'];
        
        // novellea: update the payment status to lunas and record the admin who validated it.
        mysqli_query($conn, "UPDATE pembayaran SET status_pembayaran = 'Lunas', id_admin = '$id_admin_aktif' WHERE id_pembayaran = '$id_pembayaran'");
        
        // novellea: update the registration status to lunas as well.
        mysqli_query($conn, "UPDATE registrasi SET status_registrasi = 'Lunas' WHERE id_registrasi = '$id_registrasi'");
        
        // novellea: fetch registration details to generate the unique ticket.
        $query_registrasi = mysqli_query($conn, "SELECT id_event, id_peserta FROM registrasi WHERE id_registrasi = '$id_registrasi'");
        $data_registrasi = mysqli_fetch_assoc($query_registrasi);
        
        $id_event = $data_registrasi['id_event'];
        $id_peserta = $data_registrasi['id_peserta'];
        
        // novellea: auto-generate a unique ticket code with specific format.
        $random_string = strtoupper(substr(md5(uniqid(rand(), true)), 0, 5));
        $kode_tiket = "TKT-{$id_event}-{$id_peserta}-{$random_string}";
        
        // novellea: insert the newly generated ticket into the database.
        mysqli_query($conn, "INSERT INTO tiket_masuk (id_registrasi, kode_tiket, status_tiket) VALUES ('$id_registrasi', '$kode_tiket', 'Aktif')");
        
        echo "<script>alert('Pembayaran berhasil divalidasi dan tiket telah diterbitkan.'); window.location='kelola_pembayaran.php';</script>";
        exit();
    }
}

// novellea: handle payment rejection (reject) logic.
if (isset($_GET['reject'])) {
    $id_pembayaran = intval($_GET['reject']);
    
    $query_pembayaran = mysqli_query($conn, "SELECT id_registrasi FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'");
    if (mysqli_num_rows($query_pembayaran) > 0) {
        $data_pembayaran = mysqli_fetch_assoc($query_pembayaran);
        $id_registrasi = $data_pembayaran['id_registrasi'];
        
        // novellea: update payment status to ditolak and record the admin who rejected it.
        mysqli_query($conn, "UPDATE pembayaran SET status_pembayaran = 'Ditolak', id_admin = '$id_admin_aktif' WHERE id_pembayaran = '$id_pembayaran'");
        
        // novellea: update registration status to reflect the rejection to the user.
        mysqli_query($conn, "UPDATE registrasi SET status_registrasi = 'Pembayaran Ditolak' WHERE id_registrasi = '$id_registrasi'");
        
        echo "<script>alert('Pembayaran telah ditolak. Peserta dapat mengunggah ulang bukti pembayaran.'); window.location='kelola_pembayaran.php';</script>";
        exit();
    }
}

// novellea: handle payment deletion logic including file removal.
if (isset($_GET['delete'])) {
    $id_pembayaran = intval($_GET['delete']);
    
    // novellea: retrieve the file name to delete it from the server before removing the database record.
    $query_file = mysqli_query($conn, "SELECT bukti_pembayaran FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'");
    if (mysqli_num_rows($query_file) > 0) {
        $data_file = mysqli_fetch_assoc($query_file);
        $bukti_filename = basename($data_file['bukti_pembayaran']);
        $file_path = __DIR__ . "/../uploads/payments/" . $bukti_filename;
        if (!file_exists($file_path) && file_exists(__DIR__ . "/../uploads/" . $bukti_filename)) {
            $file_path = __DIR__ . "/../uploads/" . $bukti_filename;
        }
        if (file_exists($file_path) && is_file($file_path)) {
            @unlink($file_path);
        }
    }
    
    mysqli_query($conn, "DELETE FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'");
    echo "<script>alert('Data pembayaran berhasil dihapus.'); window.location='kelola_pembayaran.php';</script>";
    exit();
}

// novellea: retrieve all payment data joining with registration, participant, and event tables.
$query = mysqli_query($conn, "
    SELECT p.id_pembayaran, p.jumlah_bayar, p.bukti_pembayaran, p.tanggal_bayar, p.status_pembayaran,
           r.id_registrasi, r.status_registrasi,
           ps.nama AS nama_peserta, e.nama_event, e.harga
    FROM pembayaran p
    JOIN registrasi r ON p.id_registrasi = r.id_registrasi
    JOIN peserta ps ON r.id_peserta = ps.id_peserta
    JOIN event e ON r.id_event = e.id_event
    ORDER BY p.tanggal_bayar DESC
");
?>
<?php include_once '../header.php'; ?>
<style>
    /* novellea: simple clear styles for the admin table view using defined variables implicitly */
    body { 
        background-color: #f8f9fa; 
        font-family: 'Poppins', sans-serif; 
    }
</style>
<div class="container my-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.5px;">Kelola Pembayaran Peserta</h2>
            <p class="text-muted small m-0">Verifikasi bukti pembayaran yang diunggah peserta.</p>
            <div class="mt-3 gap-2 d-flex flex-wrap">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Event</a>
                <a href="peserta.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Data Peserta</a>
                <a href="kelola_registrasi.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Registrasi</a>
                <a href="kelola_pembayaran.php" class="btn btn-outline-dark btn-sm fw-semibold" style="border-radius: 8px;">Kelola Pembayaran</a>
                <a href="kelola_admin.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Admin</a>
            </div>
        </div>
    </div>

    <div class="card main-card p-2">
        <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3 py-3 text-center">No</th>
                            <th  >Nama Peserta</th>
                            <th  >Event & Harga</th>
                            <th  >Waktu Transfer</th>
                            <th class="text-center">Bukti Transfer</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td class="fw-bold text-dark ps-3 text-center"><?= $no++; ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama_peserta']); ?></td>
                        <td  >
                            <span class="fw-bold"><?= htmlspecialchars($row['nama_event']); ?></span><br>
                            <small class="text-muted">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></small>
                        </td>
                        <td class="small text-muted"><?= date('d M Y, H:i', strtotime($row['tanggal_bayar'])); ?></td>
                        <td class="text-center">
                            <?php
                            $bukti = $row['bukti_pembayaran'] ? basename($row['bukti_pembayaran']) : '';
                            $bukti_path = '../uploads/payments/' . $bukti;
                            // Fallback ke root folder uploads jika file belum dipindahkan ke subfolder
                            if ($bukti && !file_exists(__DIR__ . '/' . $bukti_path) && file_exists(__DIR__ . '/../uploads/' . $bukti)) {
                                $bukti_path = '../uploads/' . $bukti;
                            }
                            ?>
                            <a href="<?= htmlspecialchars($bukti_path); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                Lihat Bukti
                            </a>
                        </td>
                        <td class="text-center">
                            <?php 
                            // novellea: explicit if-else for status badges directly indicating the payment status.
                            if ($row['status_pembayaran'] === 'Lunas') {
                                echo '<span class="badge badge-status badge-status-success">Lunas</span>';
                            } elseif ($row['status_pembayaran'] === 'Pending') {
                                echo '<span class="badge badge-status badge-status-warning">Pending</span>';
                            } else {
                                echo '<span class="badge badge-status badge-status-danger">Ditolak</span>';
                            }
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if ($row['status_pembayaran'] === 'Pending') { ?>
                                <a href="?approve=<?= $row['id_pembayaran']; ?>" class="btn btn-action-edit btn-sm me-1 text-decoration-none" onclick="return confirm('Validasi dan terbitkan tiket untuk peserta ini?');">Setujui</a>
                                <a href="?reject=<?= $row['id_pembayaran']; ?>" class="btn btn-action-delete btn-sm me-1 text-decoration-none" onclick="return confirm('Tolak bukti pembayaran ini?');">Tolak</a>
                            <?php } ?>
                            <a href="?delete=<?= $row['id_pembayaran']; ?>" class="btn btn-action-delete btn-sm text-decoration-none" onclick="return confirm('Yakin mau hapus data pembayaran ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else { 
                    ?>
                    <tr>
                        <td colspan="7" class="text-center p-5 text-muted">Belum ada data pembayaran masuk.</td>
                    </tr>
                    <?php } ?>
                </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once '../footer.php'; ?>
