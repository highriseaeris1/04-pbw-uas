<?php
// admin/tambah_event.php
if (session_status() == PHP_SESSION_NONE) { 
    session_start(); 
}
include_once __DIR__ . '/../koneksi.php'; // Mundur satu folder untuk mengambil koneksi database

// Proteksi halaman: Jika bukan admin, tendang kembali ke halaman login
if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

// Proses Logika ketika tombol "Simpan Event" diklik
if (isset($_POST['simpan_event'])) {
    $nama_event  = mysqli_real_escape_string($conn, $_POST['nama_event']);
    $tanggal     = $_POST['tanggal'];
    $waktu       = $_POST['waktu'];
    $lokasi      = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $kuota       = intval($_POST['kuota']);
    $jenis_event = $_POST['jenis_event'];
    $harga       = intval($_POST['harga']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    // Proses Upload Gambar Banner
    $gambar = $_FILES['gambar_event']['name'];
    if ($gambar != "") {
        $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');
        $x = explode('.', $gambar);
        $ekstensi = strtolower(end($x));
        $file_tmp = $_FILES['gambar_event']['tmp_name'];
        
        // Mengubah nama file secara acak agar tidak bentrok di folder uploads
        $nama_gambar_baru = rand(1, 99999999) . '_' . str_replace(' ', '_', strtolower($nama_event)) . '.' . $ekstensi;
        
        if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {
            move_uploaded_file($file_tmp, '../uploads/events/' . $nama_gambar_baru);
        } else {
            echo "<script>alert('Ekstensi gambar wajib PNG, JPG, atau JPEG.'); window.location='tambah_event.php';</script>";
            exit();
        }
    } else {
        $nama_gambar_baru = 'default-event.jpg'; // Gambar cadangan jika admin tidak upload banner
    }

    // Query simpan data ke tabel event sesuai dengan ERD lengkap (termasuk waktu, lokasi, kuota)
    $insert = mysqli_query($conn, "INSERT INTO event (nama_event, tanggal, waktu, lokasi, kuota, deskripsi, jenis_event, harga, gambar_event) 
                                   VALUES ('$nama_event', '$tanggal', '$waktu', '$lokasi', '$kuota', '$deskripsi', '$jenis_event', '$harga', '$nama_gambar_baru')");
    
    if ($insert) {
        echo "<script>alert('Event Berhasil Ditambahkan!'); window.location='dashboard.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal menambahkan event ke database.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Event Baru - Panel Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
        .form-card { background: #ffffff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); border: none; }
        .btn-dhikara { background-color: #E53935; border: none; color: white; font-weight: 600; border-radius: 8px; }
        .btn-dhikara:hover { background-color: #b71c1c; color: white; }
    </style>
</head>
<body class="py-5">

<div class="container" style="max-width: 750px;">
    <div class="mb-3">
        <a href="dashboard.php" class="text-decoration-none text-secondary small fw-bold">← Kembali ke Dashboard</a>
    </div>

    <div class="card form-card p-4 p-md-5">
        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-1">Tambah Event Baru</h3>
            <p class="text-muted small">Lengkapi formulir di bawah untuk mempublikasikan event baru ke sistem</p>
            <hr class="text-muted">
        </div>

        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">NAMA EVENT</label>
                <input type="text" name="nama_event" class="form-control py-2" placeholder="Contoh: FitFest / Seminar Nasional" required style="border-radius: 8px;">
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary small">TANGGAL PELAKSANAAN</label>
                    <input type="date" name="tanggal" class="form-control py-2" required style="border-radius: 8px;">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary small">WAKTU / JAM MULAI</label>
                    <input type="time" name="waktu" class="form-control py-2" required style="border-radius: 8px;">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold text-secondary small">LOKASI / TEMPAT KEGIATAN</label>
                    <input type="text" name="lokasi" class="form-control py-2" placeholder="Contoh: Aula Gedung UNSIKA" required style="border-radius: 8px;">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-secondary small">KUOTA PESERTA (KURSI)</label>
                    <input type="number" name="kuota" class="form-control py-2" placeholder="Contoh: 100" min="1" required style="border-radius: 8px;">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary small">JENIS TIKET EVENT</label>
                    <select name="jenis_event" class="form-select py-2" required style="border-radius: 8px;">
                        <option value="Gratis">Gratis</option>
                        <option value="Berbayar">Berbayar</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-secondary small">HARGA TIKET (ISI 0 JIKA GRATIS)</label>
                    <input type="number" name="harga" class="form-control py-2" value="0" min="0" required style="border-radius: 8px;">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">DESKRIPSI LENGKAP EVENT</label>
                <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tuliskan detail mengenai rangkaian acara di sini..." required style="border-radius: 8px;"></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary small">UPLOAD BANNER / GAMBAR EVENT</label>
                <input type="file" name="gambar_event" class="form-control py-2" required style="border-radius: 8px;">
                <div class="form-text text-muted small">Format disarankan: JPG, JPEG, atau PNG.</div>
            </div>

            <button type="submit" name="simpan_event" class="btn btn-dhikara w-100 py-3 text-uppercase tracking-wider">Simpan & Publikasikan Event</button>
        </form>
    </div>
</div>

</body>
</html>