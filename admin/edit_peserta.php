<?php

include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_array(
mysqli_query(
$koneksi,
"SELECT * FROM peserta WHERE id='$id'"
));

if(isset($_POST['update'])){

$nama=$_POST['nama'];
$npm=$_POST['npm'];
$email=$_POST['email'];
$no_hp=$_POST['no_hp'];

mysqli_query(
$koneksi,
"UPDATE peserta SET
nama='$nama',
npm='$npm',
email='$email',
no_hp='$no_hp'
WHERE id='$id'"
);

header("Location: peserta.php");
}
?>

<form method="POST">

Nama :
<input type="text"
name="nama"
value="<?= $data['nama'] ?>">
<br><br>

NPM :
<input type="text"
name="npm"
value="<?= $data['npm'] ?>">
<br><br>

Email :
<input type="email"
name="email"
value="<?= $data['email'] ?>">
<br><br>

No HP :
<input type="text"
name="no_hp"
value="<?= $data['no_hp'] ?>">
<br><br>

<button name="update">
Update
</button>

</form>