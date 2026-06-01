<?php
// signup.php
if (session_status() == PHP_SESSION_NONE) { 
    session_start(); 
}
include_once __DIR__ . '/koneksi.php';
include_once __DIR__ . '/header.php';

$success_msg = "";
$error_msg = "";

if (isset($_POST['signup'])) {
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $npm      = mysqli_real_escape_string($conn, trim($_POST['npm']));
    $jurusan  = mysqli_real_escape_string($conn, trim($_POST['jurusan']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $no_hp    = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $password = trim($_POST['password']);
    
    // Validasi apakah NPM atau Email sudah terdaftar sebelumnya
    $cek_user = mysqli_query($conn, "SELECT * FROM peserta WHERE npm='$npm' OR email='$email'");
    if (mysqli_num_rows($cek_user) > 0) {
        $error_msg = "NPM atau Email sudah terdaftar!";
    } else {
        // Enkripsi password demi keamanan database
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        
        $insert = mysqli_query($conn, "INSERT INTO peserta (nama, npm, jurusan, email, no_hp, password) VALUES ('$nama', '$npm', '$jurusan', '$email', '$no_hp', '$password_hashed')");
        
        if ($insert) {
            echo "<script>alert('Pendaftaran Akun Berhasil! Silakan Login.'); window.location='login.php';</script>";
            exit();
        } else {
            $error_msg = "Gagal mendaftar akun, terjadi kesalahan sistem.";
        }
    }
}
?>

<div class="container" style="min-height: 85vh; display: flex; align-items: center; justify-content: center; margin-top: 30px; margin-bottom: 30px;">
    <div class="card p-4 p-md-5 shadow-sm" style="width: 100%; max-width: 450px; border-radius: 15px; background: #ffffff; border: 1px solid #eaeaea;">
        
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #E53935; letter-spacing: -0.5px;">Sign Up Box</h2>
            <p class="text-muted small">Daftar akun baru sistem Dhikara Nirmala</p>
        </div>

        <?php if($error_msg): ?>
            <div class="alert alert-danger p-2 small text-center" style="font-size:13px; border-radius:8px;"><?= $error_msg; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control py-2" placeholder="Masukkan nama lengkap" required style="border-radius: 8px;">
            </div>
            
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">NPM</label>
                <input type="text" name="npm" class="form-control py-2" placeholder="Masukkan NPM Anda" required style="border-radius: 8px;">
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Jurusan</label>
                <input type="text" name="jurusan" class="form-control py-2" placeholder="Contoh: Sistem Informasi" required style="border-radius: 8px;">
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Email</label>
                <input type="email" name="email" class="form-control py-2" placeholder="Masukkan alamat email" required style="border-radius: 8px;">
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">No. HP</label>
                <input type="text" name="no_hp" class="form-control py-2" placeholder="Contoh: 08123456789" required style="border-radius: 8px;">
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Password</label>
                <input type="password" name="password" class="form-control py-2" placeholder="Buat password baru" required style="border-radius: 8px;">
            </div>

            <button type="submit" name="signup" class="btn btn-danger w-100 py-2.5 fw-bold" style="background-color: #E53935; border: none; border-radius: 8px;">Daftar Akun</button>
            
            <div class="text-center mt-3">
                <p class="small text-muted mb-0">Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold" style="color: #E53935;">Login di sini</a></p>
            </div>
        </form>
    </div>
</div>

<?php 
include_once __DIR__ . '/footer.php'; 
?>