<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();

$rows = $pdo->query('SELECT id, nik, nama, jabatan, no_hp, email, created_at FROM karyawan ORDER BY id DESC')->fetchAll();

$pageTitle = 'Data Karyawan';
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Data Karyawan</h2>
        <p class="muted mb-0">Kelola akun dan informasi seluruh karyawan.</p>
    </div>
    <a class="btn btn-primary" href="/karyawan-wa/karyawan/tambah.php">+ Tambah Karyawan</a>
</div>

<div class="card p-3 p-md-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>Jabatan</th>
                    <th>Nomor WhatsApp</th>
                    <th>Email</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows): ?>
                    <?php foreach ($rows as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><code><?= e($r['nik']) ?></code></td>
                            <td class="fw-medium"><?= e($r['nama']) ?></td>
                            <td><?= e($r['jabatan']) ?></td>
                            <td>
                                <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $r['no_hp'])) ?>" target="_blank" class="text-decoration-none">
                                    📱 <?= e($r['no_hp']) ?>
                                </a>
                            </td>
                            <td><?= e($r['email']) ?></td>
                            <td class="text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="/karyawan-wa/karyawan/edit.php?id=<?= $r['id'] ?>">
                                    Edit
                                </a>

                                <?php if ((int) $r['id'] !== (int) $_SESSION['karyawan_id']): ?>
                                    <form class="d-inline" method="post" action="/karyawan-wa/karyawan/hapus.php" onsubmit="return confirm('Yakin ingin menghapus karyawan <?= e($r['nama']) ?>? Notifikasi WA akan dikirimkan sebelum data dihapus.');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 muted">Belum ada data karyawan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
