<?php
// novellea: fixed connection variable, include path
include __DIR__ . '/../koneksi.php';

$data = mysqli_query(
$conn,
"SELECT * FROM peserta"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Peserta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
<style>
    body { font-family: 'Poppins', sans-serif; background-color: #F8F9FA; }
    .navbar-brand { color: #E53935; font-weight: 700; }
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg" style="background-color: #ffffff; box-shadow: 0 2px 15px rgba(0,0,0,0.04);">
    <div class="container">
        <span class="navbar-brand">📋 Data Peserta</span>
        <a href="dashboard.php" class="ms-auto btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</nav>

<div class="container mt-5">

<a href="tambah_peserta.php" class="btn btn-success mb-3">+ Tambah Peserta</a>

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Nama</th>
<th>NPM</th>
<th>Jurusan</th>
<th>Email</th>
<th>No HP</th>
<th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_array($data)){ ?>

<tr>
<td><?= $d['id_peserta'] ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['npm'] ?></td>
<td><?= $d['jurusan'] ?></td>
<td><?= $d['email'] ?></td>
<td><?= $d['no_hp'] ?></td>
<td>
<a href="edit_peserta.php?id=<?= $d['id_peserta'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus_peserta.php?id=<?= $d['id_peserta'] ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
