<?php
// detail_event.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/koneksi.php';
include_once __DIR__ . '/header.php';

$id_event = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 1. Ambil data event dari database
$query = mysqli_query($conn, "SELECT * FROM event WHERE id_event = '$id_event'");
$event = mysqli_fetch_assoc($query);

if (!$event) { 
    echo "<div class='container my-5'><h3>Event tidak ditemukan.</h3></div>"; 
    include_once __DIR__ . '/footer.php';
    exit(); 
}

// novellea: changed table and column names to match registrasi
$query_pendaftar = mysqli_query($conn, "SELECT COUNT(*) as total FROM registrasi WHERE id_event = '$id_event' AND status_registrasi = 'Disetujui'");
$data_pendaftar = mysqli_fetch_assoc($query_pendaftar);
$terdaftar = $data_pendaftar['total'];
$sisa_kuota = $event['kuota'] - $terdaftar;

// Inisialisasi variabel status pendaftaran user aktif
$sudah_daftar = false;
$data_pendaftaran = null;

if (isset($_SESSION['id_peserta'])) {
    $id_peserta = $_SESSION['id_peserta'];
    // novellea: changed table to registrasi
    $cek = mysqli_query($conn, "SELECT * FROM registrasi WHERE id_event='$id_event' AND id_peserta='$id_peserta'");
    if (mysqli_num_rows($cek) > 0) {
        $sudah_daftar = true;
        $data_pendaftaran = mysqli_fetch_assoc($cek);
    }
}

// Proses ketika peserta menekan tombol Daftar
if (isset($_POST['daftar_event'])) {
    if (!isset($_SESSION['id_peserta'])) {
        echo "<script>alert('Silakan login terlebih dahulu sebagai peserta!'); window.location='login.php';</script>";
        exit();
    }
    
    // Validasi jika kuota sudah habis
    if ($sisa_kuota <= 0) {
        echo "<script>alert('Maaf, kuota pendaftaran untuk event ini sudah habis!'); window.location='detail_event.php?id=$id_event';</script>";
        exit();
    }
    
    $id_peserta = $_SESSION['id_peserta'];
    
    if (!$sudah_daftar) {
        // novellea: updated status logic to Menunggu Pembayaran and changed table/column names
        $status_registrasi = ($event['jenis_event'] == 'Gratis') ? 'Disetujui' : 'Menunggu Pembayaran';
        
        $insert = mysqli_query($conn, "INSERT INTO registrasi (id_event, id_peserta, tanggal_daftar, status_registrasi) VALUES ('$id_event', '$id_peserta', NOW(), '$status_registrasi')");
        if ($insert) {
            // novellea: automatically generate a unique ticket for free events since no payment is required.
            // we use the last inserted id from the registration table.
            if ($event['jenis_event'] == 'Gratis') {
                $id_registrasi = mysqli_insert_id($conn);
                $random_string = strtoupper(substr(md5(uniqid(rand(), true)), 0, 5));
                $kode_tiket = "TKT-{$id_event}-{$id_peserta}-{$random_string}";
                
                mysqli_query($conn, "INSERT INTO tiket_masuk (id_registrasi, kode_tiket, status_tiket) VALUES ('$id_registrasi', '$kode_tiket', 'Aktif')");
            }

            echo "<script>alert('Pendaftaran Berhasil!'); window.location='detail_event.php?id=$id_event';</script>";
            exit();
        } else {
            echo "<script>alert('Gagal mendaftar, terjadi kesalahan sistem.');</script>";
        }
    }
}
?>

