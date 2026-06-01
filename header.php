<?php
// header.php
// WAJIB ditaruh di baris paling atas agar seluruh halaman (termasuk detail_event) mengenali status login
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/koneksi.php';
// novellea: dynamic base url calculation to prevent hardcoded paths
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$doc_root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
$dir = str_replace('\\', '/', __DIR__);
$base_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . str_replace($doc_root, '', $dir) . "/";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dhikara Nirmala</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        :root { --primary-red: #E53935; --bg-light: #F8F9FA; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-light); color: #333; }
        .navbar { background: #ffffff !important; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 700; color: var(--primary-red) !important; font-size: 22px; display: flex; align-items: center; text-decoration: none; }
        .logo-dot { background: var(--primary-red); width: 14px; height: 14px; border-radius: 50%; display: inline-block; margin-right: 10px; }
        .nav-link { font-weight: 500; color: #555 !important; }
        .nav-link:hover { color: var(--primary-red) !important; }
        .btn-dhikara { background: var(--primary-red); color: white; border-radius: 8px; padding: 6px 20px; font-weight: 600; border: none; text-decoration: none; display: inline-block; }
        .btn-dhikara:hover { background: #c62828; color: white; }
        .btn-outline-dhikara { border: 1px solid var(--primary-red); color: var(--primary-red); border-radius: 8px; padding: 5px 18px; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-outline-dhikara:hover { background: var(--primary-red); color: white; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg py-3">
    <div class="container">
        <a class="navbar-brand" href="<?= $base_url; ?>index.php">
            <span class="logo-dot"></span>Dhikara Nirmala
        </a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto d-flex align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="<?= $base_url; ?>index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="<?= $base_url; ?>index.php#event">Event</a></li>
                
                <?php if(isset($_SESSION['username_admin'])): ?>
                    <li class="nav-item"><a class="nav-link px-3 fw-bold text-danger" href="<?= $base_url; ?>admin/dashboard.php">💼 Panel Admin</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-dhikara" href="<?= $base_url; ?>logout.php">Logout</a></li>
                
                <?php elseif(isset($_SESSION['id_peserta'])): ?>
                    <li class="nav-item"><a class="nav-link px-3 text-dark" href="<?= $base_url; ?>peserta/dashboard.php">Hi, <strong><?= htmlspecialchars($_SESSION['nama_peserta']); ?></strong>! 👋</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-dhikara" href="<?= $base_url; ?>logout.php">Logout</a></li>
                
                <?php else: ?>
                    <li class="nav-item ms-3"><a class="btn btn-outline-dhikara" href="<?= $base_url; ?>login.php">Login</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-dhikara" href="<?= $base_url; ?>signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
