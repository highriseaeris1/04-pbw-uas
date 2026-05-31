<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Peserta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Dashboard Peserta</h2>

<div class="card p-3">

<h4>
Selamat Datang,
<?= $_SESSION['nama']; ?>
</h4>

<p>
Silakan lihat dan edit profil Anda.
</p>

<a href="profile.php"
class="btn btn-primary">
Profil Saya
</a>

</div>

</div>

</body>
</html>