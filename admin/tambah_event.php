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

// Cek jika ukuran request melebihi post_max_size
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES)) {
    echo "<script>alert('Ukuran berkas yang diunggah melebihi batas maksimal server. Silakan kompres berkas Anda terlebih dahulu.'); window.history.back();</script>";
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
        if ($_FILES['gambar_event']['error'] !== UPLOAD_ERR_OK) {
            $error_code = $_FILES['gambar_event']['error'];
            $msg = "Gagal mengunggah gambar (Error: $error_code).";
            if ($error_code === UPLOAD_ERR_INI_SIZE || $error_code === UPLOAD_ERR_FORM_SIZE) {
                $msg = "Ukuran file gambar terlalu besar! Silakan pilih file yang lebih kecil atau kompres terlebih dahulu.";
            }
            echo "<script>alert('" . addslashes($msg) . "'); window.history.back();</script>";
            exit();
        }

        $target_dir = __DIR__ . '/../uploads/events/';
        // Memastikan folder uploads/events ada secara dinamis
        if (!is_dir($target_dir)) {
            @mkdir($target_dir, 0777, true);
        }
        // Atur permission folder secara dinamis untuk mengatasi isu hak akses di deployment publik
        @chmod(__DIR__ . '/../uploads/events', 0777);
        @chmod($target_dir, 0777);
        
        // Cek apakah folder benar-benar bisa ditulis oleh PHP
        if (!is_writable($target_dir)) {
            echo "<script>alert('Gagal mengunggah gambar. Folder penyimpanan tidak dapat ditulis. Silakan hubungi administrator.'); window.history.back();</script>";
            exit();
        }
        
        $ekstensi_diperbolehkan = array('png', 'jpg', 'jpeg');
        $x = explode('.', $gambar);
        $ekstensi = strtolower(end($x));
        $file_tmp = $_FILES['gambar_event']['tmp_name'];
        
        // Mengubah nama file secara acak dan membersihkan karakter khusus agar aman di URL
        $clean_nama_event = preg_replace('/[^a-zA-Z0-9_-]/', '', str_replace(' ', '_', strtolower($nama_event)));
        $nama_gambar_baru = rand(1, 99999999) . '_' . $clean_nama_event . '.' . $ekstensi;
        $target_file = $target_dir . $nama_gambar_baru;
        
        if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {
            if (!move_uploaded_file($file_tmp, $target_file)) {
                echo "<script>alert('Gagal menyimpan berkas ke server. Silakan coba lagi atau hubungi administrator.'); window.history.back();</script>";
                exit();
            }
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

<?php include_once '../header.php'; ?>
<style>
    .form-card {
        background: #ffffff;
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 24px rgba(0,0,0,0.02);
    }
</style>
<div class="container my-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card form-card p-5">
                <h2 class="fw-bold mb-2" style="color: #E53935; letter-spacing: -0.5px;">Tambah Event Baru</h2>
                <p class="text-muted small mb-4">Lengkapi formulir di bawah untuk mempublikasikan event baru ke sistem</p>

                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">NAMA EVENT <span style="color: #E53935;">*</span></label>
                        <input type="text" name="nama_event" class="form-control py-2" placeholder="Contoh: FitFest / Seminar Nasional" required style="border-radius: 8px; border: 1px solid #ddd;">
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">TANGGAL PELAKSANAAN <span style="color: #E53935;">*</span></label>
                            <input type="date" name="tanggal" class="form-control py-2" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">WAKTU / JAM MULAI <span style="color: #E53935;">*</span></label>
                            <input type="time" name="waktu" class="form-control py-2" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-secondary mb-2">LOKASI / TEMPAT KEGIATAN <span style="color: #E53935;">*</span></label>
                            <input type="text" name="lokasi" class="form-control py-2" placeholder="Contoh: Aula Gedung UNSIKA" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary mb-2">KUOTA PESERTA <span style="color: #E53935;">*</span></label>
                            <input type="number" name="kuota" class="form-control py-2" placeholder="Contoh: 100" min="1" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">JENIS TIKET EVENT <span style="color: #E53935;">*</span></label>
                            <select name="jenis_event" class="form-select py-2" required style="border-radius: 8px; border: 1px solid #ddd;">
                                <option value="Gratis">Gratis</option>
                                <option value="Berbayar">Berbayar</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">HARGA TIKET (ISI 0 JIKA GRATIS) <span style="color: #E53935;">*</span></label>
                            <input type="number" name="harga" class="form-control py-2" value="0" min="0" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">DESKRIPSI LENGKAP EVENT <span style="color: #E53935;">*</span></label>
                        <textarea name="deskripsi" class="form-control py-2" rows="4" placeholder="Tuliskan detail mengenai rangkaian acara di sini..." required style="border-radius: 8px; border: 1px solid #ddd;"></textarea>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold text-secondary mb-2">UPLOAD BANNER / GAMBAR EVENT <span style="color: #E53935;">*</span></label>
                        <input type="file" name="gambar_event" class="form-control py-2" required style="border-radius: 8px; border: 1px solid #ddd;">
                        <div class="form-text text-muted small mt-1">Format disarankan: JPG, JPEG, atau PNG.</div>
                    </div>

                    <div class="d-flex gap-3 pt-3">
                        <button type="submit" name="simpan_event" class="btn btn-danger px-5 fw-bold" style="background-color: #E53935; border: none; border-radius: 8px;">Simpan & Publikasikan Event</button>
                        <a href="dashboard.php" class="btn btn-outline-secondary px-5 fw-bold" style="border-radius: 8px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include_once '../footer.php'; ?>
