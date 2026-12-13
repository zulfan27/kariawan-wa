<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';

/**
 * Mengirim pesan WhatsApp melalui API Fonnte.
 * Mengembalikan array berisi status 'ok' (boolean) dan 'message' (keterangan).
 *
 * @param string $nomor Nomor tujuan (format 08xx, 62xx, atau 8xx)
 * @param string $pesan Isi pesan WhatsApp
 * @return array{ok: bool, message: string}
 */
function kirim_wa(string $nomor, string $pesan): array
{
    $token = trim((string) FONNTE_TOKEN);
    if ($token === '') {
        return [
            'ok'      => false,
            'message' => 'Token Fonnte belum diatur; notifikasi dilewati.',
        ];
    }

    $nomor = (string) preg_replace('/[^0-9]/', '', $nomor);
    if (str_starts_with($nomor, '0')) {
        $nomor = '62' . substr($nomor, 1);
    } elseif (str_starts_with($nomor, '8')) {
        $nomor = '62' . $nomor;
    }

    if ($nomor === '') {
        return [
            'ok'      => false,
            'message' => 'Nomor WhatsApp tidak valid.',
        ];
    }

    $ch = curl_init('https://api.fonnte.com/send');
    if ($ch === false) {
        return [
            'ok'      => false,
            'message' => 'Tidak dapat memulai koneksi cURL. Pastikan ekstensi PHP cURL aktif di Apache.',
        ];
    }

    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => [
            'target'  => $nomor,
            'message' => $pesan,
        ],
        CURLOPT_HTTPHEADER     => [
            'Authorization: ' . $token,
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 25,
    ]);

    $response = curl_exec($ch);
    $error    = curl_error($ch);
    $status   = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false) {
        return [
            'ok'      => false,
            'message' => 'Koneksi Fonnte gagal: ' . $error,
        ];
    }

    $decoded = json_decode((string) $response, true);
    $ok = $status >= 200 && $status < 300 && is_array($decoded) && ($decoded['status'] ?? false) === true;

    if ($ok) {
        $detail = (string) ($decoded['detail'] ?? 'Pesan berhasil diterima antrean Fonnte.');
        return [
            'ok'      => true,
            'message' => 'Fonnte: ' . $detail,
        ];
    }

    $detail = is_array($decoded)
        ? (string) ($decoded['detail'] ?? $decoded['reason'] ?? $decoded['message'] ?? '')
        : '';
    if ($detail === '') {
        $detail = substr((string) $response, 0, 300);
    }

    return [
        'ok'      => false,
        'message' => 'Pengiriman WhatsApp gagal (HTTP ' . $status . '): ' . $detail,
    ];
}

/**
 * Mengirim pesan WhatsApp ke nomor Admin sistem.
 *
 * @param string $pesan Isi pesan
 * @return array{ok: bool, message: string}
 */
function kirim_wa_admin(string $pesan): array
{
    if (ADMIN_WA === '6281234567890' || trim(ADMIN_WA) === '') {
        return [
            'ok'      => false,
            'message' => 'Nomor WhatsApp admin masih default atau belum diatur di config/app.php.',
        ];
    }
    return kirim_wa(ADMIN_WA, $pesan);
}
