<?php
// path to the participant payment page
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../koneksi.php';

// redirect to login page if participant is not authenticated
if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../login.php");
    exit();
}

// retrieve registration id from the query parameter
$id_registrasi = isset($_GET['id']) ? intval($_GET['id']) : 0;

// fetch registration and associated event details for the logged in participant
$query = mysqli_query($conn, "
    SELECT r.*, e.nama_event, e.harga, e.jenis_event
    FROM registrasi r
    JOIN event e ON r.id_event = e.id_event
    WHERE r.id_registrasi = '$id_registrasi' AND r.id_peserta = '{$_SESSION['id_peserta']}'
");

$registrasi = mysqli_fetch_assoc($query);

// redirect to dashboard if the registration record does not exist
if (!$registrasi) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='dashboard-peserta.php';</script>";
    exit();
}

// Cek jika ukuran request melebihi post_max_size
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES)) {
    echo "<script>alert('Ukuran berkas yang diunggah melebihi batas maksimal server. Silakan kompres berkas Anda terlebih dahulu.'); window.history.back();</script>";
    exit();
}

// handle proof of payment upload form submission
if (isset($_POST['upload_bukti'])) {
    $file = $_FILES['bukti_pembayaran'];
    
    // check if the file upload encountered any errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error_code = $file['error'];
        $msg = "Gagal mengunggah file (Error: $error_code).";
        if ($error_code === UPLOAD_ERR_INI_SIZE || $error_code === UPLOAD_ERR_FORM_SIZE) {
            $msg = "Ukuran file bukti pembayaran terlalu besar! Silakan pilih file yang lebih kecil atau kompres terlebih dahulu.";
        }
        echo "<script>alert('" . addslashes($msg) . "'); window.history.back();</script>";
        exit();
    }

    // define the upload directory path
    $target_dir = __DIR__ . '/../uploads/payments/';
    
    // create the upload directory if it does not exist
    if (!is_dir($target_dir)) {
        @mkdir($target_dir, 0777, true);
    }
    
    // adjust directory permissions to prevent server access issues
    @chmod(__DIR__ . '/../uploads/payments', 0777);
    @chmod($target_dir, 0777);
    
    // verify if the target directory is writable by the web server
    if (!is_writable($target_dir)) {
        echo "<script>alert('Gagal mengunggah bukti pembayaran. Folder penyimpanan tidak dapat ditulis. Silakan hubungi administrator.'); window.history.back();</script>";
        exit();
    }
    
    // clean the uploaded filename from special characters to avoid url issues
    $clean_nama_file = preg_replace('/[^a-zA-Z0-9_.-]/', '', str_replace(' ', '_', strtolower(basename($file['name']))));
    
    // append timestamp to make the filename unique
    $nama_file = time() . '_' . $clean_nama_file;
    
    // combine directory and filename to get the target file path
    $target_file = $target_dir . $nama_file;
    
    // attempt to move the uploaded file to the target destination
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        $jumlah = $registrasi['harga'];
        
        // insert the payment record into the database with pending status
        mysqli_query($conn, "
            INSERT INTO pembayaran (id_registrasi, jumlah_bayar, bukti_pembayaran, status_pembayaran, tanggal_bayar)
            VALUES ('$id_registrasi', '$jumlah', '$nama_file', 'Pending', NOW())
        ");
        
        // update the registration status to waiting validation
        mysqli_query($conn, "
            UPDATE registrasi
            SET status_registrasi = 'Menunggu Validasi'
            WHERE id_registrasi = '$id_registrasi'
        ");
        
        echo "<script>alert('Bukti pembayaran berhasil diunggah! Tunggu verifikasi admin.'); window.location='dashboard-peserta.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal menyimpan berkas ke server. Silakan coba lagi atau hubungi administrator.'); window.history.back();</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Event</title>
    <link rel="shortcut icon" href="../favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg py-3" style="background-color: #ffffff; box-shadow: 0 2px 15px rgba(0,0,0,0.05);">
    <div class="container">
        <span class="navbar-brand" style="color: #E53935; font-weight: 700;">💳 Pembayaran</span>
        <div class="ms-auto">
            <a href="dashboard-peserta.php" class="btn btn-outline-secondary btn-sm">← Kembali</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card border-0 shadow" style="border-radius: 12px;">
                <div class="card-body p-5">
                    <h3 class="fw-bold mb-4">Pembayaran Event</h3>

                    <div class="alert alert-info mb-4">
                        <strong>Event:</strong> <?= htmlspecialchars($registrasi['nama_event']); ?><br>
                        <strong>Harga:</strong> Rp <?= number_format($registrasi['harga'], 0, ',', '.'); ?>
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Upload Bukti Pembayaran</label>
                            <input type="file" name="bukti_pembayaran" class="form-control py-3" accept="image/*,.pdf" required style="border-radius: 8px;">
                            <small class="text-muted">Format: JPG, PNG, atau PDF</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Petunjuk Pembayaran</label>
                            <div class="alert alert-light p-3" style="border-left: 4px solid #E53935;">
                                <small>
                                    1. Lakukan transfer ke rekening admin yang ditentukan<br>
                                    2. Ambil screenshot/foto bukti pembayaran<br>
                                    3. Upload bukti di form ini<br>
                                    4. Tunggu verifikasi admin (biasanya dalam 1x24 jam)<br>
                                    5. Tiket akan dikirim setelah pembayaran disetujui
                                </small>
                            </div>
                        </div>

                        <button type="submit" name="upload_bukti" class="btn btn-danger w-100 py-3 fw-bold" style="background-color: #E53935;">
                            Upload Bukti Pembayaran
                        </button>
                    </form>

                    <hr class="my-4">

                    <a href="dashboard-peserta.php" class="btn btn-outline-secondary w-100">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
