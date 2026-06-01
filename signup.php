<?php
// signup.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/koneksi.php';

$error_msg = "";
$success_msg = "";

if (isset($_POST['signup'])) {
    $nama = sanitize($_POST['nama']);
    $npm = sanitize($_POST['npm']);
    $jurusan = sanitize($_POST['jurusan']);
    $email = sanitize($_POST['email']);
    $no_hp = sanitize($_POST['no_hp']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if ($password !== $password_confirm) {
        $error_msg = "Password dan konfirmasi password tidak sesuai!";
    } else {
        // Validasi email unik
        $check_email = mysqli_query($conn, "SELECT id_peserta FROM peserta WHERE email='$email'");
        if (mysqli_num_rows($check_email) > 0) {
            $error_msg = "Email sudah terdaftar!";
        } else {
            // Validasi NPM unik
            $check_npm = mysqli_query($conn, "SELECT id_peserta FROM peserta WHERE npm='$npm'");
            if (mysqli_num_rows($check_npm) > 0) {
                $error_msg = "NPM sudah terdaftar!";
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = mysqli_query($conn, "INSERT INTO peserta (nama, npm, jurusan, email, no_hp, password) VALUES ('$nama', '$npm', '$jurusan', '$email', '$no_hp', '$password_hash')");
                if ($insert) {
                    $success_msg = "Pendaftaran berhasil! Silakan login dengan akun Anda.";
                } else {
                    $error_msg = "Terjadi kesalahan pada sistem. Silakan coba lagi.";
                }
            }
        }
    }
}

include_once __DIR__ . '/header.php';
?>

<div class="container" style="min-height: 75vh; display: flex; align-items: center; justify-content: center; margin-top: 20px;">
    <div class="card p-4 p-md-5 shadow-sm" style="width: 100%; max-width: 500px; border-radius: 15px; background: #ffffff; border: 1px solid #eaeaea;">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #E53935; letter-spacing: -0.5px;">Sign Up Peserta</h2>
            <p class="text-muted small">Daftar akun untuk mengikuti event kampus</p>
        </div>

        <?php if($error_msg): ?>
            <div class="alert alert-danger p-2 small text-center" style="font-size:13px; border-radius:8px;"><?= $error_msg; ?></div>
        <?php endif; ?>

        <?php if($success_msg): ?>
            <div class="alert alert-success p-2 small text-center" style="font-size:13px; border-radius:8px;"><?= $success_msg; ?>
            <a href="login.php" class="btn btn-sm btn-success mt-2">Klik untuk Login</a></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control py-2" placeholder="Masukkan nama lengkap" required style="border-radius: 8px;">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">NPM</label>
                <input type="text" name="npm" class="form-control py-2" placeholder="Masukkan NPM" required style="border-radius: 8px;">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Jurusan</label>
                <input type="text" name="jurusan" class="form-control py-2" placeholder="Masukkan jurusan" required style="border-radius: 8px;">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Email</label>
                <input type="email" name="email" class="form-control py-2" placeholder="Masukkan email" required style="border-radius: 8px;">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">No HP</label>
                <input type="text" name="no_hp" class="form-control py-2" placeholder="Masukkan no HP" required style="border-radius: 8px;">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Password</label>
                <input type="password" name="password" class="form-control py-2" placeholder="Masukkan password" required style="border-radius: 8px;">
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Konfirmasi Password</label>
                <input type="password" name="password_confirm" class="form-control py-2" placeholder="Konfirmasi password" required style="border-radius: 8px;">
            </div>
            <button type="submit" name="signup" class="btn btn-danger w-100 py-2 fw-bold" style="background-color: #E53935; border: none; border-radius: 8px;">Daftar Sekarang</button>
        </form>
        <p class="text-center small mt-3">Sudah punya akun? <a href="login.php" style="color: #E53935; text-decoration: none; font-weight: 600;">Login di sini</a></p>
    </div>
</div>

<?php include_once __DIR__ . '/footer.php'; ?>
