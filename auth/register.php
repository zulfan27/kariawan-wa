<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../api/fonnte.php';

if (!empty($_SESSION['karyawan_id'])) {
    redirect('/karyawan-wa/absensi/index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nik        = trim($_POST['nik'] ?? '');
    $nama       = trim($_POST['nama'] ?? '');
    $jabatan    = trim($_POST['jabatan'] ?? '');
    $no_hp      = trim($_POST['no_hp'] ?? '');
    $email      = strtolower(trim($_POST['email'] ?? ''));
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nik === '' || $nama === '' || $jabatan === '' || $no_hp === '' || $email === '' || $password === '' || $konfirmasi === '') {
        $errors[] = 'Semua kolom wajib diisi.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter.';
    }

    if ($password !== $konfirmasi) {
        $errors[] = 'Password dan konfirmasi password tidak sama.';
    }

    if ($no_hp !== '' && !preg_match('/^[0-9+() -]{8,25}$/', $no_hp)) {
        $errors[] = 'Format nomor WhatsApp tidak valid.';
    }

    if (!$errors) {
        $st = $pdo->prepare('SELECT id FROM karyawan WHERE nik = ? OR email = ?');
        $st->execute([$nik, $email]);
        if ($st->fetch()) {
            $errors[] = 'NIK atau email sudah terdaftar.';
        }
    }

    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO karyawan (nik, nama, jabatan, no_hp, email, password) VALUES (?, ?, ?, ?, ?, ?)');
        $st->execute([
            $nik,
            $nama,
            $jabatan,
            $no_hp,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
        ]);

        $msgKaryawan = "REGISTRASI BERHASIL\nHalo {$nama}.\nData Anda telah berhasil didaftarkan sebagai karyawan.\nNIK: {$nik}\nJabatan: {$jabatan}.";
        $msgAdmin    = "KARYAWAN BARU TERDAFTAR\nNama: {$nama}\nNIK: {$nik}\nJabatan: {$jabatan}\nEmail: {$email}";

        $wa1 = kirim_wa($no_hp, $msgKaryawan);
        $wa2 = kirim_wa_admin($msgAdmin);

        $notifKaryawan = $wa1['ok'] ? 'WA karyawan terkirim.' : 'WA karyawan: ' . $wa1['message'];
        $notifAdmin    = $wa2['ok'] ? 'WA admin terkirim.' : 'WA admin: ' . $wa2['message'];

        flash('success', "Registrasi berhasil. {$notifKaryawan} {$notifAdmin}");
        redirect('/karyawan-wa/auth/login.php');
    }
}

$pageTitle = 'Register';
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrap">
    <div class="card p-4 p-md-5">
        <h2 class="fw-bold mb-1">Registrasi Karyawan</h2>
        <p class="muted mb-4">Lengkapi data di bawah untuk membuat akun baru.</p>

        <?php if ($errors): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nik" class="form-label">NIK</label>
                    <input class="form-control" type="text" id="nik" name="nik" required value="<?= e($_POST['nik'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input class="form-control" type="text" id="nama" name="nama" required value="<?= e($_POST['nama'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <input class="form-control" type="text" id="jabatan" name="jabatan" required value="<?= e($_POST['jabatan'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label for="no_hp" class="form-label">Nomor WhatsApp</label>
                    <input class="form-control" type="text" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx" required value="<?= e($_POST['no_hp'] ?? '') ?>">
                </div>

                <div class="col-12">
                    <label for="email" class="form-label">Email</label>
                    <input class="form-control" type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Password (min. 8 karakter)</label>
                    <input class="form-control" type="password" id="password" name="password" required minlength="8">
                </div>

                <div class="col-md-6">
                    <label for="konfirmasi" class="form-label">Konfirmasi Password</label>
                    <input class="form-control" type="password" id="konfirmasi" name="konfirmasi" required minlength="8">
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary w-100 py-2">Daftar Sekarang</button>
                </div>
            </div>
        </form>

        <p class="mt-4 mb-0 text-center text-secondary">
            Sudah punya akun? <a href="/karyawan-wa/auth/login.php" class="text-decoration-none fw-semibold">Login di sini</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
