<?php
include __DIR__ . '/../koneksi.php';

if(isset($_POST['simpan'])){
$nama=$_POST['nama'];
$npm=$_POST['npm'];
$jurusan=$_POST['jurusan'];
$email=$_POST['email'];
$no_hp=$_POST['no_hp'];
$password=password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($conn,
"INSERT INTO peserta
(nama,npm,jurusan,email,no_hp,password)
VALUES
('$nama','$npm','$jurusan','$email','$no_hp','$password')");

header("Location: peserta.php");
}
?>

<form method="POST" style="max-width: 500px; margin: 50px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">

<h3 style="margin-bottom: 20px; color: #E53935; font-weight: 700;">Tambah Peserta Baru</h3>

<div class="mb-3">
<label>Nama:</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>NPM:</label>
<input type="text" name="npm" class="form-control" required>
</div>

<div class="mb-3">
<label>Jurusan:</label>
<input type="text" name="jurusan" class="form-control" required>
</div>

<div class="mb-3">
<label>Email:</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>No HP:</label>
<input type="text" name="no_hp" class="form-control" required>
</div>

<div class="mb-3">
<label>Password:</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="simpan" class="btn btn-success w-100">Simpan</button>

</form>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
</style>
