<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){

$nama=$_POST['nama'];
$npm=$_POST['npm'];
$email=$_POST['email'];
$no_hp=$_POST['no_hp'];

mysqli_query($koneksi,
"INSERT INTO peserta
(nama,npm,email,no_hp)
VALUES
('$nama','$npm','$email','$no_hp')");

header("Location: peserta.php");
}
?>

<form method="POST">

Nama :
<input type="text" name="nama"><br><br>

NPM :
<input type="text" name="npm"><br><br>

Email :
<input type="email" name="email"><br><br>

No HP :
<input type="text" name="no_hp"><br><br>

<button name="simpan">
Simpan
</button>

</form>