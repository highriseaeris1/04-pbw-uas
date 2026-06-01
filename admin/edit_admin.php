<?php
// admin/edit_admin.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . '/../koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

$id_admin = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data admin yang akan diedit
$query = mysqli_query($conn, "SELECT * FROM admin WHERE id_admin = '$id_admin'");
$admin = mysqli_fetch_assoc($query);

if (!$admin) {
    echo "<script>alert('Admin tidak ditemukan!'); window.location='kelola_admin.php';</script>";
    exit();
}

$error_msg = "";
$success_msg = "";

if (isset($_POST['update'])) {
    $username = sanitize($_POST['username']);
    $nama_admin = sanitize($_POST['nama_admin']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Validasi username unik (kecuali username yang sedang diedit)
    $check_username = mysqli_query($conn, "SELECT id_admin FROM admin WHERE username='$username' AND id_admin != '$id_admin'");
    if (mysqli_num_rows($check_username) > 0) {
        $error_msg = "Username sudah digunakan admin lain! Gunakan username lain.";
    } else if (!empty($password)) {
        // Jika password diisi, maka password akan diubah
        if ($password !== $password_confirm) {
            $error_msg = "Password dan konfirmasi password tidak sesuai!";
        } else if (strlen($password) < 6) {
            $error_msg = "Password minimal harus 6 karakter!";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $update = mysqli_query($conn, "UPDATE admin SET username='$username', nama_admin='$nama_admin', password='$password_hash' WHERE id_admin='$id_admin'");
            if ($update) {
                echo "<script>alert('Data admin berhasil diperbarui!'); window.location='kelola_admin.php';</script>";
                exit();
            } else {
                $error_msg = "Terjadi kesalahan pada sistem. Silakan coba lagi.";
            }
        }
    } else {
        // Password tidak diubah, hanya update username dan nama
        $update = mysqli_query($conn, "UPDATE admin SET username='$username', nama_admin='$nama_admin' WHERE id_admin='$id_admin'");
        if ($update) {
            echo "<script>alert('Data admin berhasil diperbarui!'); window.location='kelola_admin.php';</script>";
            exit();
        } else {
            $error_msg = "Terjadi kesalahan pada sistem. Silakan coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin - Dhikara Nirmala</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        :root {
            --primary-red: #E53935;
            --bg-light: #F8F9FA;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: #333;
        }
        .admin-navbar {
            background: #ffffff !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
            border-bottom: 1px solid #efeef0;
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-red) !important;
            font-size: 20px;
            display: flex;
            align-items: center;
        }
        .logo-dot {
            background: var(--primary-red);
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
        }
        .form-card {
            background: #ffffff;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 24px rgba(0,0,0,0.02);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg admin-navbar py-3 mb-5">
    <div class="container">
        <a class="navbar-brand text-decoration-none" href="../index.php">
            <span class="logo-dot"></span>Panel Admin Dhikara
        </a>
        <div class="ms-auto d-flex align-items-center">
            <span class="me-3 small text-secondary fw-medium">Login sebagai: <strong class="text-dark"><?= htmlspecialchars($_SESSION['nama_admin']); ?></strong></span>
            <a class="btn btn-outline-danger btn-sm px-3 fw-semibold" href="../logout.php" style="border-radius: 8px; font-size: 13px;">Logout</a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card form-card p-5">
                <h2 class="fw-bold mb-2" style="color: #E53935; letter-spacing: -0.5px;">Edit Admin</h2>
                <p class="text-muted small mb-4">Ubah data admin dengan form di bawah ini</p>

                <?php if($error_msg): ?>
                    <div class="alert alert-danger p-3 mb-4 fw-semibold" style="border-radius: 8px;">
                        ❌ <?= $error_msg; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">Username <span style="color: #E53935;">*</span></label>
                        <input type="text" name="username" class="form-control py-2" value="<?= htmlspecialchars($admin['username']); ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">Nama Admin <span style="color: #E53935;">*</span></label>
                        <input type="text" name="nama_admin" class="form-control py-2" value="<?= htmlspecialchars($admin['nama_admin']); ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">Password Baru (Opsional)</label>
                        <input type="password" name="password" class="form-control py-2" placeholder="Kosongkan jika tidak ingin mengubah password" style="border-radius: 8px; border: 1px solid #ddd;">
                        <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengubah password. Jika diisi, minimal 6 karakter.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirm" class="form-control py-2" placeholder="Konfirmasi password baru" style="border-radius: 8px; border: 1px solid #ddd;">
                    </div>

                    <div class="d-flex gap-3 pt-3">
                        <button type="submit" name="update" class="btn btn-danger px-5 fw-bold" style="background-color: #E53935; border: none; border-radius: 8px;">Simpan Perubahan</button>
                        <a href="kelola_admin.php" class="btn btn-outline-secondary px-5 fw-bold" style="border-radius: 8px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
