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
                <h2 class="fw-bold mb-2" style="color: #E53935; letter-spacing: -0.5px;">Tambah Peserta Baru</h2>
                <p class="text-muted small mb-4">Isi form di bawah untuk menambahkan peserta baru secara manual ke sistem</p>

                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary mb-2">Nama <span style="color: #E53935;">*</span></label>
                        <input type="text" name="nama" class="form-control py-2" placeholder="Nama lengkap peserta" required style="border-radius: 8px; border: 1px solid #ddd;">
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">NPM <span style="color: #E53935;">*</span></label>
                            <input type="text" name="npm" class="form-control py-2" placeholder="Nomor Pokok Mahasiswa" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">Jurusan <span style="color: #E53935;">*</span></label>
                            <input type="text" name="jurusan" class="form-control py-2" placeholder="Contoh: Teknik Informatika" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">Email <span style="color: #E53935;">*</span></label>
                            <input type="email" name="email" class="form-control py-2" placeholder="email@contoh.com" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary mb-2">No HP <span style="color: #E53935;">*</span></label>
                            <input type="text" name="no_hp" class="form-control py-2" placeholder="08xxxxxxxxxx" required style="border-radius: 8px; border: 1px solid #ddd;">
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold text-secondary mb-2">Password <span style="color: #E53935;">*</span></label>
                        <input type="password" name="password" class="form-control py-2" placeholder="Buat password untuk peserta" required style="border-radius: 8px; border: 1px solid #ddd;">
                        <small class="text-muted d-block mt-1">Password akan di-hash dan dienkripsi untuk keamanan</small>
                    </div>
                    
                    <div class="d-flex gap-3 pt-3">
                        <button type="submit" name="simpan" class="btn btn-danger px-5 fw-bold" style="background-color: #E53935; border: none; border-radius: 8px;">Simpan Data</button>
                        <a href="peserta.php" class="btn btn-outline-secondary px-5 fw-bold" style="border-radius: 8px;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include_once '../footer.php'; ?>
