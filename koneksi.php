<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_event"
);

if (!$koneksi) {
    die("Koneksi database gagal!");
}

?>