<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (!empty($_SESSION['karyawan_id'])) {
    redirect(is_admin() ? '/karyawan-wa/admin/index.php' : '/karyawan-wa/absensi/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $st = $pdo->prepare('SELECT id, password, role FROM karyawan WHERE email = ?');
    $st->execute([$email]);
    $row = $st->fetch();

    if ($row && password_verify($password, $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['karyawan_id'] = $row['id'];
        $_SESSION['role']        = $row['role'];

        redirect($row['role'] === 'admin' ? '/karyawan-wa/admin/index.php' : '/karyawan-wa/absensi/index.php');
    }

    $error = 'Email atau password salah.';
}

$pageTitle = 'Login';
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrap" style="max-width: 480px;">
    <div class="card p-4 p-md-5">
        <h2 class="fw-bold mb-1">Selamat Datang</h2>
        <p class="muted mb-4">Login ke sistem KaryawanWA</p>

        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input class="form-control" type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
        </form>

        <p class="mt-4 mb-0 text-center text-secondary">
            Belum punya akun? <a href="/karyawan-wa/auth/register.php" class="text-decoration-none fw-semibold">Register di sini</a>
        </p>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
