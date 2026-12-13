<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../api/fonnte.php';

require_admin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nik     = trim($_POST['nik'] ?? '');
    $nama    = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $hp      = trim($_POST['no_hp'] ?? '');
    $email   = strtolower(trim($_POST['email'] ?? ''));
    $pw      = $_POST['password'] ?? '';

    if ($nik === '' || $nama === '' || $jabatan === '' || $hp === '' || $email === '' || $pw === '') {
        $errors[] = 'Semua kolom wajib diisi.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if ($hp !== '' && !preg_match('/^[0-9+() -]{8,25}$/', $hp)) {
        $errors[] = 'Format nomor WhatsApp tidak valid.';
    }

    if (strlen($pw) < 8) {
        $errors[] = 'Password minimal 8 karakter.';
    }

    if (!$errors) {
        $s = $pdo->prepare('SELECT id FROM karyawan WHERE nik = ? OR email = ?');
        $s->execute([$nik, $email]);
        if ($s->fetch()) {
            $errors[] = 'NIK atau email sudah digunakan oleh karyawan lain.';
        }
    }

    if (!$errors) {
        $s = $pdo->prepare('INSERT INTO karyawan (nik, nama, jabatan, no_hp, email, password) VALUES (?, ?, ?, ?, ?, ?)');
        $s->execute([
            $nik,
            $nama,
            $jabatan,
            $hp,
            $email,
            password_hash($pw, PASSWORD_DEFAULT),
        ]);

        kirim_wa($hp, "Data karyawan Anda telah didaftarkan oleh admin.\nNama: {$nama}\nNIK: {$nik}\nJabatan: {$jabatan}.");

        flash('success', 'Data karyawan baru berhasil ditambahkan.');
        redirect('/karyawan-wa/karyawan/index.php');
    }
}

$pageTitle = 'Tambah Karyawan';
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrap">
    <div class="card p-4 p-md-5">
        <h2 class="fw-bold mb-1">Tambah Karyawan</h2>
        <p class="muted mb-4">Masukkan informasi detail karyawan baru.</p>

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

            <div class="mb-3">
                <label for="nik" class="form-label">NIK</label>
                <input class="form-control" type="text" id="nik" name="nik" value="<?= e($_POST['nik'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input class="form-control" type="text" id="nama" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input class="form-control" type="text" id="jabatan" name="jabatan" value="<?= e($_POST['jabatan'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">Nomor WhatsApp</label>
                <input class="form-control" type="text" id="no_hp" name="no_hp" placeholder="08xxxxxxxxxx" value="<?= e($_POST['no_hp'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password Awal (minimal 8 karakter)</label>
                <input class="form-control" type="password" id="password" name="password" minlength="8" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Karyawan</button>
                <a class="btn btn-light" href="/karyawan-wa/karyawan/index.php">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
