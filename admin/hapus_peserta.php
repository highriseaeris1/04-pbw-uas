<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    if (!isset($_SESSION['username_admin'])) {
        header("Location: ../login.php");
        exit();
    }
}

include __DIR__ . '/../koneksi.php';

$id_peserta = $_GET['id'];

// Eksekusi DELETE hanya jika sudah konfirmasi
if (isset($_GET['konfirmasi']) && $_GET['konfirmasi'] === 'ya') {
    mysqli_query(
        $conn,
        "DELETE FROM peserta WHERE id_peserta='$id_peserta'"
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
    <title>Hapus Peserta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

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
        .icon-warning {
            font-size: 3rem;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card text-center p-4">
                <div class="card-body">

                    <div class="icon-warning mb-3">⚠️</div>

                    <h5 class="fw-semibold mb-2">Hapus Data Peserta?</h5>
                    <p class="text-muted mb-4">
                        Data yang dihapus <strong>tidak dapat dikembalikan</strong>.
                    </p>

                    <div class="d-flex justify-content-center gap-3">
                        <!-- Konfirmasi: tambah ?konfirmasi=ya di URL -->
                        <a href="hapus_peserta.php?id=<?= $id_peserta ?>&konfirmasi=ya"
                           class="btn btn-danger px-4"
                           onclick="return confirm('Ini tindakan permanen. Lanjutkan?')">
                            Ya, Hapus
                        </a>

                        <a href="peserta.php" class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

