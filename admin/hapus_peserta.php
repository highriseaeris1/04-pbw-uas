<?php

// novellea: fixed connection, include path, id column
include __DIR__ . '/../koneksi.php';

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM peserta
WHERE id_peserta='$id'"
);

header("Location: peserta.php");