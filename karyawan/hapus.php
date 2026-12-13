<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../api/fonnte.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/karyawan-wa/karyawan/index.php');
}

verify_csrf();

$id = (int) ($_POST['id'] ?? 0);

if ($id === (int) $_SESSION['karyawan_id']) {
    flash('danger', 'Akun yang sedang digunakan tidak dapat dihapus.');
    redirect('/karyawan-wa/karyawan/index.php');
}

$s = $pdo->prepare('SELECT id, nama, nik, no_hp FROM karyawan WHERE id = ?');
$s->execute([$id]);
$r = $s->fetch();

if (!$r) {
    flash('danger', 'Data karyawan tidak ditemukan.');
    redirect('/karyawan-wa/karyawan/index.php');
}

// Kirim notifikasi WhatsApp pemberitahuan sebelum data dihapus
$pesanWa = "PEMBERITAHUAN PENGHAPUSAN DATA\n"
    . "Halo {$r['nama']},\n"
    . "Data akun karyawan Anda telah dihapus dari sistem oleh admin.";

$wa = kirim_wa($r['no_hp'], $pesanWa);

$d = $pdo->prepare('DELETE FROM karyawan WHERE id = ?');
$d->execute([$id]);

flash('success', 'Data karyawan berhasil dihapus. Status notifikasi WA: ' . $wa['message']);
redirect('/karyawan-wa/karyawan/index.php');
