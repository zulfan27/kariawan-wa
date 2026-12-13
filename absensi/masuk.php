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

$s = $pdo->prepare('SELECT id FROM absensi WHERE id_karyawan = ? AND tanggal = ?');
$s->execute([$me['id'], $date]);

if ($s->fetch()) {
    flash('warning', 'Anda sudah melakukan absensi masuk hari ini.');
    redirect('/karyawan-wa/absensi/index.php');
}

// Status otomatis Terlambat jika lewat jam masuk kerja (07:00:00)
$status = ($time > JAM_MASUK_KERJA) ? 'Terlambat' : 'Hadir';

try {
    $s = $pdo->prepare('INSERT INTO absensi (id_karyawan, tanggal, jam_masuk, status) VALUES (?, ?, ?, ?)');
    $s->execute([$me['id'], $date, $time, $status]);

    $msg = "ABSENSI MASUK\n"
        . "Nama: {$me['nama']}\n"
        . "Tanggal: " . date('d F Y') . "\n"
        . "Jam: " . date('H:i', strtotime($time)) . "\n"
        . "Status: {$status}.";

    $wa = kirim_wa($me['no_hp'], $msg);
    if (is_admin()) {
        kirim_wa_admin($msg);
    }

    flash('success', "Absensi masuk berhasil ({$status}). " . $wa['message']);
} catch (PDOException $e) {
    flash('warning', 'Absensi hari ini sudah tercatat atau gagal disimpan.');
}

redirect('/karyawan-wa/absensi/index.php');
