<?php
// logout.php
include_once __DIR__ . '/koneksi.php';
session_destroy();
header("Location: index.php");
exit();
?>
