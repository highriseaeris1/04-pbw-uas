<?php
// admin/hapus_admin.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . '/../koneksi.php';

// Proteksi halaman admin
if (!isset($_SESSION['username_admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

$id_admin = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Validasi bahwa admin yang akan dihapus ada di database
$query = mysqli_query($conn, "SELECT * FROM admin WHERE id_admin = '$id_admin'");
if (mysqli_num_rows($query) === 0) {
    echo "<script>alert('Admin tidak ditemukan!'); window.location='kelola_admin.php';</script>";
    exit();
}

// Hapus admin dari database
$delete = mysqli_query($conn, "DELETE FROM admin WHERE id_admin = '$id_admin'");
if ($delete) {
    echo "<script>alert('Admin berhasil dihapus!'); window.location='kelola_admin.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus admin. Terjadi kesalahan sistem.'); window.location='kelola_admin.php';</script>";
}
exit();
?>
