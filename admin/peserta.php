<?php
session_start();

// 4. Proteksi session admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    if (!isset($_SESSION['username_admin'])) { // fallback check for the updated auth logic
        header("Location: ../login.php");
        exit;
    }
}

include __DIR__ . '/../koneksi.php';

// 1. Ganti $koneksi → $conn
$data = mysqli_query(
    $conn,
    "SELECT * FROM peserta"
);
?>

<?php include_once '../header.php'; ?>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }
    .navbar-brand {
        font-weight: 600;
    }
    h2 {
        font-weight: 600;
    }
</style>

<div class="container my-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.5px;">Data Peserta</h2>
            <p class="text-muted small m-0">Kelola data peserta event kampus Anda.</p>
            <div class="mt-3 gap-2 d-flex flex-wrap">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Event</a>
                <a href="peserta.php" class="btn btn-outline-dark btn-sm fw-semibold" style="border-radius: 8px;">Data Peserta</a>
                <a href="kelola_registrasi.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Registrasi</a>
                <a href="kelola_pembayaran.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Pembayaran</a>
                <a href="kelola_admin.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Admin</a>
            </div>
        </div>
        <a href="tambah_peserta.php" class="btn text-white px-4 py-2.5 fw-bold shadow-sm" style="background-color: #198754; border: none; border-radius: 10px; font-size: 15px;">
            + Tambah Peserta
        </a>
    </div>

    <div class="card main-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>NPM</th>
                            <th>Jurusan</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
        <tbody>
            <?php while ($d = mysqli_fetch_array($data)) { ?>
            <tr>
                <!-- 2. Ganti $d['id'] → $d['id_peserta'] -->
                <td><?= $d['id_peserta'] ?></td>
                <td><?= $d['nama'] ?></td>
                <td><?= $d['npm'] ?></td>
                <td><?= $d['jurusan'] ?></td><!-- 3. Data jurusan -->
                <td><?= $d['email'] ?></td>
                <td><?= $d['no_hp'] ?></td>
                <td class="text-center">
                    <a href="edit_peserta.php?id=<?= $d['id_peserta'] ?>"
                       class="btn btn-action-edit btn-sm me-1 text-decoration-none">Edit</a>

                    <a href="hapus_peserta.php?id=<?= $d['id_peserta'] ?>"
                       class="btn btn-action-delete btn-sm text-decoration-none"
                       onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>