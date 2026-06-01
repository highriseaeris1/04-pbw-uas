-- =====================================================
-- SQL INISIALISASI DATABASE FINAL
-- Proyek: Dhikara Nirmala - Sistem Registrasi Event Kampus
-- Versi: 1 Juni 2026 (disinkronkan dengan kode)
-- =====================================================

CREATE DATABASE IF NOT EXISTS db_event_kampus;
USE db_event_kampus;

-- TABEL ADMIN
CREATE TABLE IF NOT EXISTS admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_admin VARCHAR(100) NOT NULL
);

-- TABEL PESERTA
CREATE TABLE IF NOT EXISTS peserta (
    id_peserta INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    npm VARCHAR(20) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- TABEL EVENT
CREATE TABLE IF NOT EXISTS event (
    id_event INT AUTO_INCREMENT PRIMARY KEY,
    nama_event VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    waktu VARCHAR(50),
    lokasi VARCHAR(100) NOT NULL,
    kuota INT NOT NULL,
    deskripsi TEXT,
    jenis_event VARCHAR(20) NOT NULL,
    harga INT DEFAULT 0,
    gambar_event VARCHAR(255)
);

-- TABEL REGISTRASI
CREATE TABLE IF NOT EXISTS registrasi (
    id_registrasi INT AUTO_INCREMENT PRIMARY KEY,
    id_peserta INT NOT NULL,
    id_event INT NOT NULL,
    tanggal_daftar DATE NOT NULL,
    status_registrasi VARCHAR(255) NOT NULL,

    FOREIGN KEY (id_peserta)
    REFERENCES peserta(id_peserta)
    ON DELETE CASCADE,

    FOREIGN KEY (id_event)
    REFERENCES event(id_event)
    ON DELETE CASCADE
);

-- TABEL PEMBAYARAN
CREATE TABLE IF NOT EXISTS pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_registrasi INT NOT NULL,
    id_admin INT,
    jumlah_bayar INT NOT NULL,
    bukti_pembayaran VARCHAR(255),
    tanggal_bayar DATE,
    status_pembayaran VARCHAR(20) NOT NULL,

    FOREIGN KEY (id_registrasi)
    REFERENCES registrasi(id_registrasi)
    ON DELETE CASCADE,

    FOREIGN KEY (id_admin)
    REFERENCES admin(id_admin)
    ON DELETE SET NULL
);

-- TABEL TIKET MASUK
CREATE TABLE IF NOT EXISTS tiket_masuk (
    id_tiket INT AUTO_INCREMENT PRIMARY KEY,
    id_registrasi INT NOT NULL,
    kode_tiket VARCHAR(50) NOT NULL,
    status_tiket VARCHAR(20) NOT NULL,

    FOREIGN KEY (id_registrasi)
    REFERENCES registrasi(id_registrasi)
    ON DELETE CASCADE
);

-- =====================================================
-- DATA AWAL (SEED)
-- =====================================================

-- Admin default (password: admin123 — hashed)
INSERT INTO admin (username, password, nama_admin) VALUES
('admin', '$2y$10$xJxP6VcRw14GGTS8E95eyetKqyoMYyfakNKjg4ACipWR.1LmKO.vW', 'Administrator'),
('kira-novellea', '$2y$10$gStsjST7jSY6EXl1XCZfAetZM24qvPYUpO1uWD/Mubl4SfKoktZ0u', 'Kira Novellea');
-- NOTE: password di atas digenerate dengan password_hash() PHP
