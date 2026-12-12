CREATE DATABASE IF NOT EXISTS rental_camping CHARACTER SET utf8mb4;
USE rental_camping;

CREATE TABLE pengguna (
  id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL,
  role ENUM('admin','kasir') NOT NULL, status VARCHAR(10) NOT NULL DEFAULT 'aktif',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP);

CREATE TABLE peralatan (
  id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, kategori VARCHAR(50),
  stok INT NOT NULL CHECK (stok >= 0), harga_sewa DECIMAL(12,2) NOT NULL CHECK (harga_sewa >= 0),
  kondisi VARCHAR(20) NOT NULL DEFAULT 'Baik',
  gambar VARCHAR(255) NULL, deskripsi TEXT NULL, spesifikasi TEXT NULL);

CREATE TABLE pelanggan (
  id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, no_kontak VARCHAR(30) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP);

CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY, pelanggan_id INT NOT NULL, kasir_id INT NOT NULL,
  tanggal_mulai DATETIME NOT NULL, durasi_hari TINYINT NOT NULL CHECK (durasi_hari BETWEEN 1 AND 7),
  batas_pengembalian DATETIME NOT NULL, total_biaya DECIMAL(12,2) NOT NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'Aktif',
  FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id), FOREIGN KEY (kasir_id) REFERENCES pengguna(id));

CREATE TABLE detail_transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY, transaksi_id INT NOT NULL, peralatan_id INT NOT NULL,
  jumlah INT NOT NULL, harga_digunakan DECIMAL(12,2) NOT NULL, subtotal DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (transaksi_id) REFERENCES transaksi(id),
  FOREIGN KEY (peralatan_id) REFERENCES peralatan(id) ON DELETE RESTRICT);

CREATE TABLE pengembalian (
  id INT AUTO_INCREMENT PRIMARY KEY, transaksi_id INT NOT NULL UNIQUE, waktu_aktual DATETIME NOT NULL,
  kondisi_barang VARCHAR(20) NOT NULL, denda DECIMAL(12,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (transaksi_id) REFERENCES transaksi(id));

CREATE TABLE pengaturan (k VARCHAR(50) PRIMARY KEY, v VARCHAR(50) NOT NULL);
INSERT INTO pengaturan VALUES ('tarif_denda_per_jam', '5000');

INSERT INTO peralatan (nama, kategori, stok, harga_sewa, kondisi) VALUES
 ('Tenda Dome 4 Orang','Tenda',5,50000,'Baik'),
 ('Kompor Portable','Alat Masak',8,15000,'Baik'),
 ('Sleeping Bag','Perlengkapan Tidur',10,20000,'Baik');
