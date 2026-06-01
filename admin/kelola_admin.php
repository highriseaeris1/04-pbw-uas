<?php
// admin/kelola_admin.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . '/../koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

// Ambil data semua admin dari database
$query = mysqli_query($conn, "SELECT * FROM admin ORDER BY id_admin DESC");
?>
<?php include_once '../header.php'; ?>
<div class="container my-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.5px;">Kelola Admin</h2>
            <p class="text-muted small m-0">Tambah, ubah, atau hapus data admin sistem dengan mudah.</p>
            <div class="mt-3 gap-2 d-flex flex-wrap">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Event</a>
                <a href="peserta.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Data Peserta</a>
                <a href="kelola_registrasi.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Registrasi</a>
                <a href="kelola_pembayaran.php" class="btn btn-outline-secondary btn-sm fw-semibold" style="border-radius: 8px;">Kelola Pembayaran</a>
                <a href="kelola_admin.php" class="btn btn-outline-dark btn-sm fw-semibold" style="border-radius: 8px;">Kelola Admin</a>
            </div>
        </div>
        <a href="tambah_admin.php" class="btn text-white px-4 py-2 fw-bold shadow-sm" style="background-color: #E53935; border: none; border-radius: 10px; font-size: 15px;">
            + Tambah Admin Baru
        </a>
    </div>

    <div class="card main-card p-2">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3 py-3">ID</th>
                        <th>Username</th>
                        <th>Nama Admin</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="fw-bold text-dark ps-3">#<?= $row['id_admin']; ?></td>
                            <td class="text-dark"><strong><?= htmlspecialchars($row['username']); ?></strong></td>
                            <td class="text-secondary"><?= htmlspecialchars($row['nama_admin']); ?></td>
                            <td class="text-center">
                                <a href="edit_admin.php?id=<?= $row['id_admin']; ?>" class="btn btn-action-edit btn-sm me-1 text-decoration-none">Edit</a>
                                <a href="hapus_admin.php?id=<?= $row['id_admin']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus admin ini?')" class="btn btn-action-delete btn-sm text-decoration-none">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">Belum ada data admin di database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once '../footer.php'; ?>
