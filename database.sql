-- Database: db_karyawan
-- Aplikasi: KaryawanWA (Integrasi WhatsApp Gateway Fonnte)

CREATE DATABASE IF NOT EXISTS db_karyawan 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE db_karyawan;

-- --------------------------------------------------------
-- Struktur Tabel `karyawan`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS karyawan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(120) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(25) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'karyawan') NOT NULL DEFAULT 'karyawan',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Struktur Tabel `absensi`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS absensi (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_karyawan INT UNSIGNED NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME NULL,
    jam_pulang TIME NULL,
    status ENUM('Hadir', 'Terlambat', 'Izin', 'Sakit') NOT NULL DEFAULT 'Hadir',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_karyawan_tanggal (id_karyawan, tanggal),
    CONSTRAINT fk_absensi_karyawan FOREIGN KEY (id_karyawan) REFERENCES karyawan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Catatan Penyiapan Admin:
-- Daftarkan akun pertama via halaman Register, kemudian aktifkan hak akses admin lewat SQL:
-- UPDATE karyawan SET role = 'admin' WHERE email = 'email-admin-anda@domain.com';
