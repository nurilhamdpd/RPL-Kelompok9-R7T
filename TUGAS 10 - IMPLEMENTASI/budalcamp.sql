-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 08:21 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `budalcamp`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `peralatan_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_digunakan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `peralatan_id`, `jumlah`, `harga_digunakan`, `subtotal`) VALUES
(1, 1, 2, 1, 15000.00, 15000.00),
(2, 1, 3, 4, 20000.00, 80000.00),
(3, 1, 1, 1, 50000.00, 50000.00),
(4, 2, 2, 1, 15000.00, 15000.00),
(5, 2, 1, 1, 50000.00, 50000.00),
(6, 3, 1, 2, 50000.00, 100000.00),
(7, 4, 2, 2, 15000.00, 60000.00),
(8, 4, 3, 6, 20000.00, 240000.00),
(9, 4, 1, 3, 50000.00, 300000.00),
(10, 5, 6, 1, 10000.00, 10000.00),
(11, 5, 9, 1, 10000.00, 10000.00),
(12, 5, 2, 1, 15000.00, 15000.00),
(13, 5, 8, 1, 15000.00, 15000.00),
(14, 5, 7, 2, 10000.00, 20000.00),
(15, 5, 3, 2, 20000.00, 40000.00),
(16, 5, 5, 1, 15000.00, 15000.00),
(17, 5, 1, 1, 50000.00, 50000.00),
(18, 6, 1, 5, 50000.00, 250000.00),
(19, 7, 2, 1, 15000.00, 45000.00),
(20, 7, 1, 2, 50000.00, 300000.00),
(21, 8, 1, 1, 50000.00, 50000.00),
(22, 9, 6, 1, 10000.00, 20000.00),
(23, 9, 2, 1, 15000.00, 30000.00),
(24, 9, 8, 1, 15000.00, 30000.00),
(25, 9, 7, 1, 10000.00, 20000.00),
(26, 9, 3, 1, 20000.00, 40000.00),
(27, 9, 4, 1, 25000.00, 50000.00),
(28, 9, 1, 1, 50000.00, 100000.00),
(29, 10, 6, 2, 10000.00, 60000.00),
(30, 10, 9, 5, 10000.00, 150000.00),
(31, 10, 2, 2, 15000.00, 90000.00),
(32, 10, 10, 5, 5001.00, 75015.00),
(33, 10, 8, 2, 15000.00, 90000.00),
(34, 10, 7, 5, 10000.00, 150000.00),
(35, 10, 3, 5, 20000.00, 300000.00),
(36, 10, 5, 1, 15000.00, 45000.00),
(37, 10, 4, 2, 25000.00, 150000.00),
(38, 10, 12, 1, 80000.00, 240000.00),
(39, 10, 11, 8, 15000.00, 360000.00);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_kontak` varchar(30) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `no_kontak`, `created_at`) VALUES
(1, 'Suyitno', '085772748716', '2026-11-23 14:35:53'),
(2, 'Yasmin', '088192347516', '2026-11-25 12:04:43'),
(3, 'Dio', '085776741631', '2026-11-26 18:40:38'),
(4, 'Nanda', '087889721892', '2026-11-26 18:49:15'),
(5, 'Rachel', '087895718271', '2026-12-01 21:32:26'),
(6, 'Pandu', '087791918291', '2026-12-15 12:06:27'),
(7, 'Andi Wijaya', '087914256924', '2026-12-15 12:13:57'),
(8, 'Tidar', '089154328956', '2026-12-15 12:26:21'),
(9, 'Fatimah', '081232365816', '2026-12-16 12:18:05'),
(10, 'Anis', '081243235921', '2026-12-16 12:56:59');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `k` varchar(50) NOT NULL,
  `v` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`k`, `v`) VALUES
('ambang_mendekati_jam', '24'),
('tarif_denda_per_jam', '50000');

-- --------------------------------------------------------

--
-- Table structure for table `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `waktu_aktual` datetime NOT NULL,
  `kondisi_barang` varchar(20) NOT NULL,
  `denda` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengembalian`
--

INSERT INTO `pengembalian` (`id`, `transaksi_id`, `waktu_aktual`, `kondisi_barang`, `denda`) VALUES
(1, 1, '2026-11-24 18:08:12', 'Baik', 200000.00),
(2, 2, '2026-11-26 11:18:22', 'Baik', 0.00),
(3, 3, '2026-11-26 18:43:11', 'Baik', 0.00),
(4, 4, '2026-12-01 21:31:22', 'Baik', 3750000.00),
(5, 5, '2026-12-02 21:02:12', 'Baik', 0.00),
(6, 6, '2026-12-15 12:15:07', 'Baik', 0.00),
(7, 7, '2026-12-15 12:29:29', 'Rusak', 0.00),
(8, 8, '2026-12-16 12:15:16', 'Rusak', 0.00),
(9, 9, '2026-12-16 12:28:49', 'Baik', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir') NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama`, `username`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Admin', 'admin', '$2y$10$gzTinu7DD4UaGMtj55fq6uQJMFgZLmrYhJqGZMisXVV9PPmqSyXgC', 'admin', 'aktif', '2026-11-23 14:24:29'),
(2, 'Kasir', 'kasir', '$2y$10$OVk787gmgxFoHSRlx6tAveivE5EqPgZXXi3qojjDkSln/YZMxPzca', 'kasir', 'aktif', '2026-11-23 14:24:29');

