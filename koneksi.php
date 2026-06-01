<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_event"
);

if (!$conn) {
    die("Koneksi database gagal!");
}

?>