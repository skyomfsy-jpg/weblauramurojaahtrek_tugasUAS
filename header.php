<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'MurojaahTrack';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | MurojaahTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light site-nav">
    <div class="container">
        <a class="navbar-brand" href="<?= !empty($_SESSION['user_id']) ? 'dashboard.php' : 'index.php' ?>">
            <span class="brand-mark"><i class="bi bi-book-half"></i></span> murojaah<span class="brand-light">track</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <a class="nav-link" href="dashboard.php">Ringkasan</a>
                    <a class="nav-link" href="targets.php">Target saya</a>
                    <a class="nav-link" href="history.php">Riwayat</a>
                    <span class="nav-user"><?= e($_SESSION['nama'] ?? 'Pengguna') ?></span>
                    <a class="btn btn-sm btn-outline-dark ms-lg-2" href="logout.php">Keluar</a>
                <?php else: ?>
                    <a class="nav-link" href="login.php">Masuk</a>
                    <a class="btn btn-sm btn-dark-green" href="register.php">Buat akun</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main class="container page-wrap">
<?php if ($msg = flash('success')): ?>
    <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>
