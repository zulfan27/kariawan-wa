<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();

$awal  = $_GET['awal'] ?? date('Y-m-01');
$akhir = $_GET['akhir'] ?? date('Y-m-d');

$s = $pdo->prepare('SELECT a.*, k.nama, k.nik FROM absensi a JOIN karyawan k ON k.id = a.id_karyawan WHERE a.tanggal BETWEEN ? AND ? ORDER BY a.tanggal DESC, k.nama ASC');
$s->execute([$awal, $akhir]);
$rows = $s->fetchAll();

// Ekspor CSV
if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan-absensi-' . $awal . '-sampai-' . $akhir . '.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['No', 'Nama', 'NIK', 'Tanggal', 'Jam Masuk', 'Jam Pulang', 'Status']);

    foreach ($rows as $i => $r) {
        fputcsv($out, [
            $i + 1,
            $r['nama'],
            $r['nik'],
            $r['tanggal'],
            $r['jam_masuk'] ?? '',
            $r['jam_pulang'] ?? '',
            $r['status'],
        ]);
    }

    fclose($out);
    exit;
}

$pageTitle = 'Laporan Absensi';
require __DIR__ . '/../includes/header.php';
?>

<div class="mb-4">
    <h2 class="fw-bold mb-1">Laporan Absensi</h2>
    <p class="muted mb-0">Filter riwayat kehadiran per rentang tanggal dan ekspor ke format CSV / Excel.</p>
</div>

<div class="card p-3 p-md-4 mb-4">
    <form method="get" action="" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="awal" class="form-label">Dari Tanggal</label>
            <input class="form-control" type="date" id="awal" name="awal" value="<?= e($awal) ?>" required>
        </div>

        <div class="col-md-4">
            <label for="akhir" class="form-label">Sampai Tanggal</label>
            <input class="form-control" type="date" id="akhir" name="akhir" value="<?= e($akhir) ?>" required>
        </div>

        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
            <a class="btn btn-outline-success" href="?awal=<?= urlencode($awal) ?>&akhir=<?= urlencode($akhir) ?>&export=csv">
                📥 Export CSV
            </a>
        </div>
    </form>
</div>

<div class="card p-3 p-md-4">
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
                        <td colspan="7" class="text-center py-4 muted">Tidak ada data absensi pada periode yang dipilih.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
