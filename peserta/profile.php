<?php

session_start();

if (!isset($_SESSION['id_peserta'])) {
    header("Location: ../login.php");
    exit();
}

include '../koneksi.php';

$id_peserta = $_SESSION['id_peserta'];

// 5. Proses update profil (FR-P11)
if (isset($_POST['update'])) {
    $nama    = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $email   = $_POST['email'];
    $no_hp   = $_POST['no_hp'];

    $password_query = "";
    if (!empty($_POST['password'])) {
        $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_query = ", password='$password_hash'";
    }

    mysqli_query($conn,
        "UPDATE peserta SET
            nama='$nama',
            jurusan='$jurusan',
            email='$email',
            no_hp='$no_hp'
            $password_query
        WHERE id_peserta='$id_peserta'"
    );

    header("Location: profile.php?updated=1");
    exit();
}

// 1. $koneksi → $conn (sudah benar)
// 2. $_SESSION['id_peserta'] (sudah benar)
$data = mysqli_fetch_array(
    mysqli_query(
        $conn,
        "SELECT * FROM peserta WHERE id_peserta='$id_peserta'"
    )
);

$mode = isset($_GET['edit']) ? 'edit' : 'view';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 4. Poppins -->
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
        .card-header {
            border-radius: 15px 15px 0 0 !important;
            font-weight: 600;
        }
        .btn {
            border-radius: 10px;
        }
        .profile-label {
            font-weight: 500;
            color: #6c757d;
            font-size: 0.85rem;
        }
        .profile-value {
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <?php if (isset($_GET['updated'])): ?>
            <div class="alert alert-success rounded-3 mb-3">
                ✅ Profil berhasil diperbarui.
            </div>
            <?php endif; ?>

            <div class="card">

                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <span><?= $mode === 'edit' ? 'Edit Profil' : 'Profil Saya' ?></span>
                    <a href="dashboard-peserta.php" class="btn btn-light btn-sm">← Dashboard</a>
                </div>

                <div class="card-body p-4">

                    <?php if ($mode === 'view'): ?>
                    <!-- MODE TAMPIL -->

                    <table class="table table-borderless mb-4">
                        <tr>
                            <td class="profile-label" width="35%">Nama</td>
                            <td class="profile-value"><?= htmlspecialchars($data['nama']) ?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">NPM</td>
                            <td class="profile-value"><?= htmlspecialchars($data['npm']) ?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Jurusan</td>
                            <td class="profile-value"><?= htmlspecialchars($data['jurusan']) ?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Email</td>
                            <td class="profile-value"><?= htmlspecialchars($data['email']) ?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">No HP</td>
                            <td class="profile-value"><?= htmlspecialchars($data['no_hp']) ?></td>
                        </tr>
                    </table>

                    <a href="profile.php?edit=1" class="btn btn-primary px-4">
                        ✏️ Edit Profil
                    </a>

                    <?php else: ?>
                    <!-- MODE EDIT (FR-P11) -->

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control"
                                   value="<?= htmlspecialchars($data['nama']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NPM <span class="text-muted" style="font-size:0.8rem">(tidak dapat diubah)</span></label>
                            <input type="text" class="form-control"
                                   value="<?= htmlspecialchars($data['npm']) ?>" disabled>
                        </div>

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

                        <div class="mb-4">
                            <label class="form-label">Password Baru
                                <span class="text-muted" style="font-size:0.8rem">
                                    (kosongkan jika tidak ingin diganti)
                                </span>
                            </label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Isi hanya jika ingin mengganti password">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="update" class="btn btn-primary px-4">
                                Simpan Perubahan
                            </button>
                            <a href="profile.php" class="btn btn-outline-secondary px-4">
                                Batal
                            </a>
                        </div>

                    </form>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
