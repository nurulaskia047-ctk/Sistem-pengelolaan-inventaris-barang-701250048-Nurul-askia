CREATE DATABASE IF NOT EXISTS `inventaris-barang`;

USE `inventaris-barang`;

CREATE TABLE IF NOT EXISTS barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(20) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    jumlah INT NOT NULL DEFAULT 0,
    satuan VARCHAR(20) NOT NULL,
    kondisi VARCHAR(30) NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    tanggal_input TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);