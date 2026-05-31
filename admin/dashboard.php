<?php
session_start();
include '../koneksi.php';

$total = mysqli_num_rows(
mysqli_query($koneksi,"SELECT * FROM peserta")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Dashboard Admin</h2>

<div class="card p-3 mb-3">
<h4>Total Peserta : <?= $total ?></h4>
</div>

<a href="peserta.php" class="btn btn-primary">
Kelola Peserta
</a>

<a href="../logout.php" class="btn btn-danger">
Logout
</a>

</div>

</body>
</html>