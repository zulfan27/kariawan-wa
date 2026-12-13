<?php
require_once __DIR__ . '/functions.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$userNav = isset($pdo) ? current_user($pdo) : null;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? APP_NAME) ?> - <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/karyawan-wa/assets/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark nav-main">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/karyawan-wa/index.php">👥 KaryawanWA</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <div class="navbar-nav ms-auto align-items-lg-center">
                    <?php if ($userNav): ?>
                        <a class="nav-link" href="/karyawan-wa/absensi/index.php">Absensi</a>
                        <?php if (is_admin()): ?>
                            <a class="nav-link" href="/karyawan-wa/admin/index.php">Dashboard</a>
                            <a class="nav-link" href="/karyawan-wa/karyawan/index.php">Karyawan</a>
                        <?php endif; ?>
                        <span class="navbar-text mx-lg-2 fw-medium text-light"><?= e($userNav['nama']) ?></span>
                        <a class="nav-link text-warning" href="/karyawan-wa/auth/logout.php">Logout</a>
                    <?php else: ?>
                        <a class="nav-link" href="/karyawan-wa/auth/login.php">Login</a>
                        <a class="nav-link" href="/karyawan-wa/auth/register.php">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
