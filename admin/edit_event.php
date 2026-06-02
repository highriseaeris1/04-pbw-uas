<?php
// admin/edit_event.php
if (session_status() == PHP_SESSION_NONE) { 
    session_start(); 
}
include_once __DIR__ . '/../koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

// Periksa parameter ID event dari URL
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id_event = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM event WHERE id_event = '$id_event'");
if (mysqli_num_rows($query) == 0) {
    echo "<script>alert('Event tidak ditemukan!'); window.location='dashboard.php';</script>";
    exit();
}
$data = mysqli_fetch_assoc($query);

// Cek jika ukuran request melebihi post_max_size
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES)) {
    echo "<script>alert('Ukuran berkas yang diunggah melebihi batas maksimal server. Silakan kompres berkas Anda terlebih dahulu.'); window.history.back();</script>";
    exit();
}

// Proses Update Event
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
        
        // Mengubah nama file baru secara acak dan membersihkan karakter khusus
        $clean_nama_event = preg_replace('/[^a-zA-Z0-9_-]/', '', str_replace(' ', '_', strtolower($nama_event)));
        $nama_gambar_baru = rand(1, 99999999) . '_' . $clean_nama_event . '.' . $ekstensi;
        $target_file = $target_dir . $nama_gambar_baru;
        
        if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {
            // Hapus file gambar fisik lama dari folder uploads/events/ (jika bukan gambar default)
            $old_file = $target_dir . $data['gambar_event'];
            if ($data['gambar_event'] != 'default-event.jpg' && file_exists($old_file)) {
                @unlink($old_file);
            }
            
            // Upload gambar baru ke folder uploads/events/
            if (!move_uploaded_file($file_tmp, $target_file)) {
                echo "<script>alert('Gagal menyimpan berkas ke server. Silakan coba lagi atau hubungi administrator.'); window.history.back();</script>";
                exit();
            }
            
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
        // Jika admin tidak memilih gambar baru, abaikan kolom gambar_event (tetap gunakan data lama)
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
                <h2 class="fw-bold mb-2" style="color: #E53935; letter-spacing: -0.5px;">Edit Event</h2>
                <p class="text-muted small mb-4">Perbarui informasi detail mengenai event operasional</p>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">NAMA EVENT <span style="color: #E53935;">*</span></label>
                        <input type="text" name="nama_event" class="form-control py-2" value="<?= htmlspecialchars($data['nama_event']); ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">TANGGAL PELAKSANAAN <span style="color: #E53935;">*</span></label>
                            <input type="date" name="tanggal" class="form-control py-2" value="<?= $data['tanggal']; ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">WAKTU / JAM MULAI <span style="color: #E53935;">*</span></label>
                            <input type="time" name="waktu" class="form-control py-2" value="<?= $data['waktu']; ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-secondary mb-2">LOKASI / TEMPAT KEGIATAN <span style="color: #E53935;">*</span></label>
                            <input type="text" name="lokasi" class="form-control py-2" value="<?= htmlspecialchars($data['lokasi']); ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary mb-2">KUOTA PESERTA <span style="color: #E53935;">*</span></label>
                            <input type="number" name="kuota" class="form-control py-2" min="1" value="<?= $data['kuota']; ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">JENIS TIKET EVENT <span style="color: #E53935;">*</span></label>
                            <select name="jenis_event" class="form-select py-2" required style="border-radius: 8px; border: 1px solid #ddd;">
                                <option value="Gratis" <?= ($data['jenis_event'] == 'Gratis') ? 'selected' : ''; ?>>Gratis</option>
                                <option value="Berbayar" <?= ($data['jenis_event'] == 'Berbayar') ? 'selected' : ''; ?>>Berbayar</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">HARGA TIKET (ISI 0 JIKA GRATIS) <span style="color: #E53935;">*</span></label>
                            <input type="number" name="harga" class="form-control py-2" min="0" value="<?= $data['harga']; ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">DESKRIPSI LENGKAP EVENT <span style="color: #E53935;">*</span></label>
                        <textarea name="deskripsi" class="form-control py-2" rows="4" required style="border-radius: 8px; border: 1px solid #ddd;"><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">GAMBAR SAAT INI</label>
                        <div class="mb-2">
                            <?php
                            $gambar = $data['gambar_event'] ? basename($data['gambar_event']) : 'default-event.jpg';
                            $gambar_path = '../uploads/events/' . $gambar;
                            // Fallback ke root folder uploads jika file belum dipindahkan ke subfolder
                            if ($data['gambar_event'] && !file_exists(__DIR__ . '/' . $gambar_path) && file_exists(__DIR__ . '/../uploads/' . $gambar)) {
                                $gambar_path = '../uploads/' . $gambar;
                            }
                            ?>
                            <img src="<?= htmlspecialchars($gambar_path); ?>" alt="Banner Saat Ini" style="max-height: 150px; border-radius: 8px; object-fit: cover;">
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold text-secondary mb-2">GANTI GAMBAR BANNER (Opsional)</label>
                        <input type="file" name="gambar_event" class="form-control py-2" style="border-radius: 8px; border: 1px solid #ddd;">
                        <div class="form-text text-muted small mt-1">Kosongkan kolom ini jika tidak ingin mengubah gambar. Format disarankan: JPG, JPEG, atau PNG.</div>
                    </div>

                    <div class="d-flex gap-3 pt-3">
                        <button type="submit" name="update_event" class="btn px-5 fw-bold" style="background-color: #FFB300; color: white; border: none; border-radius: 8px;">Simpan Perubahan</button>
                        <a href="dashboard.php" class="btn btn-outline-secondary px-5 fw-bold" style="border-radius: 8px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include_once '../footer.php'; ?>
