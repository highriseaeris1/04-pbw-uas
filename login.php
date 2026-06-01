<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    $cek = mysqli_query(
        $conn,
        "SELECT * FROM peserta WHERE email='$email'"
    );

    if (mysqli_num_rows($cek) > 0) {

        $data = mysqli_fetch_assoc($cek);

        if (password_verify($password, $data['password'])) {

            $_SESSION['id_peserta'] = $data['id_peserta'];
            $_SESSION['nama']       = $data['nama'];

            header("Location: peserta/dashboard.php");
            exit();

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Peserta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn {
            border-radius: 10px;
        }
        .form-control {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card">
                <div class="card-header bg-success text-white py-3 text-center rounded-top"
                     style="border-radius: 15px 15px 0 0;">
                    <h5 class="mb-0 fw-semibold">Login Peserta</h5>
                </div>

                <div class="card-body p-4">

                    <?php if (isset($error)): ?>
                    <div class="alert alert-danger rounded-3">
                        <?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="email@contoh.com" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Masukkan password" required>
                        </div>

                        <button name="login" class="btn btn-success w-100">
                            Login
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">
                            Login sebagai admin?
                            <a href="login_admin.php">Klik di sini</a>
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>