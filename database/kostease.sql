-- ===========================================
-- DATABASE : KOSTEASE
-- ===========================================

CREATE DATABASE IF NOT EXISTS kostease;
USE kostease;

-- ===========================================
-- TABEL USERS
-- ===========================================

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'admin'
);

-- ===========================================
-- TABEL KAMAR
-- ===========================================

CREATE TABLE kamar (
    id_kamar INT AUTO_INCREMENT PRIMARY KEY,
    nomor_kamar VARCHAR(20) NOT NULL UNIQUE,
    tipe VARCHAR(50) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    status ENUM('Kosong','Terisi') DEFAULT 'Kosong'
);

-- ===========================================
-- TABEL PENGHUNI
-- ===========================================

CREATE TABLE penghuni (
    id_penghuni INT AUTO_INCREMENT PRIMARY KEY,
    id_kamar INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jk ENUM('L','P') NOT NULL,
    no_hp VARCHAR(20),
    alamat TEXT,
    tgl_masuk DATE NOT NULL,
    CONSTRAINT fk_penghuni_kamar
        FOREIGN KEY (id_kamar)
        REFERENCES kamar(id_kamar)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- ===========================================
-- TABEL PEMBAYARAN
-- ===========================================

CREATE TABLE pembayaran (
    id_bayar INT AUTO_INCREMENT PRIMARY KEY,
    id_penghuni INT NOT NULL,
    bulan VARCHAR(20) NOT NULL,
    tanggal DATE NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    status ENUM('Lunas','Belum Lunas')
        DEFAULT 'Belum Lunas',
    CONSTRAINT fk_pembayaran_penghuni
        FOREIGN KEY (id_penghuni)
        REFERENCES penghuni(id_penghuni)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- ===========================================
-- TABEL PENGATURAN
-- ===========================================

CREATE TABLE pengaturan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kost VARCHAR(100) NOT NULL,
    alamat TEXT,
    telepon VARCHAR(20)
);

-- ===========================================
-- DATA ADMIN
-- Password sementara: admin123
-- (Akan diganti dengan password_hash() pada Bab Login)
-- ===========================================

INSERT INTO users (nama, username, password, role)
VALUES
('Administrator', 'admin', 'admin123', 'admin');

-- ===========================================
-- DATA KAMAR
-- ===========================================

INSERT INTO kamar (nomor_kamar, tipe, harga, status)
VALUES
('A01', 'Standar', 750000, 'Kosong'),
('A02', 'Standar', 750000, 'Kosong'),
('B01', 'VIP', 1200000, 'Kosong'),
('B02', 'VIP', 1200000, 'Kosong');

-- ===========================================
-- DATA PENGATURAN
-- ===========================================

INSERT INTO pengaturan (nama_kost, alamat, telepon)
VALUES
('KostEase Susimarrr',
'Jl. Peuris no 03, Cimaung',
'088224500200');