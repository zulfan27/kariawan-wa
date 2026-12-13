<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../api/fonnte.php';

require_admin();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$s = $pdo->prepare('SELECT * FROM karyawan WHERE id = ?');
$s->execute([$id]);
$row = $s->fetch();

if (!$row) {
    flash('danger', 'Data karyawan tidak ditemukan.');
    redirect('/karyawan-wa/karyawan/index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nik     = trim($_POST['nik'] ?? '');
    $nama    = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $hp      = trim($_POST['no_hp'] ?? '');
    $email   = strtolower(trim($_POST['email'] ?? ''));

    if ($nik === '' || $nama === '' || $jabatan === '' || $hp === '' || $email === '') {
        $errors[] = 'Semua kolom wajib diisi.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if ($hp !== '' && !preg_match('/^[0-9+() -]{8,25}$/', $hp)) {
        $errors[] = 'Format nomor WhatsApp tidak valid.';
    }

    if (!$errors) {
        $q = $pdo->prepare('SELECT id FROM karyawan WHERE (nik = ? OR email = ?) AND id <> ?');
        $q->execute([$nik, $email, $id]);
        if ($q->fetch()) {
            $errors[] = 'NIK atau email telah digunakan oleh karyawan lain.';
        }
    }

    if (!$errors) {
        $q = $pdo->prepare('UPDATE karyawan SET nik = ?, nama = ?, jabatan = ?, no_hp = ?, email = ? WHERE id = ?');
        $q->execute([$nik, $nama, $jabatan, $hp, $email, $id]);

        $pesanWa = "PEMBARUAN DATA KARYAWAN\n"
            . "Halo {$nama},\n"
            . "Data akun Anda telah diperbarui oleh admin.\n"
            . "NIK: {$nik}\n"
            . "Jabatan: {$jabatan}";

        kirim_wa($hp, $pesanWa);

        flash('success', 'Data karyawan berhasil diperbarui.');
        redirect('/karyawan-wa/karyawan/index.php');
    }

    $row = array_merge($row, [
        'nik'     => $nik,
        'nama'    => $nama,
        'jabatan' => $jabatan,
        'no_hp'   => $hp,
        'email'   => $email,
    ]);
}

$pageTitle = 'Edit Karyawan';
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrap">
    <div class="card p-4 p-md-5">
        <h2 class="fw-bold mb-1">Edit Karyawan</h2>
        <p class="muted mb-4">Perbarui informasi karyawan: <strong><?= e($row['nama']) ?></strong></p>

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
            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="mb-3">
                <label for="nik" class="form-label">NIK</label>
                <input class="form-control" type="text" id="nik" name="nik" value="<?= e($row['nik']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input class="form-control" type="text" id="nama" name="nama" value="<?= e($row['nama']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input class="form-control" type="text" id="jabatan" name="jabatan" value="<?= e($row['jabatan']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">Nomor WhatsApp</label>
                <input class="form-control" type="text" id="no_hp" name="no_hp" value="<?= e($row['no_hp']) ?>" required>
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= e($row['email']) ?>" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a class="btn btn-light" href="/karyawan-wa/karyawan/index.php">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
