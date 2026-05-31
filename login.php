<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];

    $cek = mysqli_query(
        $koneksi,
        "SELECT * FROM peserta WHERE email='$email'"
    );

    if(mysqli_num_rows($cek) > 0){

        $data = mysqli_fetch_assoc($cek);

        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];

        header("Location: peserta/dashboard.php");

    } else {

        echo "Email tidak ditemukan";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>

<body>

<h2>Login Peserta</h2>

<form method="POST">

Email :
<input type="email" name="email">

<br><br>

<button name="login">
Login
</button>

</form>

</body>
</html>