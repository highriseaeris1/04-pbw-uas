<?php
session_start();

// Proteksi session admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    if (!isset($_SESSION['username_admin'])) {
        header("Location: ../login.php");
        exit();
    }
}

include __DIR__ . '/../koneksi.php'; // 1. file koneksi sudah pakai $conn

if (isset($_POST['simpan'])) {

    $nama    = $_POST['nama'];
    $npm     = $_POST['npm'];
    $jurusan = $_POST['jurusan'];
    $email   = $_POST['email'];
    $no_hp   = $_POST['no_hp'];

    // 3. Hash password sebelum disimpan
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 2. Tambah kolom jurusan + password di query
    mysqli_query($conn,
        "INSERT INTO peserta (nama, npm, jurusan, email, no_hp, password)
         VALUES ('$nama', '$npm', '$jurusan', '$email', '$no_hp', '$password')"
    );

    header("Location: peserta.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .container {
            margin-top: 50px;
        }
        .btn {
            border-radius: 10px;
        }
        .card-header {
            border-radius: 15px 15px 0 0 !important;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card">

                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <span>Tambah Peserta</span>
                    <a href="dashboard.php" class="btn btn-light btn-sm">← Dashboard</a>
                </div>

                <div class="card-body p-4">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label fw-500">Nama</label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NPM</label>
                            <input type="text" name="npm" class="form-control" placeholder="Nomor Pokok Mahasiswa" required>
                        </div>

                        <!-- 2. Field jurusan -->
                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" placeholder="Contoh: Teknik Informatika" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No HP</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
                        </div>

                        <!-- 2. Field password -->
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Buat password untuk peserta" required>
                            <div class="form-text">Password akan disimpan dalam bentuk terenkripsi.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="simpan" class="btn btn-primary px-4">
                                Simpan Data
                            </button>
                            <a href="peserta.php" class="btn btn-outline-secondary px-4">
                                Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

