# KaryawanWA — PHP Native + MySQL + Fonnte

Aplikasi mengikuti jobsheet Integrasi WhatsApp Gateway Fonnte: register/login, CRUD karyawan, absensi masuk/pulang, dashboard admin, laporan, dan notifikasi WhatsApp.

## Persyaratan
- XAMPP dengan Apache, MySQL/MariaDB, PHP 8.1+.
- Ekstensi PHP PDO MySQL dan cURL aktif.
- Akun/token API Fonnte untuk notifikasi nyata.
- Koneksi internet untuk Bootstrap CDN dan Fonnte API.

## Instalasi di Windows/XAMPP
1. Ekstrak folder `karyawan-wa` ke `C:\xampp\htdocs\karyawan-wa`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu impor file `database.sql`.
4. Periksa `config/database.php`. Default XAMPP: host `127.0.0.1`, user `root`, password kosong.
5. Buka `config/app.php`, ganti `ADMIN_WA` menjadi nomor admin dengan format internasional, misalnya `6281234567890`.
6. Atur token Fonnte melalui environment variable `FONNTE_TOKEN`. Untuk pengujian lokal sementara, token bisa diisi pada `config/app.php`, tetapi jangan pernah commit atau unggah token itu ke GitHub.
7. Buka `http://localhost/karyawan-wa/`.
8. Daftarkan akun pertama melalui Register.
9. Jadikan akun pertama sebagai admin lewat phpMyAdmin → database `db_karyawan` → SQL:
   `UPDATE karyawan SET role='admin' WHERE email='email-yang-didaftarkan';`
10. Logout lalu login kembali. Menu Dashboard dan Karyawan sekarang tersedia.

## Uji Fonnte
- Pastikan token valid, perangkat/akun Fonnte telah siap, nomor tujuan benar dan memakai format 62.
- PHP cURL harus aktif. Periksa `php.ini` dan aktifkan `extension=curl` bila diperlukan, lalu restart Apache.
- Jika token kosong, aplikasi tetap bisa digunakan untuk uji lokal tetapi pengiriman WA dilewati dan pesan status akan menjelaskannya.
- Pengiriman Fonnte bergantung pada token, saldo/paket, status perangkat, koneksi internet, dan respons API. Aplikasi ini belum diuji dengan token/nomor milik pengguna.

## Fitur
- Register: validasi kolom, password minimal 8 karakter, konfirmasi password, NIK/email unik, password_hash.
- Login/logout berbasis session, session ID diregenerasi saat login.
- Admin: daftar, tambah, edit, hapus karyawan. Notifikasi edit dan delete dicoba dikirim ke karyawan; delete mengirim pesan sebelum record dihapus.
- Absensi: satu record per karyawan per hari; tidak bisa absen masuk dua kali; pulang perlu absen masuk.
- Status otomatis `Terlambat` jika jam masuk melewati 08:00 (ubah aturan pada `absensi/masuk.php` bila perlu).
- Dashboard: total karyawan, sudah absen, belum absen, sudah pulang.
- Laporan filter tanggal dan ekspor CSV yang dapat dibuka di Excel.
- Prepared statements, output escaping, CSRF token untuk form POST, pembatasan menu admin.

## Struktur penting
- `config/database.php` — koneksi PDO.
- `config/app.php` — nama aplikasi, nomor admin, token.
- `api/fonnte.php` — fungsi kirim WhatsApp.
- `auth/` — register, login, logout.
- `karyawan/` — CRUD karyawan.
- `absensi/` — absensi masuk, pulang, riwayat.
- `admin/` — dashboard dan laporan.
- `database.sql` — skema database.

## Catatan keamanan
- Untuk penggunaan publik, tambahkan rate limiting login/register, konfigurasi HTTPS, kebijakan akses yang lebih ketat, dan simpan secret di environment server.
- Role admin diubah manual melalui phpMyAdmin saat instalasi awal agar pengguna baru tidak bisa mendaftarkan dirinya sebagai admin.
- Jangan mengunggah token API, password, atau data karyawan ke repository publik.
