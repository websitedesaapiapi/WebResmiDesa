CREATE DATABASE IF NOT EXISTS desa_apiapi
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE desa_apiapi;

-- Tabel admin
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- user admin awal (username: admin, password: admin123)
INSERT INTO admins (username, password_hash)
VALUES ('admin', '$2y$10$55N2n2maYgmxjNwHn3zJhOc6Mt2DoBLRHlIQGUGdLwq6EWrvsiWfS')
ON DUPLICATE KEY UPDATE username = username;

-- Tabel posting (berita, potensi, galeri, dll)
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 1. APBDES
CREATE TABLE IF NOT EXISTS apbdes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tahun YEAR NOT NULL,
    pendapatan INT NOT NULL DEFAULT 0,
    belanja INT NOT NULL DEFAULT 0,
    pembiayaan INT NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 2. Statistik Penduduk
CREATE TABLE IF NOT EXISTS statistik (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tahun YEAR NOT NULL,
    laki INT DEFAULT 0,
    perempuan INT DEFAULT 0,
    usia_0_17 INT DEFAULT 0,
    usia_18_40 INT DEFAULT 0,
    usia_41_60 INT DEFAULT 0,
    usia_60plus INT DEFAULT 0,
    pendidikan_sd INT DEFAULT 0,
    pendidikan_smp INT DEFAULT 0,
    pendidikan_sma INT DEFAULT 0,
    pendidikan_pt INT DEFAULT 0,
    pekerjaan_petani INT DEFAULT 0,
    pekerjaan_nelayan INT DEFAULT 0,
    pekerjaan_pns INT DEFAULT 0,
    pekerjaan_lain INT DEFAULT 0
);

-- 3. Struktur Pemerintahan Desa
CREATE TABLE IF NOT EXISTS perangkat_desa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    jabatan VARCHAR(100),
    foto VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 4. Layanan Surat Online
CREATE TABLE IF NOT EXISTS surat_permohonan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    nik VARCHAR(50),
    jenis_surat VARCHAR(50),
    keperluan TEXT,
    status ENUM('diajukan','diproses','selesai') DEFAULT 'diajukan',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 5. Agenda Kegiatan
CREATE TABLE IF NOT EXISTS agenda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255),
    tanggal DATE,
    lokasi VARCHAR(255),
    deskripsi TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 6. Produk UMKM
CREATE TABLE IF NOT EXISTS umkm (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(255),
    pemilik VARCHAR(100),
    harga VARCHAR(50),
    kontak VARCHAR(50),
    foto VARCHAR(255),
    deskripsi TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 7. Pengaduan Masyarakat
CREATE TABLE IF NOT EXISTS pengaduan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    isi TEXT,
    status ENUM('baru','diproses','selesai') DEFAULT 'baru',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 8. Profil Desa Dinamis
CREATE TABLE IF NOT EXISTS profil_desa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bagian VARCHAR(100),
    isi TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
