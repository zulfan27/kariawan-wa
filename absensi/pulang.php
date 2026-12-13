<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../api/fonnte.php';

$me = require_login($pdo);
if (!$me) {
    unset($_SESSION['karyawan_id'], $_SESSION['role']);
    flash('warning', 'Sesi login telah kedaluwarsa. Silakan login kembali.');
    redirect('/karyawan-wa/auth/login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/karyawan-wa/absensi/index.php');
}

verify_csrf();
$date = date('Y-m-d');
$time = date('H:i:s');

$s = $pdo->prepare('SELECT * FROM absensi WHERE id_karyawan = ? AND tanggal = ?');
$s->execute([$me['id'], $date]);
$a = $s->fetch();

if (!$a) {
    flash('danger', 'Anda belum melakukan absensi masuk hari ini.');
    redirect('/karyawan-wa/absensi/index.php');
}

if (!empty($a['jam_pulang'])) {
    flash('warning', 'Absensi pulang sudah tercatat sebelumnya.');
    redirect('/karyawan-wa/absensi/index.php');
}

try {
    $s = $pdo->prepare('UPDATE absensi SET jam_pulang = ? WHERE id = ?');
    $s->execute([$time, $a['id']]);

    $jamMasuk  = !empty($a['jam_masuk']) ? date('H:i', strtotime($a['jam_masuk'])) : '—';
    $jamPulang = date('H:i', strtotime($time));
    $ketPulang = ($time < JAM_PULANG_KERJA) ? ' (Pulang awal sebelum 16:00)' : '';

    $msg = "ABSENSI PULANG\n"
        . "Nama: {$me['nama']}\n"
        . "Tanggal: " . date('d F Y') . "\n"
        . "Jam Masuk: {$jamMasuk}\n"
        . "Jam Pulang: {$jamPulang}{$ketPulang}\n"
        . "Status: Pulang.";

    $wa = kirim_wa($me['no_hp'], $msg);
    if (is_admin()) {
        kirim_wa_admin($msg);
    }

    flash('success', 'Absensi pulang berhasil dicatat. ' . $wa['message']);
} catch (PDOException $e) {
    flash('danger', 'Gagal mencatat absensi pulang ke database.');
}

redirect('/karyawan-wa/absensi/index.php');
