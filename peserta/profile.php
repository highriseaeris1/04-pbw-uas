<?php
// peserta/profile.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../login.php");
    exit();
}

$id_peserta = $_SESSION['id_peserta'];

// Ambil profil peserta
$query = mysqli_query($conn, "SELECT * FROM peserta WHERE id_peserta = '$id_peserta'");
$peserta = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Peserta</title>
    <link rel="shortcut icon" href="../favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg py-3" style="background-color: #ffffff; box-shadow: 0 2px 15px rgba(0,0,0,0.05);">
    <div class="container">
        <span class="navbar-brand" style="color: #E53935; font-weight: 700;">👤 Profil</span>
        <div class="ms-auto">
            <a href="dashboard-peserta.php" class="btn btn-outline-secondary btn-sm me-2">← Dashboard</a>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card border-0 shadow" style="border-radius: 12px;">
                <div class="card-body p-5">
                    <h3 class="fw-bold mb-4" style="color: #E53935;">Data Profil Saya</h3>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                        <div class="p-3" style="background: #f8f9fa; border-radius: 8px;">
                            <?= htmlspecialchars($peserta['nama']); ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">NPM</label>
                        <div class="p-3" style="background: #f8f9fa; border-radius: 8px;">
                            <?= htmlspecialchars($peserta['npm']); ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Jurusan</label>
                        <div class="p-3" style="background: #f8f9fa; border-radius: 8px;">
                            <?= htmlspecialchars($peserta['jurusan']); ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Email</label>
                        <div class="p-3" style="background: #f8f9fa; border-radius: 8px;">
                            <?= htmlspecialchars($peserta['email']); ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">No HP</label>
                        <div class="p-3" style="background: #f8f9fa; border-radius: 8px;">
                            <?= htmlspecialchars($peserta['no_hp']); ?>
                        </div>
                    </div>

                    <a href="dashboard-peserta.php" class="btn btn-outline-secondary w-100">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
