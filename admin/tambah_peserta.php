<?php
// novellea: fixed connection variable, include path, and added missing fields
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

<form method="POST">

Nama :
<input type="text" name="nama"><br><br>

NPM :
<input type="text" name="npm"><br><br>

Jurusan :
<input type="text" name="jurusan"><br><br>

Email :
<input type="email" name="email"><br><br>

No HP :
<input type="text" name="no_hp"><br><br>

Password :
<input type="password" name="password"><br><br>

<button name="simpan">
Simpan
</button>

</form>