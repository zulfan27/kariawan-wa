<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';

/**
 * Escape output HTML untuk mencegah XSS.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect ke URL tujuan dan hentikan eksekusi script.
 */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Set flash message ke session.
 */
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Buat atau ambil CSRF token dari session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifikasi CSRF token untuk permintaan POST.
 */
function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
            http_response_code(419);
            exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
        }
    }
}

/**
 * Ambil data user yang sedang login dari database.
 */
function current_user(PDO $pdo): ?array
{
    if (empty($_SESSION['karyawan_id'])) {
        return null;
    }

    $st = $pdo->prepare('SELECT id, nik, nama, jabatan, no_hp, email, role FROM karyawan WHERE id = ?');
    $st->execute([$_SESSION['karyawan_id']]);
    $user = $st->fetch();

    return $user ?: null;
}

/**
 * Pastikan user sudah login dan valid di database.
 * Jika sesi tidak valid atau ID akun sudah tidak ada, hapus sesi dan redirect ke login.
 */
function require_login(?PDO $pdo = null): ?array
{
    global $pdo;
    $db = $pdo ?? ($GLOBALS['pdo'] ?? null);

    if (empty($_SESSION['karyawan_id'])) {
        flash('warning', 'Silakan login terlebih dahulu.');
        redirect('/karyawan-wa/auth/login.php');
    }

    if ($db instanceof PDO) {
        $user = current_user($db);
        if (!$user) {
            unset($_SESSION['karyawan_id'], $_SESSION['role']);
            flash('warning', 'Sesi login telah berakhir atau akun tidak ditemukan. Silakan login kembali.');
            redirect('/karyawan-wa/auth/login.php');
        }
        return $user;
    }

    return null;
}

/**
 * Cek apakah user saat ini memiliki role admin.
 */
function is_admin(): bool
{
    return ($_SESSION['role'] ?? '') === 'admin';
}

/**
 * Pastikan user sudah login dan berstatus admin.
 */
function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('Akses hanya untuk admin.');
    }
}