-- --------------------------------------------------------

--
-- Table structure for table `peralatan`
--

CREATE TABLE `peralatan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `stok` int(11) NOT NULL CHECK (`stok` >= 0),
  `harga_sewa` decimal(12,2) NOT NULL CHECK (`harga_sewa` >= 0),
  `kondisi` varchar(20) NOT NULL DEFAULT 'Baik',
  `gambar` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `spesifikasi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peralatan`
--

INSERT INTO `peralatan` (`id`, `nama`, `kategori`, `stok`, `harga_sewa`, `kondisi`, `gambar`, `deskripsi`, `spesifikasi`) VALUES
(1, 'Tenda Dome 4 Orang', 'Tenda', 5, 50000.00, 'Baik', '89030b9ccf453519.jpg', '', ''),
(2, 'Kompor Portable', 'Alat Masak', 5, 15000.00, 'Baik', 'b6e44e28ed436591.jpg', '', ''),
(3, 'Sleeping Bag', 'Perlengkapan Tidur', 5, 20000.00, 'Baik', '4176675f66819d15.png', '', ''),
(4, 'Tas Carrier 60 Liter', 'Tas', 6, 25000.00, 'Baik', '41bbd1e92dfdcfc2.jpg', '', ''),
(5, 'Tas Carrier 45 Liter', 'Tas', 7, 15000.00, 'Baik', '1e09f583dfb8c595.jpg', '', ''),
(6, 'Grill Pan', 'Alat Masak', 3, 10000.00, 'Baik', '0b819bda8235bf4d.jpg', '', ''),
(7, 'Powerbank 10000 mAh', 'Perlengkapan', 0, 10000.00, 'Baik', '9c9c54a2903791ab.jpg', '', ''),
(8, 'Nesting Set', 'Alat Masak', 8, 15000.00, 'Baik', '4c2b450277d5ffbd.jpg', '', ''),
(9, 'Headlamp', 'Perlengkapan', 10, 10000.00, 'Baik', '8198247d96f4a33c.jpg', '', ''),
(10, 'Matras', 'Tenda', 5, 5001.00, 'Baik', '85bf19d87ee75fdb.jpg', '', ''),
(11, 'Trekking Pole', 'Sepatu', 2, 15000.00, 'Baik', 'ebe457b3078eecb0.jpg', '', ''),
(12, 'Tenda Wild 6 Orang', 'Tenda', 2, 80000.00, 'Baik', '548f8f766d56c633.jpg', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `pelanggan_id` int(11) NOT NULL,
  `kasir_id` int(11) NOT NULL,
  `tanggal_mulai` datetime NOT NULL,
  `durasi_hari` tinyint(4) NOT NULL CHECK (`durasi_hari` between 1 and 7),
  `batas_pengembalian` datetime NOT NULL,
  `total_biaya` decimal(12,2) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `pelanggan_id`, `kasir_id`, `tanggal_mulai`, `durasi_hari`, `batas_pengembalian`, `total_biaya`, `status`) VALUES
(1, 1, 2, '2026-11-23 14:37:00', 1, '2026-11-24 14:37:00', 145000.00, 'Selesai'),
(2, 2, 2, '2026-11-25 12:04:00', 1, '2026-11-26 12:04:00', 65000.00, 'Selesai'),
(3, 3, 2, '2026-11-26 18:41:00', 1, '2026-11-27 18:41:00', 100000.00, 'Selesai'),
(4, 4, 2, '2026-11-26 18:49:00', 2, '2026-11-28 18:49:00', 600000.00, 'Selesai'),
(5, 5, 2, '2026-12-01 21:32:00', 1, '2026-12-02 21:32:00', 175000.00, 'Selesai'),
(6, 6, 2, '2026-12-15 12:06:00', 1, '2026-12-16 12:06:00', 250000.00, 'Selesai'),
(7, 7, 2, '2026-12-15 12:15:00', 3, '2026-12-18 12:15:00', 345000.00, 'Selesai'),
(8, 2, 2, '2026-12-15 12:30:00', 1, '2026-12-16 12:30:00', 50000.00, 'Selesai'),
(9, 9, 2, '2026-12-16 12:18:00', 2, '2026-12-18 12:18:00', 290000.00, 'Selesai'),
(10, 10, 2, '2026-12-16 12:57:00', 3, '2026-12-19 12:57:00', 1710015.00, 'Aktif');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `peralatan_id` (`peralatan_id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`k`);

--
-- Indexes for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaksi_id` (`transaksi_id`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `peralatan`
--
ALTER TABLE `peralatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pelanggan_id` (`pelanggan_id`),
  ADD KEY `kasir_id` (`kasir_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `peralatan`
--
ALTER TABLE `peralatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`),
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`peralatan_id`) REFERENCES `peralatan` (`id`);

--
-- Constraints for table `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`);

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`kasir_id`) REFERENCES `pengguna` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
