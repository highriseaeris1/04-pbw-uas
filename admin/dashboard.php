<?php
// admin/dashboard.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Mundur satu folder untuk mengambil koneksi.php di root
include_once __DIR__ . '/../koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

// Proses hapus event jika tombol hapus diklik
if (isset($_GET['delete'])) {
    $id_del = intval($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM event WHERE id_event = '$id_del'");
    if ($del) {
        echo "<script>alert('Event berhasil dihapus!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus event.');</script>";
    }
}

$query = mysqli_query($conn, "SELECT * FROM event ORDER BY tanggal DESC");
?>
<?php include_once '../header.php'; ?>
<style>
    /* Styling Kartu Tabel */
    .main-card {
        background: #ffffff;
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 24px rgba(0,0,0,0.02);
        overflow: hidden;
    }
    .table thead {
        background-color: #FFF5F5;
    }
    .table th {
        color: var(--primary-red);
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: none;
    }
    .table td {
        font-size: 15px;
        color: #495057;
        padding: 16px 12px;
    }
    /* Badge Jenis Event Custom */
    .badge-gratis {
        background-color: #E8F5E9;
        color: #2E7D32;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 8px;
    }
    .badge-berbayar {
        background-color: #EFEBE9;
        color: #4E342E;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 8px;
    }
    /* Tombol Aksi */
    .btn-action-edit {
        background-color: #FFB300;
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        transition: all 0.2s;
    }
    .btn-action-edit:hover {
        background-color: #FF9800;
        color: white;
    }
    .btn-action-delete {
        background-color: var(--primary-red);
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        transition: all 0.2s;
    }
    .btn-action-delete:hover {
        background-color: #C62828;
        color: white;
    }
</style>

<div class="container mb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.5px;">Kelola Event Kampus</h2>
            <p class="text-muted small m-0">Tambah, ubah, atau hapus data event operasional dengan mudah.</p>
        </div>
        <a href="tambah_event.php" class="btn text-white px-4 py-2.5 fw-bold shadow-sm" style="background-color: #E53935; border: none; border-radius: 10px; font-size: 15px;">
            + Tambah Event Baru
        </a>
    </div>

    <div class="card main-card p-2">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3 py-3">Nama Event</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="fw-bold text-dark ps-3"><?= htmlspecialchars($row['nama_event']); ?></td>
                            <td class="text-secondary"><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                            <td>
                                <?php if ($row['jenis_event'] == 'Gratis'): ?>
                                    <span class="badge-gratis">Gratis</span>
                                <?php else: ?>
                                    <span class="badge-berbayar">Berbayar</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-dark">
                                <?= $row['jenis_event'] == 'Gratis' ? 'Rp 0' : 'Rp ' . number_format($row['harga'], 0, ',', '.'); ?>
                            </td>
                            <td class="text-center">
                                <a href="edit_event.php?id=<?= $row['id_event']; ?>" class="btn btn-action-edit btn-sm me-1 text-decoration-none">Edit</a>
                                <a href="dashboard.php?delete=<?= $row['id_event']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus event ini?')" class="btn btn-action-delete btn-sm text-decoration-none">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Belum ada data event di database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>