<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$me = require_login($pdo);
if (!$me) {
    unset($_SESSION['karyawan_id'], $_SESSION['role']);
    flash('warning', 'Sesi login telah kedaluwarsa. Silakan login kembali.');
    redirect('/karyawan-wa/auth/login.php');
}

$today = date('Y-m-d');

$s = $pdo->prepare('SELECT * FROM absensi WHERE id_karyawan = ? AND tanggal = ?');
$s->execute([$me['id'], $today]);
$todayRow = $s->fetch();

if (is_admin()) {
    $rows = $pdo->query('SELECT a.*, k.nama, k.nik FROM absensi a JOIN karyawan k ON k.id = a.id_karyawan ORDER BY a.tanggal DESC, a.id DESC LIMIT 100')->fetchAll();
} else {
    $s = $pdo->prepare('SELECT a.*, k.nama, k.nik FROM absensi a JOIN karyawan k ON k.id = a.id_karyawan WHERE a.id_karyawan = ? ORDER BY a.tanggal DESC LIMIT 30');
    $s->execute([$me['id']]);
    $rows = $s->fetchAll();
}

$pageTitle = 'Absensi';
require __DIR__ . '/../includes/header.php';
?>

<div class="hero mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge text-bg-light mb-2">PORTAL ABSENSI</span>
            <h2 class="fw-bold mb-1">Halo, <?= e($me['nama']) ?></h2>
            <p class="mb-3 opacity-75">NIK: <code><?= e($me['nik']) ?></code> &middot; Jabatan: <?= e($me['jabatan']) ?></p>

            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge bg-white text-dark py-2 px-3 fw-medium">
                    🟢 Jam Masuk: <strong>07.00 WIB</strong>
                </span>
                <span class="badge bg-white text-dark py-2 px-3 fw-medium">
                    🏁 Jam Pulang: <strong>16.00 WIB</strong>
                </span>
            </div>

            <div class="d-flex gap-2 flex-wrap mt-3">
                <form method="post" action="/karyawan-wa/absensi/masuk.php" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button type="submit" class="btn btn-light btn-lg px-4" <?= ($todayRow ? 'disabled' : '') ?>>
                        🟢 ABSEN MASUK
                    </button>
                </form>

                <form method="post" action="/karyawan-wa/absensi/pulang.php" class="d-inline" onsubmit="return confirmPulang();">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button type="submit" class="btn btn-outline-light btn-lg px-4" <?= (!$todayRow || !empty($todayRow['jam_pulang']) ? 'disabled' : '') ?>>
                        🏁 ABSEN PULANG
                    </button>
                </form>
            </div>

            <div class="mt-3 pt-3 border-top border-light border-opacity-25 small">
                Status Hari Ini:
                <?php if ($todayRow): ?>
                    <span class="badge text-bg-success ms-1"><?= e($todayRow['status']) ?></span>
                    &nbsp;|&nbsp; Masuk: <strong><?= e($todayRow['jam_masuk'] ?? '—') ?></strong>
                    &nbsp;|&nbsp; Pulang: <strong><?= e($todayRow['jam_pulang'] ?? '—') ?></strong>
                <?php else: ?>
                    <span class="badge text-bg-warning ms-1">Belum Absen</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-5 text-center text-lg-end">
            <div class="clock-box text-center">
                <div class="small text-uppercase opacity-75 fw-semibold mb-1" id="live-date">
                    <?= e(date('l, d F Y')) ?>
                </div>
                <div class="clock-time my-1" id="live-clock">
                    <?= date('H:i:s') ?> <span style="font-size: 1rem; font-weight: 600;">WIB</span>
                </div>
                <div class="small opacity-75 mt-2">
                    <span class="badge bg-dark bg-opacity-25 px-2 py-1">Ketentuan: Masuk 07.00 &middot; Pulang 16.00</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card p-3 work-schedule-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div style="font-size: 2.2rem;">⏰</div>
                <div>
                    <h6 class="fw-bold mb-1">Ketentuan Jam Masuk (07.00 WIB)</h6>
                    <p class="small text-secondary mb-0">
                        Absensi masuk dilakukan sebelum pukul <strong>07.00 WIB</strong>. Absen yang tercatat lewat dari pukul 07.00 otomatis berstatus <span class="badge text-bg-warning">Terlambat</span>.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3 work-schedule-card h-100" style="border-left-color: #2563eb;">
            <div class="d-flex align-items-center gap-3">
                <div style="font-size: 2.2rem;">🏁</div>
                <div>
                    <h6 class="fw-bold mb-1">Ketentuan Jam Pulang (16.00 WIB)</h6>
                    <p class="small text-secondary mb-0">
                        Jam kepulangan kerja dimulai pukul <strong>16.00 WIB</strong>. Pastikan Anda telah melakukan absensi masuk terlebih dahulu sebelum dapat melakukan absensi pulang.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card p-3 p-md-4">
    <h5 class="fw-bold mb-3">Riwayat Absensi <?= is_admin() ? '(Semua Karyawan)' : '(30 Terakhir)' ?></h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Tanggal</th>
                    <th>Masuk</th>
                    <th>Pulang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows): ?>
                    <?php foreach ($rows as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="fw-medium"><?= e($r['nama']) ?></td>
                            <td><code><?= e($r['nik']) ?></code></td>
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
                        <td colspan="7" class="text-center py-4 muted">Belum ada riwayat absensi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Jam Digital Realtime
function updateLiveClock() {
    const now = new Date();
    
    // Format Jam:Menit:Detik
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    
    const clockEl = document.getElementById('live-clock');
    if (clockEl) {
        clockEl.innerHTML = `${hours}:${minutes}:${seconds} <span style="font-size: 1rem; font-weight: 600;">WIB</span>`;
    }
    
    // Format Tanggal Indonesia
    const dateEl = document.getElementById('live-date');
    if (dateEl) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateEl.textContent = now.toLocaleDateString('id-ID', options);
    }
}

setInterval(updateLiveClock, 1000);
updateLiveClock();

// Peringatan jika Absen Pulang sebelum jam 16:00
function confirmPulang() {
    const now = new Date();
    const currentHour = now.getHours();
    const currentMinute = now.getMinutes();

    // Jika belum jam 16:00
    if (currentHour < 16) {
        return confirm('Saat ini belum pukul 16.00 (jam pulang kerja resmi). Apakah Anda yakin ingin melakukan absensi pulang lebih awal sekarang?');
    }
    return true;
}
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
