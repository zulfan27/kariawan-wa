<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['karyawan_id'])) {
    redirect(is_admin() ? '/karyawan-wa/admin/index.php' : '/karyawan-wa/absensi/index.php');
}

$pageTitle = 'Beranda';
require __DIR__ . '/includes/header.php';
?>

<section class="hero mb-4">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge text-bg-light mb-3">WEB API &middot; WHATSAPP GATEWAY</span>
            <h1 class="display-5 fw-bold">Kelola karyawan lebih mudah.</h1>
            <p class="lead mb-4">Registrasi, data karyawan, dan absensi terhubung dengan notifikasi WhatsApp melalui Fonnte.</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-light btn-lg" href="/karyawan-wa/auth/register.php">Daftar Karyawan</a>
                <a class="btn btn-outline-light btn-lg" href="/karyawan-wa/auth/login.php">Login</a>
            </div>
        </div>
        <div class="col-lg-4 text-center">
            <div style="font-size: 100px; line-height: 1;">👥</div>
            <div class="opacity-75 mt-2">Register &middot; CRUD &middot; Absensi</div>
        </div>
    </div>
</section>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <h5>🔐 Akun Aman</h5>
            <p class="mb-0 muted">Password disimpan dengan <code>password_hash()</code> dan seluruh query menggunakan prepared statement.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <h5>💬 Notifikasi WhatsApp</h5>
            <p class="mb-0 muted">Pemberitahuan otomatis saat registrasi, pembaruan data, penghapusan, dan absensi melalui Fonnte.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <h5>📊 Rekap Absensi</h5>
            <p class="mb-0 muted">Dashboard admin menyajikan ringkasan real-time dan rekap laporan kehadiran yang dapat diunduh.</p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
