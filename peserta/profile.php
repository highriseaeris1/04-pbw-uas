<?php

session_start();
include '../koneksi.php';

$id = $_SESSION['id'];

$data = mysqli_fetch_array(
mysqli_query(
$koneksi,
"SELECT * FROM peserta
WHERE id='$id'"
));
?>

<h2>Profil Saya</h2>

<table>

<tr>
<td>Nama</td>
<td><?= $data['nama'] ?></td>
</tr>

<tr>
<td>NPM</td>
<td><?= $data['npm'] ?></td>
</tr>

<tr>
<td>Email</td>
<td><?= $data['email'] ?></td>
</tr>

<tr>
<td>No HP</td>
<td><?= $data['no_hp'] ?></td>
</tr>

</table>