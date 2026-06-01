<?php
// index.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Panggil koneksi dan header (navbar)
include_once __DIR__ . '/koneksi.php';
include_once __DIR__ . '/header.php';

// Mengambil data event untuk ditampilkan di beranda
$query_event = mysqli_query($conn, "SELECT * FROM event ORDER BY tanggal ASC");
?>

<div class="container my-5 py-5">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -1px;">Temukan &amp; Ikuti <br><span style="color: #E53935;">Event Kampus</span> Terbaik</h1>
            <p class="text-muted">Daftar, bayar, dan dapatkan tiket event kampus dengan mudah.</p>
        </div>
    </div>
</div>

<div class="container my-5" id="event">
    <h3 class="fw-bold text-center mb-5">Event Populer</h3>
    <div class="row g-4">
        <?php if($query_event && mysqli_num_rows($query_event) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($query_event)): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
                        <img src="uploads/<?= $row['gambar_event'] ? $row['gambar_event'] : 'default-event.jpg'; ?>" class="card-img-top" style="height: 220px; object-fit: cover;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-2 text-dark" style="letter-spacing: -0.3px;"><?= htmlspecialchars($row['nama_event']); ?></h5>
                            <p class="text-muted small mb-3"><?= htmlspecialchars(substr($row['deskripsi'], 0, 100)); ?>...</p>
                            <span class="fw-bold " style="color: #E53935; font-size: 16px;">
                                <?= $row['jenis_event'] == 'Gratis' ? 'Gratis' : 'Rp '.number_format($row['harga'], 0, ',', '.'); ?>
                            </span>
                        </div>
                        <div class="card-footer bg-white border-0 p-4 pt-0">
                            <a href="detail_event.php?id=<?= $row['id_event']; ?>" class="btn btn-outline-danger btn-sm w-100 py-2 fw-semibold" style="border-radius: 8px; border-color: #E53935; color: #E53935;">Lihat Detail &amp; Daftar</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted">
                <p>Belum ada event yang tersedia.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php 
// Panggil footer di bagian paling bawah
include_once __DIR__ . '/footer.php'; 
?>