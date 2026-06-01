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

<?php include_once '../header.php'; ?>
<style>
    .form-card {
        background: #ffffff;
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 24px rgba(0,0,0,0.02);
    }
</style>
<div class="container my-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card form-card p-5">
                <h2 class="fw-bold mb-2" style="color: #E53935; letter-spacing: -0.5px;">Edit Peserta</h2>
                <p class="text-muted small mb-4">Perbarui informasi data peserta secara manual</p>

                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">Nama <span style="color: #E53935;">*</span></label>
                        <input type="text" name="nama" class="form-control py-2" value="<?= htmlspecialchars($data['nama']) ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">NPM <span style="color: #E53935;">*</span></label>
                            <input type="text" name="npm" class="form-control py-2" value="<?= htmlspecialchars($data['npm']) ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">Jurusan <span style="color: #E53935;">*</span></label>
                            <input type="text" name="jurusan" class="form-control py-2" value="<?= htmlspecialchars($data['jurusan']) ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">Email <span style="color: #E53935;">*</span></label>
                            <input type="email" name="email" class="form-control py-2" value="<?= htmlspecialchars($data['email']) ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">No HP <span style="color: #E53935;">*</span></label>
                            <input type="text" name="no_hp" class="form-control py-2" value="<?= htmlspecialchars($data['no_hp']) ?>" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold text-secondary mb-2">Password (Opsional)</label>
                        <input type="password" name="password" class="form-control py-2" placeholder="Isi hanya jika ingin mengubah password peserta" style="border-radius: 8px; border: 1px solid #ddd;">
                        <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengubah password lama.</small>
                    </div>
                    
                    <div class="d-flex gap-3 pt-3">
                        <button type="submit" name="update" class="btn px-5 fw-bold" style="background-color: #FFB300; color: white; border: none; border-radius: 8px;">Simpan Perubahan</button>
                        <a href="peserta.php" class="btn btn-outline-secondary px-5 fw-bold" style="border-radius: 8px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include_once '../footer.php'; ?>