<div class="container my-5">
    <div class="card p-4 border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
        <div class="row g-4">
            <div class="col-md-6">
                <?php
                $gambar = $event['gambar_event'] ? basename($event['gambar_event']) : 'default-event.jpg';
                $gambar_path = 'uploads/events/' . $gambar;
                // Fallback ke root folder uploads jika file belum dipindahkan ke subfolder
                if ($event['gambar_event'] && !file_exists(__DIR__ . '/' . $gambar_path) && file_exists(__DIR__ . '/uploads/' . $gambar)) {
                    $gambar_path = 'uploads/' . $gambar;
                }
                ?>
                <img src="<?= htmlspecialchars($gambar_path); ?>" class="img-fluid rounded shadow-sm w-100" style="border-radius: 12px; object-fit: cover; max-height: 450px; min-height: 350px;">
            </div>
            
            <div class="col-md-6 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex gap-2 mb-2">
                        <span class="badge px-3 py-2" style="background-color: #E53935; border-radius: 6px; font-weight: 600;"><?= $event['jenis_event']; ?></span>
                        
                        <?php if ($sisa_kuota <= 0): ?>
                            <span class="badge bg-secondary px-3 py-2" style="border-radius: 6px; font-weight: 600;">Kuota Habis</span>
                        <?php else: ?>
                            <span class="badge bg-success px-3 py-2" style="border-radius: 6px; font-weight: 600;">Sisa Kuota: <?= $sisa_kuota; ?> Kursi</span>
                        <?php endif; ?>
                    </div>

                    <h2 class="fw-bold text-dark" style="letter-spacing: -0.5px;"><?= $event['nama_event']; ?></h2>
                    <hr class="text-muted my-3">
                    
                    <div class="mb-4 p-3 style-info-box" style="background: #F8F9FA; border-radius: 12px;">
                        <p class="mb-2.5 d-flex align-items-center">
                            <span class="me-2">📅</span>
                            <strong class="text-secondary me-1">Tanggal:</strong> 
                            <span class="fw-semibold text-dark"><?= date('d M Y', strtotime($event['tanggal'])); ?></span>
                        </p>
                        <p class="mb-2.5 d-flex align-items-center">
                            <span class="me-2">⏰</span>
                            <strong class="text-secondary me-1">Waktu / Jam:</strong> 
                            <span class="fw-semibold text-dark"><?= date('H:i', strtotime($event['waktu'])); ?> WIB - Selesai</span>
                        </p>
                        <p class="mb-2.5 d-flex align-items-center">
                            <span class="me-2">📍</span>
                            <strong class="text-secondary me-1">Lokasi Tempat:</strong> 
                            <span class="fw-semibold text-dark"><?= htmlspecialchars($event['lokasi']); ?></span>
                        </p>
                        <p class="mb-0 d-flex align-items-center">
                            <span class="me-2">💰</span>
                            <strong class="text-secondary me-1">Harga Tiket:</strong> 
                            <span class="fw-bold ms-1" style="color: #E53935; font-size: 16px;">
                                <?= $event['jenis_event'] == 'Gratis' ? 'Gratis Tanpa Biaya' : 'Rp '.number_format($event['harga'], 0, ',', '.'); ?>
                            </span>
                        </p>
                    </div>
                    
                    <p class="text-secondary small fw-bold mb-1">DESKRIPSI LENGKAP EVENT:</p>
                    <p class="text-muted mb-4" style="font-size: 14px; line-height: 1.6; text-align: justify;"><?= nl2br($event['deskripsi']); ?></p>
                </div>
                
                <?php if ($sudah_daftar && $data_pendaftaran): ?>
                    <div class="p-3 border-0 shadow-sm mb-2" style="background-color: #E8F5E9; border-radius: 12px; border-left: 5px solid #2E7D32;">
                        <div class="d-flex align-items-center mb-2">
                            <strong class="text-success d-flex align-items-center gap-1" style="font-size: 15px;">
                                 ✓ PENDAFTARAN ANDA BERHASIL
                            </strong>
                        </div>
                        <table class="w-100 small text-dark mt-2" style="font-size: 13px; line-height: 1.8;">
                            <tr>
                                <td class="text-secondary" style="width: 40%;">Nama Pendaftar</td>
                                <td>: <strong><?= htmlspecialchars($_SESSION['nama_peserta']); ?></strong></td>
                            </tr>
                            <tr>
                                <td class="text-secondary">Waktu Transaksi</td>
                                <td>: <?= date('d M Y - H:i', strtotime($data_pendaftaran['tanggal_daftar'])); ?> WIB</td>
                            </tr>
                            <tr>
                                <td class="text-secondary">Status Validasi</td>
                                <td>: <span class="badge bg-success fw-bold text-uppercase"><?= $data_pendaftaran['status_registrasi']; ?></span></td>
                            </tr>
                        </table>
                    </div>
                <?php else: ?>
                    <form action="" method="POST" class="mt-2">
                        <?php if ($sisa_kuota <= 0): ?>
                            <button type="button" class="btn btn-secondary btn-lg w-100 py-3 fw-bold" disabled style="border-radius:10px; font-size: 16px;">Maaf, Pendaftaran Sudah Ditutup</button>
                        <?php else: ?>
                            <button type="submit" name="daftar_event" class="btn btn-danger btn-lg w-100 py-3 fw-bold" style="background-color: #E53935; border:none; border-radius:10px; font-size: 16px; box-shadow: 0 4px 12px rgba(229, 57, 53, 0.2);">Daftar Event Ini Sekarang</button>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
</div>

<?php 
include_once __DIR__ . '/footer.php';
?>
