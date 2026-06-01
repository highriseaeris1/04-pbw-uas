<?php
include __DIR__ . '/../koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_array(
mysqli_query(
$conn,
"SELECT * FROM peserta WHERE id_peserta='$id'"
));

if(isset($_POST['update'])){
$nama=$_POST['nama'];
$npm=$_POST['npm'];
$jurusan=$_POST['jurusan'];
$email=$_POST['email'];
$no_hp=$_POST['no_hp'];

if(!empty($_POST['password'])){
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query(
    $conn,
    "UPDATE peserta SET
    nama='$nama', npm='$npm', jurusan='$jurusan', email='$email', no_hp='$no_hp', password='$password'
    WHERE id_peserta='$id'"
    );
} else {
    mysqli_query(
    $conn,
    "UPDATE peserta SET
    nama='$nama', npm='$npm', jurusan='$jurusan', email='$email', no_hp='$no_hp'
    WHERE id_peserta='$id'"
    );
}

header("Location: peserta.php");
}
?>

<form method="POST" style="max-width: 500px; margin: 50px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">

<h3 style="margin-bottom: 20px; color: #FFB300; font-weight: 700;">Edit Peserta</h3>

<div class="mb-3">
<label>Nama:</label>
<input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
</div>

<div class="mb-3">
<label>NPM:</label>
<input type="text" name="npm" class="form-control" value="<?= $data['npm'] ?>" required>
</div>

<div class="mb-3">
<label>Jurusan:</label>
<input type="text" name="jurusan" class="form-control" value="<?= $data['jurusan'] ?>" required>
</div>

<div class="mb-3">
<label>Email:</label>
<input type="email" name="email" class="form-control" value="<?= $data['email'] ?>" required>
</div>

<div class="mb-3">
<label>No HP:</label>
<input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp'] ?>" required>
</div>

<div class="mb-3">
<label>Password (isi jika ingin ganti):</label>
<input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak diganti">
</div>

<button type="submit" name="update" class="btn btn-warning w-100">Update</button>

</form>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
</style>
