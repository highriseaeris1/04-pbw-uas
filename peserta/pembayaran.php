<?php
// novellea: this file handles the participant's side of payment processing.
// it displays pending payments, allows uploading proof of payment, and shows the status of past uploads.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../koneksi.php';

// novellea: redirect to login if the participant is not authenticated.
if (!isset($_SESSION['id_peserta'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../login.php';</script>";
    exit();
}

$id_peserta = $_SESSION['id_peserta'];
$nama_peserta = $_SESSION['nama_peserta'];

// novellea: handle the form submission for uploading payment proof.
if (isset($_POST['upload_bukti'])) {
    $id_registrasi = intval($_POST['id_registrasi']);
    $jumlah_bayar = intval($_POST['jumlah_bayar']);
    
    // novellea: securely handle the uploaded file using move_uploaded_file.
    $target_dir = __DIR__ . "/../uploads/payments/";
    $file_extension = strtolower(pathinfo($_FILES["bukti"]["name"], PATHINFO_EXTENSION));
    
    // novellea: generate a unique file name to avoid collisions.
    $unique_name = "bukti_{$id_registrasi}_" . time() . ".{$file_extension}";
    $target_file = $target_dir . $unique_name;
    
    // novellea: only allow image uploads to maintain safety.
    $allowed_types = ['jpg', 'jpeg', 'png'];
    
    if (in_array($file_extension, $allowed_types)) {
        if (move_uploaded_file($_FILES["bukti"]["tmp_name"], $target_file)) {
            // novellea: check if a rejected payment already exists to update it, or insert a new one.
            $cek_pembayaran = mysqli_query($conn, "SELECT id_pembayaran FROM pembayaran WHERE id_registrasi = '$id_registrasi'");
            if (mysqli_num_rows($cek_pembayaran) > 0) {
                // novellea: update existing record if the participant is re-uploading after rejection.
                $query = "UPDATE pembayaran SET jumlah_bayar = '$jumlah_bayar', bukti_pembayaran = '$unique_name', tanggal_bayar = NOW(), status_pembayaran = 'Pending' WHERE id_registrasi = '$id_registrasi'";
                mysqli_query($conn, $query);
            } else {
                // novellea: insert new record for the first time.
                $query = "INSERT INTO pembayaran (id_registrasi, jumlah_bayar, bukti_pembayaran, tanggal_bayar, status_pembayaran) VALUES ('$id_registrasi', '$jumlah_bayar', '$unique_name', NOW(), 'Pending')";
                mysqli_query($conn, $query);
            }
            
            // novellea: update the registration status to indicate it is waiting for admin validation.
            mysqli_query($conn, "UPDATE registrasi SET status_registrasi = 'Menunggu Validasi' WHERE id_registrasi = '$id_registrasi'");
            
            echo "<script>alert('Bukti pembayaran berhasil diunggah! Harap tunggu validasi admin.'); window.location='pembayaran.php';</script>";
            exit();
        } else {
            echo "<script>alert('Gagal mengunggah file. Pastikan sistem dapat menulis ke dalam folder uploads/payments/.');</script>";
        }
    } else {
        echo "<script>alert('Format file tidak didukung! Harap unggah file gambar (jpg, jpeg, png).');</script>";
    }
}

// novellea: fetch all registrations that are not free for this specific participant.
$query_pembayaran = mysqli_query($conn, "
    SELECT r.id_registrasi, r.tanggal_daftar, r.status_registrasi, e.nama_event, e.harga, p.status_pembayaran, p.id_pembayaran
    FROM registrasi r
    JOIN event e ON r.id_event = e.id_event
    LEFT JOIN pembayaran p ON r.id_registrasi = p.id_registrasi
    WHERE r.id_peserta = '$id_peserta' AND e.jenis_event = 'Berbayar'
    ORDER BY r.tanggal_daftar DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran - Dhikara Nirmala</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        /* novellea: defined clean variables and organized css properties logically */
        :root {
            --primary-red: #e53935;
            --primary-red-hover: #c62828;
            --bg-color: #f8f9fa;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
        }
        
        .navbar-custom {
            background: #ffffff;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }
        
        .card-pembayaran {
            border-radius: 12px;
            border: none;
            transition: transform 0.2s;
        }
        
        .card-pembayaran:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
        }
        
        .btn-dhikara {
            background-color: var(--primary-red);
            color: white;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-dhikara:hover {
            background-color: var(--primary-red-hover);
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom py-3 mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="../index.php">Dhikara<span style="color: #e53935;">Nirmala</span></a>
        <div class="ms-auto d-flex align-items-center">
            <span class="me-3 fw-semibold text-secondary">Hi, <?= htmlspecialchars($nama_peserta); ?>!</span>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm px-3 me-2" style="border-radius: 6px;">Dashboard</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm px-3" style="border-radius: 6px;">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0">💳 Tagihan & Pembayaran Event</h3>
    </div>

    <div class="row">
        <?php 
        if ($query_pembayaran && mysqli_num_rows($query_pembayaran) > 0) {
            while ($row = mysqli_fetch_assoc($query_pembayaran)) {
        ?>
            <div class="col-lg-6 mb-4">
                <div class="card card-pembayaran shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="fw-bold mb-1"><?= htmlspecialchars($row['nama_event']); ?></h5>
                                <span class="text-danger fw-bold">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></span>
                            </div>
                            
                            <?php 
                            // novellea: explicit if-else blocks for status badge display based on the registration status.
                            if ($row['status_registrasi'] === 'Menunggu Pembayaran') {
                                echo '<span class="badge bg-warning text-dark px-3 py-2" style="border-radius: 6px;">Belum Dibayar</span>';
                            } elseif ($row['status_registrasi'] === 'Menunggu Validasi') {
                                echo '<span class="badge bg-info text-dark px-3 py-2" style="border-radius: 6px;">Menunggu Validasi</span>';
                            } elseif ($row['status_registrasi'] === 'Lunas' || $row['status_registrasi'] === 'Disetujui') {
                                echo '<span class="badge bg-success px-3 py-2" style="border-radius: 6px;">Lunas</span>';
                            } elseif ($row['status_registrasi'] === 'Pembayaran Ditolak') {
                                echo '<span class="badge bg-danger px-3 py-2" style="border-radius: 6px;">Ditolak (Harap Unggah Ulang)</span>';
                            } else {
                                echo '<span class="badge bg-secondary px-3 py-2" style="border-radius: 6px;">' . htmlspecialchars($row['status_registrasi']) . '</span>';
                            }
                            ?>
                        </div>
                        
                        <hr class="text-muted opacity-25">
                        
                        <?php 
                        // novellea: conditionally show the upload form only if the participant is expected to pay or re-upload.
                        if ($row['status_registrasi'] === 'Menunggu Pembayaran' || $row['status_registrasi'] === 'Pembayaran Ditolak') {
                        ?>
                            <form action="" method="POST" enctype="multipart/form-data" class="mt-3">
                                <input type="hidden" name="id_registrasi" value="<?= $row['id_registrasi']; ?>">
                                <input type="hidden" name="jumlah_bayar" value="<?= $row['harga']; ?>">
                                
                                <?php if ($row['status_registrasi'] === 'Pembayaran Ditolak') { ?>
                                    <div class="alert alert-danger small p-2 mb-3">
                                        Bukti pembayaran Anda sebelumnya ditolak. Harap pastikan jumlah transfer sesuai dan struk terlihat jelas.
                                    </div>
                                <?php } ?>
                                
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Unggah Bukti Transfer (JPG/PNG)</label>
                                    <input type="file" name="bukti" class="form-control" required accept="image/jpeg, image/png, image/jpg">
                                </div>
                                <button type="submit" name="upload_bukti" class="btn btn-dhikara w-100">Kirim Bukti Pembayaran</button>
                            </form>
                        <?php 
                        } elseif ($row['status_registrasi'] === 'Menunggu Validasi') {
                        ?>
                            <div class="alert alert-info small text-center mb-0 mt-3 p-3">
                                ⏳ Bukti pembayaran Anda sedang diperiksa oleh admin. Harap tunggu beberapa saat.
                            </div>
                        <?php 
                        } elseif ($row['status_registrasi'] === 'Lunas' || $row['status_registrasi'] === 'Disetujui') {
                        ?>
                            <div class="alert alert-success small text-center mb-0 mt-3 p-3">
                                ✅ Pembayaran lunas. Tiket Anda sudah tersedia di <a href="dashboard-peserta.php" class="fw-bold text-success text-decoration-underline">Riwayat Tiket</a>.
                            </div>
                        <?php 
                        } 
                        ?>
                    </div>
                </div>
            </div>
        <?php 
            }
        } else {
        ?>
            <div class="col-12">
                <div class="alert alert-light text-center py-5 shadow-sm" style="border-radius: 12px; border: 1px dashed #ccc;">
                    <h5 class="text-muted mb-3">Tidak ada tagihan acara berbayar saat ini.</h5>
                    <a href="../index.php" class="btn btn-dhikara px-4">Jelajahi Event</a>
                </div>
            </div>
        <?php 
        } 
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
