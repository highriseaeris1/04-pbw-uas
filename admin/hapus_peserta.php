<?php

include '../koneksi.php';

$id = $_GET['id'];

mysqli_query(
$koneksi,
"DELETE FROM peserta
WHERE id='$id'"
);

header("Location: peserta.php");