<?php
session_start();

// 5. Proteksi session admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    if (!isset($_SESSION['username_admin'])) {
        header("Location: ../login.php");
        exit();
    }
}

include __DIR__ . '/../koneksi.php'; // 1. pastikan koneksi.php sudah definisikan $conn

// 2. Ganti id → id_peserta
$id = $_GET['id'];

$data = mysqli_fetch_array(
    mysqli_query(
        $conn, // 1. $koneksi → $conn
        "SELECT * FROM peserta WHERE id_peserta='$id'"
    )
);

if (isset($_POST['update'])) {

    $nama    = $_POST['nama'];
    $npm     = $_POST['npm'];
    $jurusan = $_POST['jurusan']; // 3. jurusan
    $email   = $_POST['email'];
    $no_hp   = $_POST['no_hp'];

    // 4. Ganti password hanya jika diisi
    $password_query = "";
    if (!empty($_POST['password'])) {
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_query = ", password='$password_hash'";
    }

    mysqli_query(
        $conn, // 1. $koneksi → $conn
        "UPDATE peserta SET
            nama='$nama',
            npm='$npm',
            jurusan='$jurusan',
            email='$email',
            no_hp='$no_hp'
            $password_query
        WHERE id_peserta='$id'" // 2. id → id_peserta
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
    <title>Edit Peserta</title>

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
        .password-note {
            font-size: 0.8rem;
            color: #6c757d;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card">

                <div class="card-header bg-warning text-dark py-3 d-flex justify-content-between align-items-center">
                    <span>Edit Peserta</span>
                    <a href="dashboard.php" class="btn btn-light btn-sm">← Dashboard</a>
                </div>

                <div class="card-body p-4">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control"
                                   value="<?= htmlspecialchars($data['nama']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NPM</label>
                            <input type="text" name="npm" class="form-control"
                                   value="<?= htmlspecialchars($data['npm']) ?>" required>
                        </div>

                        <!-- 3. Field jurusan -->
                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control"
                                   value="<?= htmlspecialchars($data['jurusan']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($data['email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No HP</label>
                            <input type="text" name="no_hp" class="form-control"
                                   value="<?= htmlspecialchars($data['no_hp']) ?>" required>
                        </div>

                        <!-- 4. Ganti password (opsional) -->
                        <div class="mb-4">
                            <label class="form-label">Password Baru <span class="password-note">(kosongkan jika tidak ingin diganti)</span></label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Isi hanya jika ingin mengganti password">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="update" class="btn btn-warning px-4">
                                Update Data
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

