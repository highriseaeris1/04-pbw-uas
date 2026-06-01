<?php
// admin/tambah_admin.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . '/../koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

$error_msg = "";
$success_msg = "";

if (isset($_POST['simpan'])) {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $nama_admin = sanitize($_POST['nama_admin']);

    if ($password !== $password_confirm) {
        $error_msg = "Password dan konfirmasi password tidak sesuai!";
    } else if (strlen($password) < 6) {
        $error_msg = "Password minimal harus 6 karakter!";
    } else {
        // Validasi username unik
        $check_username = mysqli_query($conn, "SELECT id_admin FROM admin WHERE username='$username'");
        if (mysqli_num_rows($check_username) > 0) {
            $error_msg = "Username sudah terdaftar! Gunakan username lain.";
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert ke database
            $insert = mysqli_query($conn, "INSERT INTO admin (username, password, nama_admin) VALUES ('$username', '$password_hash', '$nama_admin')");
            if ($insert) {
                echo "<script>alert('Admin baru berhasil ditambahkan!'); window.location='kelola_admin.php';</script>";
                exit();
            } else {
                $error_msg = "Terjadi kesalahan pada sistem. Silakan coba lagi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Admin - Dhikara Nirmala</title>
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
                <h2 class="fw-bold mb-2" style="color: #E53935; letter-spacing: -0.5px;">Tambah Admin Baru</h2>
                <p class="text-muted small mb-4">Isi form di bawah untuk menambahkan admin baru ke sistem</p>

                <?php if($error_msg): ?>
                    <div class="alert alert-danger p-3 mb-4 fw-semibold" style="border-radius: 8px;">
                        ❌ <?= $error_msg; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">Username <span style="color: #E53935;">*</span></label>
                        <input type="text" name="username" class="form-control py-2" placeholder="Masukkan username (unik)" required style="border-radius: 8px; border: 1px solid #ddd;">
                        <small class="text-muted d-block mt-1">Gunakan username yang mudah diingat dan unik</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">Nama Admin <span style="color: #E53935;">*</span></label>
                        <input type="text" name="nama_admin" class="form-control py-2" placeholder="Masukkan nama admin" required style="border-radius: 8px; border: 1px solid #ddd;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">Password <span style="color: #E53935;">*</span></label>
                        <input type="password" name="password" class="form-control py-2" placeholder="Masukkan password (min 6 karakter)" required style="border-radius: 8px; border: 1px solid #ddd;">
                        <small class="text-muted d-block mt-1">Password akan di-hash dan dienkripsi untuk keamanan</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">Konfirmasi Password <span style="color: #E53935;">*</span></label>
                        <input type="password" name="password_confirm" class="form-control py-2" placeholder="Konfirmasi password" required style="border-radius: 8px; border: 1px solid #ddd;">
                    </div>

                    <div class="d-flex gap-3 pt-3">
                        <button type="submit" name="simpan" class="btn btn-danger px-5 fw-bold" style="background-color: #E53935; border: none; border-radius: 8px;">Simpan Admin Baru</button>
                        <a href="kelola_admin.php" class="btn btn-outline-secondary px-5 fw-bold" style="border-radius: 8px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
