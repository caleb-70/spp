-- =====================================================
-- SISTEM PEMBAYARAN SPP - SMP FATAHILLAH
-- Database Lengkap dengan Support KJP
-- =====================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- =====================================================
-- CREATE DATABASE
-- =====================================================

CREATE DATABASE IF NOT EXISTS `spp_monitoring` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `spp_monitoring`;

-- =====================================================
-- TABLE: kelas
-- =====================================================

DROP TABLE IF EXISTS `kelas`;
CREATE TABLE `kelas` (
  `id_kelas` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kelas` varchar(10) NOT NULL,
  `kompetensi_keahlian` varchar(50) NOT NULL,
  PRIMARY KEY (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `kompetensi_keahlian`) VALUES
(1, 'VII A', 'Umum'),
(2, 'VII B', 'Umum'),
(3, 'VIII A', 'Umum');

-- =====================================================
-- TABLE: spp
-- =====================================================

DROP TABLE IF EXISTS `spp`;
CREATE TABLE `spp` (
  `id_spp` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` int(11) NOT NULL,
  `nominal` int(11) NOT NULL,
  PRIMARY KEY (`id_spp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `spp` (`id_spp`, `tahun`, `nominal`) VALUES
(1, 2023, 150000),
(2, 2024, 160000),
(3, 2025, 170000);

-- =====================================================
-- TABLE: siswa (DENGAN SUPPORT KJP)
-- =====================================================

DROP TABLE IF EXISTS `siswa`;
CREATE TABLE `siswa` (
  `nisn` varchar(11) NOT NULL,
  `nis` varchar(11) NOT NULL,
  `nama` varchar(35) NOT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `id_kelas` int(11) NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(13) NOT NULL,
  `id_spp` int(11) NOT NULL,
  `status_kjp` enum('tidak','penuh','sebagian') DEFAULT 'tidak' COMMENT 'Status penerima KJP',
  `nomor_kjp` varchar(20) DEFAULT NULL COMMENT 'Nomor Kartu KJP',
  `keterangan_kjp` text DEFAULT NULL COMMENT 'Keterangan tambahan KJP',
  PRIMARY KEY (`nisn`),
  KEY `id_kelas` (`id_kelas`),
  KEY `id_spp` (`id_spp`),
  CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`),
  CONSTRAINT `siswa_ibfk_2` FOREIGN KEY (`id_spp`) REFERENCES `spp` (`id_spp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data siswa contoh
INSERT INTO `siswa` (`nisn`, `nis`, `nama`, `tgl_lahir`, `id_kelas`, `alamat`, `no_telp`, `id_spp`, `status_kjp`, `nomor_kjp`, `keterangan_kjp`) VALUES
('2020112233', '18191010', 'Muhammad Ramdan', '2005-08-15', 1, 'Perumahan Padasuka blok c no.32', '089665412345', 3, 'tidak', NULL, NULL),
('2020112234', '18191011', 'Siti Nurhaliza', '2005-12-20', 1, 'Jl. Merdeka No. 45', '089665412346', 3, 'penuh', 'KJP2020001234', 'Penerima KJP Penuh dari Pemerintah'),
('2020112235', '18191012', 'Ahmad Fauzi', '2005-09-10', 2, 'Jl. Pahlawan No. 12', '089665412347', 3, 'sebagian', 'KJP2020001235', 'Penerima KJP Sebagian 50%');

-- =====================================================
-- TABLE: petugas
-- =====================================================

DROP TABLE IF EXISTS `petugas`;
CREATE TABLE `petugas` (
  `id_petugas` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(25) NOT NULL,
  `password` varchar(32) NOT NULL,
  `nama_petugas` varchar(35) NOT NULL,
  `level` enum('admin','petugas','siswa') NOT NULL,
  PRIMARY KEY (`id_petugas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password siswa format: DDMMYY (dari tanggal lahir)
-- Contoh: 15-08-2005 = 150805
INSERT INTO `petugas` (`id_petugas`, `username`, `password`, `nama_petugas`, `level`) VALUES
(1, 'admin1', 'admin', 'Admin Utama', 'admin'),
(2, 'petugas1', 'petugas', 'Petugas Keuangan', 'petugas'),
(3, '2020112233', '150805', 'Muhammad Ramdan', 'siswa'),
(4, '2020112234', '201205', 'Siti Nurhaliza', 'siswa'),
(5, '2020112235', '100905', 'Ahmad Fauzi', 'siswa');

-- =====================================================
-- TABLE: pembayaran (DENGAN SUMBER DANA)
-- =====================================================

DROP TABLE IF EXISTS `pembayaran`;
CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT,
  `id_petugas` int(11) NOT NULL,
  `nisn` varchar(11) NOT NULL,
  `tgl_bayar` date NOT NULL,
  `bulan_dibayar` varchar(8) NOT NULL,
  `tahun_dibayar` varchar(4) NOT NULL,
  `id_spp` int(11) NOT NULL,
  `jumlah_bayar` int(11) NOT NULL,
  `sumber_dana` enum('tunai','kjp_penuh','kjp_sebagian') DEFAULT 'tunai' COMMENT 'Sumber dana pembayaran',
  PRIMARY KEY (`id_pembayaran`),
  KEY `id_petugas` (`id_petugas`),
  KEY `nisn` (`nisn`),
  KEY `id_spp` (`id_spp`),
  CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id_petugas`),
  CONSTRAINT `pembayaran_ibfk_2` FOREIGN KEY (`nisn`) REFERENCES `siswa` (`nisn`),
  CONSTRAINT `pembayaran_ibfk_3` FOREIGN KEY (`id_spp`) REFERENCES `spp` (`id_spp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data pembayaran contoh
INSERT INTO `pembayaran` (`id_pembayaran`, `id_petugas`, `nisn`, `tgl_bayar`, `bulan_dibayar`, `tahun_dibayar`, `id_spp`, `jumlah_bayar`, `sumber_dana`) VALUES
-- Siswa Reguler (Muhammad Ramdan)
(1, 2, '2020112233', '2025-01-05', 'januari', '2025', 3, 170000, 'tunai'),
(2, 2, '2020112233', '2025-02-05', 'februari', '2025', 3, 170000, 'tunai'),
(3, 2, '2020112233', '2025-03-05', 'maret', '2025', 3, 170000, 'tunai'),

-- Siswa KJP Penuh (Siti Nurhaliza) - Bayar Rp 0
(4, 2, '2020112234', '2025-01-05', 'januari', '2025', 3, 0, 'kjp_penuh'),
(5, 2, '2020112234', '2025-02-05', 'februari', '2025', 3, 0, 'kjp_penuh'),
(6, 2, '2020112234', '2025-03-05', 'maret', '2025', 3, 0, 'kjp_penuh'),

-- Siswa KJP Sebagian (Ahmad Fauzi) - Bayar 50% = Rp 85.000
(7, 2, '2020112235', '2025-01-10', 'januari', '2025', 3, 85000, 'kjp_sebagian'),
(8, 2, '2020112235', '2025-02-10', 'februari', '2025', 3, 85000, 'kjp_sebagian'),
(9, 2, '2020112235', '2025-03-10', 'maret', '2025', 3, 85000, 'kjp_sebagian');

-- =====================================================
-- VIEWS UNTUK LAPORAN
-- =====================================================

-- View: Rekap Siswa berdasarkan Status KJP
CREATE OR REPLACE VIEW `view_rekap_kjp` AS
SELECT 
    k.nama_kelas,
    COUNT(s.nisn) as total_siswa,
    SUM(CASE WHEN s.status_kjp = 'penuh' THEN 1 ELSE 0 END) as kjp_penuh,
    SUM(CASE WHEN s.status_kjp = 'sebagian' THEN 1 ELSE 0 END) as kjp_sebagian,
    SUM(CASE WHEN s.status_kjp = 'tidak' THEN 1 ELSE 0 END) as non_kjp
FROM siswa s
JOIN kelas k ON s.id_kelas = k.id_kelas
GROUP BY k.nama_kelas;

-- View: Total Subsidi KJP per Bulan
CREATE OR REPLACE VIEW `view_subsidi_kjp` AS
SELECT 
    p.tahun_dibayar,
    p.bulan_dibayar,
    COUNT(DISTINCT p.nisn) as jumlah_siswa_kjp,
    SUM(CASE 
        WHEN p.sumber_dana = 'kjp_penuh' THEN spp.nominal 
        WHEN p.sumber_dana = 'kjp_sebagian' THEN (spp.nominal - p.jumlah_bayar)
        ELSE 0 
    END) as total_subsidi
FROM pembayaran p
JOIN siswa s ON p.nisn = s.nisn
JOIN spp ON p.id_spp = spp.id_spp
WHERE p.sumber_dana IN ('kjp_penuh', 'kjp_sebagian')
GROUP BY p.tahun_dibayar, p.bulan_dibayar
ORDER BY p.tahun_dibayar DESC, 
    FIELD(p.bulan_dibayar, 'januari', 'februari', 'maret', 'april', 'mei', 'juni', 
          'juli', 'agustus', 'september', 'oktober', 'november', 'desember');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- =====================================================
-- SELESAI!
-- =====================================================
-- Database sudah siap digunakan dengan fitur:
-- 1. Support KJP (Penuh & Sebagian)
-- 2. Tracking sumber dana pembayaran
-- 3. View untuk laporan KJP
-- 4. Data contoh lengkap
-- =====================================================
