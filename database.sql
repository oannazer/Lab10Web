CREATE DATABASE IF NOT EXISTS latihan1;
USE latihan1;

CREATE TABLE IF NOT EXISTS data_barang (
    id_barang INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(30) NOT NULL,
    nama VARCHAR(30) NOT NULL,
    gambar VARCHAR(100) DEFAULT NULL,
    harga_beli DECIMAL(10, 0) NOT NULL DEFAULT 0,
    harga_jual DECIMAL(10, 0) NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0
);

INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok)
SELECT 'Elektronik', 'HP Samsung Android', NULL, 2000000, 2400000, 5
WHERE NOT EXISTS (SELECT 1 FROM data_barang WHERE nama = 'HP Samsung Android');
INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok)
SELECT 'Elektronik', 'HP Xiaomi Android', NULL, 1000000, 1400000, 5
WHERE NOT EXISTS (SELECT 1 FROM data_barang WHERE nama = 'HP Xiaomi Android');
INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok)
SELECT 'Elektronik', 'HP OPPO Android', NULL, 1800000, 2300000, 5
WHERE NOT EXISTS (SELECT 1 FROM data_barang WHERE nama = 'HP OPPO Android');

CREATE TABLE IF NOT EXISTS artikel (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori VARCHAR(60) NOT NULL,
    status ENUM('draft', 'terbit') NOT NULL DEFAULT 'draft',
    tag VARCHAR(200) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS kategori_artikel (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(60) NOT NULL UNIQUE
);
INSERT IGNORE INTO kategori_artikel (nama) VALUES ('PHP'), ('Database'), ('Pemrograman Web');

CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;
CREATE TABLE IF NOT EXISTS users (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);
