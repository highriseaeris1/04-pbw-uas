<?php
// login.php
if (session_status() == PHP_SESSION_NONE) { 
    session_start(); 
}
include_once __DIR__ . '/koneksi.php';

$error_msg = "";

if (isset($_POST['login'])) {
    $input_user = mysqli_real_escape_string($conn, trim($_POST['email_atau_username']));
    $password   = trim($_POST['password']);

    // 1. Cek Login Admin
    $query_admin = mysqli_query($conn, "SELECT * FROM admin WHERE username='$input_user'");
    if ($query_admin && mysqli_num_rows($query_admin) === 1) {
        $data_admin = mysqli_fetch_assoc($query_admin);
        // novellea: removed 123456 bypass and added id_admin to session
        if (password_verify($password, $data_admin['password'])) {
            $_SESSION['id_admin']       = $data_admin['id_admin'];
            $_SESSION['username_admin'] = $data_admin['username'];
            $_SESSION['nama_admin']     = $data_admin['nama_admin'];
            echo "<script>alert('Login Admin Berhasil!'); window.location='admin/dashboard.php';</script>";
            exit();
        }
    }

    // 2. Cek Login Peserta
    $query_peserta = mysqli_query($conn, "SELECT * FROM peserta WHERE email='$input_user' OR npm='$input_user'");
    if ($query_peserta && mysqli_num_rows($query_peserta) === 1) {
        $data_peserta = mysqli_fetch_assoc($query_peserta);
        // novellea: removed 123456 bypass
        if (password_verify($password, $data_peserta['password'])) {
            
            // Simpan data ke session global (di folder root)
            $_SESSION['id_peserta']   = $data_peserta['id_peserta'];
            $_SESSION['nama_peserta'] = $data_peserta['nama'];
            
            // Langsung masuk ke beranda luar (index.php) untuk lihat event
            echo "<script>alert('Login Peserta Berhasil!'); window.location='index.php';</script>";
            exit();
        }
    }
    $error_msg = "Username/Email atau Password salah!";
}

include_once __DIR__ . '/header.php';
?>

<div class="container" style="min-height: 75vh; display: flex; align-items: center; justify-content: center; margin-top: 20px;">
    <div class="card p-4 p-md-5 shadow-sm" style="width: 100%; max-width: 450px; border-radius: 15px; background: #ffffff; border: 1px solid #eaeaea;">
        <div class="text-center mb-4">
            <h2 class="fw-bold" style="color: #E53935; letter-spacing: -0.5px;">Login</h2>
            <p class="text-muted small">Masuk ke sistem Dhikara Nirmala</p>
        </div>

        <?php if($error_msg): ?>
            <div class="alert alert-danger p-2 small text-center" style="font-size:13px; border-radius:8px;"><?= $error_msg; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Email / NPM / Username Admin</label>
                <input type="text" name="email_atau_username" class="form-control py-2" placeholder="Masukkan akun Anda" required style="border-radius: 8px;">
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Password</label>
                <input type="password" name="password" class="form-control py-2" placeholder="Masukkan password" required style="border-radius: 8px;">
            </div>
            <button type="submit" name="login" class="btn btn-danger w-100 py-2 fw-bold" style="background-color: #E53935; border: none; border-radius: 8px;">Masuk Sekarang</button>
        </form>
    </div>
</div>

<?php include_once __DIR__ . '/footer.php'; ?>
