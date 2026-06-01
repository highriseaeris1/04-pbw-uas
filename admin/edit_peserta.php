<?php

// novellea: fixed connection, include path, id column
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

Jurusan :
<input type="text"
name="jurusan"
value="<?= $data['jurusan'] ?>">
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

Password (isi jika ingin ganti) :
<input type="password"
name="password"
placeholder="Biarkan kosong jika tidak diganti">
<br><br>

<button name="update">
Update
</button>

</form>