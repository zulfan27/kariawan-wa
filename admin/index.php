<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();

$today = date('Y-m-d');

$total = (int) $pdo->query('SELECT COUNT(*) FROM karyawan')->fetchColumn();

$s = $pdo->prepare('SELECT COUNT(DISTINCT id_karyawan) FROM absensi WHERE tanggal = ?');
$s->execute([$today]);
$hadir = (int) $s->fetchColumn();

$s = $pdo->prepare('SELECT COUNT(*) FROM absensi WHERE tanggal = ? AND jam_pulang IS NOT NULL');
$s->execute([$today]);
$pulang = (int) $s->fetchColumn();

$belum = max(0, $total - $hadir);

$s = $pdo->prepare('SELECT a.*, k.nama, k.nik FROM absensi a JOIN karyawan k ON k.id = a.id_karyawan WHERE a.tanggal = ? ORDER BY a.jam_masuk DESC');
$s->execute([$today]);
$rows = $s->fetchAll();

$pageTitle = 'Dashboard Admin';
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard Admin</h2>
        <p class="muted mb-0">
            Ringkasan kehadiran hari ini &middot; <?= e(date('d F Y')) ?>
            <span class="badge text-bg-light border ms-2">⏰ Jam Kerja: 07.00 - 16.00 WIB</span>
        </p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-primary" href="/karyawan-wa/admin/laporan.php">📊 Laporan Lengkap</a>
        <a class="btn btn-primary" href="/karyawan-wa/karyawan/index.php">👥 Kelola Karyawan</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card stat">
            <div class="muted small fw-medium">Total Karyawan</div>
            <div class="num text-dark"><?= $total ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat">
            <div class="muted small fw-medium">Sudah Absen Masuk</div>
            <div class="num text-success"><?= $hadir ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat">
            <div class="muted small fw-medium">Belum Absen</div>
            <div class="num text-warning"><?= $belum ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat">
            <div class="muted small fw-medium">Sudah Pulang</div>
            <div class="num text-primary"><?= $pulang ?></div>
        </div>
    </div>
</div>

<div class="card p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Laporan Absensi Hari Ini</h5>
        <a href="/karyawan-wa/admin/laporan.php" class="btn btn-sm btn-outline-primary">Lihat Semua Periode</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows): ?>
                    <?php foreach ($rows as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-medium"><?= e($r['nama']) ?></td>
                            <td><?= e($r['nik']) ?></td>
                            <td><?= e($r['tanggal']) ?></td>
                            <td><?= e($r['jam_masuk'] ?? '—') ?></td>
                            <td><?= e($r['jam_pulang'] ?? '—') ?></td>
                            <td>
                                <?php
                                $badgeClass = match ($r['status']) {
                                    'Hadir'     => 'text-bg-success',
                                    'Terlambat' => 'text-bg-warning',
                                    'Izin'      => 'text-bg-info',
                                    'Sakit'     => 'text-bg-danger',
                                    default     => 'text-bg-secondary'
                                };
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= e($r['status']) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 muted">Belum ada data absensi hari ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
