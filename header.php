<?php
// header.php
// WAJIB ditaruh di baris paling atas agar seluruh halaman mengenali status login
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
    <link rel="shortcut icon" href="<?= $base_url; ?>favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <style>
        :root { --primary-red: #E53935; --bg-light: #F8F9FA; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-light); color: #333; }
        .navbar { background: #ffffff !important; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .btn-dhikara { background-color: var(--primary-red); color: white; border-radius: 8px; font-weight: 500; border: none; }
        .btn-dhikara:hover { background-color: #C62828; color: white; }
        .btn-outline-dhikara { border: 1px solid var(--primary-red); color: var(--primary-red); border-radius: 8px; font-weight: 500; }
        .btn-outline-dhikara:hover { background-color: var(--primary-red); color: white; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100" style="background-color: #f5f7fa;">

<?php
$is_admin_page = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false);
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    /* GLOBAL ADMIN TABLE STYLING */
    .main-card {
        background: #ffffff;
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 24px rgba(0,0,0,0.02);
        overflow: hidden;
    }
    .main-card .table thead {
        background-color: #FFF5F5;
    }
    .main-card .table th {
        color: var(--primary-red);
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: none;
    }
    .main-card .table td {
        font-size: 15px;
        color: #495057;
        padding: 16px 12px;
        vertical-align: middle;
    }
    .btn-action-edit {
        background-color: #FFB300;
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        transition: all 0.2s;
        font-size: 13px;
        text-decoration: none;
        display: inline-block;
    }
    .btn-action-edit:hover {
        background-color: #FF9800;
        color: white;
    }
    .btn-action-delete {
        background-color: var(--primary-red);
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        transition: all 0.2s;
        font-size: 13px;
        text-decoration: none;
        display: inline-block;
    }
    .btn-action-delete:hover {
        background-color: #C62828;
        color: white;
    }
    /* Badge Status (Success/Warning/Danger/Info) */
    .badge-status {
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
    }
    .badge-status-success { background-color: #E8F5E9; color: #2E7D32; }
    .badge-status-warning { background-color: #FFF8E1; color: #F57F17; }
    .badge-status-danger { background-color: #FFEBEE; color: #C62828; }
    .badge-status-info { background-color: #E3F2FD; color: #1565C0; }
</style>

<!-- PUBLIC NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark" href="<?= $base_url; ?>index.php">Dhikara<span style="color: #E53935;">Nirmala</span></a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto d-flex align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="<?= $base_url; ?>index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="<?= $base_url; ?>index.php#event">Event</a></li>
                
                <?php if(isset($_SESSION['username_admin'])): ?>
                    <li class="nav-item"><a class="nav-link px-3 fw-bold text-dark" href="<?= $base_url; ?>admin/dashboard.php">Dashboard Admin</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-dhikara px-4" href="<?= $base_url; ?>logout.php">Logout</a></li>
                
                <?php elseif(isset($_SESSION['id_peserta'])): ?>
                    <li class="nav-item">
                        <a class="nav-link px-3 text-dark" href="<?= $base_url; ?>peserta/dashboard-peserta.php">Hi, <strong><?= htmlspecialchars($_SESSION['nama_peserta']); ?></strong>! 👋</a>
                    </li>
                    <li class="nav-item ms-2"><a class="btn btn-dhikara px-4" href="<?= $base_url; ?>logout.php">Logout</a></li>
                
                <?php else: ?>
                    <li class="nav-item ms-3"><a class="btn btn-outline-dhikara px-4" href="<?= $base_url; ?>login.php">Login</a></li>
                    <li class="nav-item ms-2"><a class="btn btn-dhikara px-4" href="<?= $base_url; ?>signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>