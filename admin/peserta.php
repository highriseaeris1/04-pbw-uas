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

<div class="container mt-5">

    <h2 class="mb-4">Data Peserta</h2>

    <a href="tambah_peserta.php" class="btn btn-success mb-3">
        + Tambah Peserta
    </a>

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NPM</th>
                <th>Jurusan</th><!-- 3. Kolom jurusan -->
                <th>Email</th>
                <th>No HP</th>
                <th>Aksi</th>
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
                <td>
                    <a href="edit_peserta.php?id=<?= $d['id_peserta'] ?>"
                       class="btn btn-warning btn-sm">Edit</a>

                    <a href="hapus_peserta.php?id=<?= $d['id_peserta'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>