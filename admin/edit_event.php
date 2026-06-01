<?php
// admin/edit_event.php
if (session_status() == PHP_SESSION_NONE) { 
    session_start(); 
}
include_once __DIR__ . '/../koneksi.php'; // Mundur satu folder untuk mengambil koneksi database

// Proteksi halaman: Jika bukan admin, tendang kembali ke halaman login
if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

// Mengambil ID event yang akan diedit dari URL
$id_event = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query untuk mengambil data lama event tersebut dari database
$query = mysqli_query($conn, "SELECT * FROM event WHERE id_event = '$id_event'");
$data = mysqli_fetch_assoc($query);

// Jika data event tidak ditemukan di database, kembalikan ke dashboard
if (!$data) {
    echo "<script>alert('Data event tidak ditemukan!'); window.location='dashboard.php';</script>";
    exit();
}

// Proses Logika ketika tombol "Update Event" diklik
if (isset($_POST['update_event'])) {
    $nama_event  = mysqli_real_escape_string($conn, $_POST['nama_event']);
    $tanggal     = $_POST['tanggal'];
    $waktu       = $_POST['waktu'];
    $lokasi      = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $kuota       = intval($_POST['kuota']);
    $jenis_event = $_POST['jenis_event'];
    $harga       = intval($_POST['harga']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Proses pemeriksaan gambar baru
    $gambar = $_FILES['gambar_event']['name'];
    if ($gambar != "") {
        $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');
        $x = explode('.', $gambar);
        $ekstensi = strtolower(end($x));
        $file_tmp = $_FILES['gambar_event']['tmp_name'];
        
        // Mengubah nama file baru secara acak
        $nama_gambar_baru = rand(1, 99999999) . '_' . str_replace(' ', '_', strtolower($nama_event)) . '.' . $ekstensi;
        
        if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {
            // Hapus file gambar fisik lama dari folder uploads (jika bukan gambar default)
            if ($data['gambar_event'] != 'default-event.jpg' && file_exists('../uploads/events/' . $data['gambar_event'])) {
                unlink('../uploads/events/' . $data['gambar_event']);
            }
            
            // Upload gambar baru ke folder uploads
            move_uploaded_file($file_tmp, '../uploads/events/' . $nama_gambar_baru);
            
            // Query update data beserta gambar baru
            $query_update = "UPDATE event SET 
                                nama_event='$nama_event', 
                                tanggal='$tanggal', 
                                waktu='$waktu', 
                                lokasi='$lokasi', 
                                kuota='$kuota', 
                                deskripsi='$deskripsi', 
                                jenis_event='$jenis_event', 
                                harga='$harga', 
                                gambar_event='$nama_gambar_baru' 
                             WHERE id_event='$id_event'";
        } else {
            echo "<script>alert('Ekstensi gambar wajib PNG, JPG, atau JPEG.'); window.location='edit_event.php?id=$id_event';</script>";
            exit();
        }
    } else {
        // Query update data tanpa mengubah gambar yang sudah ada
        $query_update = "UPDATE event SET 
                            nama_event='$nama_event', 
                            tanggal='$tanggal', 
                            waktu='$waktu', 
                            lokasi='$lokasi', 
                            kuota='$kuota', 
                            deskripsi='$deskripsi', 
                            jenis_event='$jenis_event', 
                            harga='$harga' 
                         WHERE id_event='$id_event'";
    }

    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Event Berhasil Diperbarui!'); window.location='dashboard.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui data event.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - Panel Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
        .form-card { background: #ffffff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); border: none; }
        .btn-dhikara-update { background-color: #FFB300; border: none; color: white; font-weight: 600; border-radius: 8px; }
        .btn-dhikara-update:hover { background-color: #ff8f00; color: white; }
    </style>
</head>
<body class="py-5">

<div class="container" style="max-width: 750px;">
    <div class="mb-3">
        <a href="dashboard.php" class="text-decoration-none text-secondary small fw-bold">← Batal & Kembali</a>
    </div>

    <div class="card form-card p-4 p-md-5">
        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-1">Edit Event</h3>
            <p class="text-muted small">Perbarui data informasi event pada form di bawah ini</p>
            <hr class="text-muted">
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">NAMA EVENT</label>
                <input type="text" name="nama_event" class="form-control py-2" value="<?= htmlspecialchars($data['nama_event']); ?>" required style="border-radius: 8px;">
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary small">TANGGAL PELAKSANAAN</label>
                    <input type="date" name="tanggal" class="form-control py-2" value="<?= $data['tanggal']; ?>" required style="border-radius: 8px;">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary small">WAKTU / JAM MULAI</label>
                    <input type="time" name="waktu" class="form-control py-2" value="<?= date('H:i', strtotime($data['waktu'])); ?>" required style="border-radius: 8px;">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold text-secondary small">LOKASI / TEMPAT KEGIATAN</label>
                    <input type="text" name="lokasi" class="form-control py-2" value="<?= htmlspecialchars($data['lokasi']); ?>" required style="border-radius: 8px;">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-secondary small">KUOTA PESERTA (KURSI)</label>
                    <input type="number" name="kuota" class="form-control py-2" value="<?= $data['kuota']; ?>" min="1" required style="border-radius: 8px;">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary small">JENIS TIKET EVENT</label>
                    <select name="jenis_event" class="form-select py-2" required style="border-radius: 8px;">
                        <option value="Gratis" <?= $data['jenis_event'] == 'Gratis' ? 'selected' : ''; ?>>Gratis</option>
                        <option value="Berbayar" <?= $data['jenis_event'] == 'Berbayar' ? 'selected' : ''; ?>>Berbayar</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary small">HARGA TIKET</label>
                    <input type="number" name="harga" class="form-control py-2" value="<?= $data['harga']; ?>" min="0" required style="border-radius: 8px;">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">DESKRIPSI LENGKAP EVENT</label>
                <textarea name="deskripsi" class="form-control" rows="5" required style="border-radius: 8px;"><?= htmlspecialchars($data['deskripsi']); ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary small">GANTI BANNER / GAMBAR EVENT</label>
                <input type="file" name="gambar_event" class="form-control py-2" style="border-radius: 8px;">
                <div class="form-text text-muted small mt-1">
                    *Biarkan kosong jika tidak ingin mengubah banner utama.<br>
                    <strong>Banner saat ini:</strong> <?= $data['gambar_event']; ?>
                </div>
            </div>

            <button type="submit" name="update_event" class="btn btn-dhikara-update w-100 py-3 text-uppercase tracking-wider">Update Data Event</button>
        </form>
    </div>
</div>

</body>
</html>