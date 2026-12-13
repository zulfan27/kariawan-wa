<?php

declare(strict_types=1);

// Ubah nilai berikut sesuai kebutuhan.
define('APP_NAME', 'KaryawanWA');
define('ADMIN_WA', '6281234567890'); // GANTI dengan nomor WhatsApp admin, format 62xxxxxxxxxx
define('FONNTE_TOKEN', getenv('FONNTE_TOKEN') ?: 'FShjiRuoxcKzpx95mcaU'); // Token Fonnte
define('APP_TIMEZONE', 'Asia/Jakarta');

// Ketentuan Jam Kerja Karyawan
define('JAM_MASUK_KERJA', '07:00:00'); // Batas jam masuk kerja
define('JAM_PULANG_KERJA', '16:00:00'); // Jam pulang kerja

date_default_timezone_set(APP_TIMEZONE);
