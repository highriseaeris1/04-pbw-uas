<?php
// koneksi.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "pbw_master";
$pass = "T7#mK2\$pL9@vR5%xX4!jB8^nC3&wM6*zV1_yS9+dF0=hJ4-tY7~pL2[kR5]cN8{Q";
$db   = "db_event_kampus";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi ke database MySQL gagal: " . mysqli_connect_error());
}

if (!function_exists('sanitize')) {
    function sanitize($data) {
        global $conn;
        return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
    }
}
?>
