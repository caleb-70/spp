-- =====================================================
-- UPDATE TAHUN AJARAN FORMAT
-- Mengubah format tahun dari 2024 menjadi 2024/2025
-- =====================================================

USE `spp_monitoring`;

-- =====================================================
-- STEP 1: Ubah tipe kolom tahun di tabel SPP
-- =====================================================

-- Backup data lama
CREATE TABLE IF NOT EXISTS `spp_backup` AS SELECT * FROM `spp`;

-- Ubah kolom tahun dari INT menjadi VARCHAR untuk support format 2024/2025
ALTER TABLE `spp` MODIFY COLUMN `tahun` VARCHAR(9) NOT NULL;

-- =====================================================
-- STEP 2: Update data tahun yang sudah ada
-- =====================================================

-- Update tahun yang masih format integer ke format tahun ajaran
UPDATE `spp` SET `tahun` = CONCAT(`tahun`, '/', CAST(`tahun` AS UNSIGNED) + 1) WHERE `tahun` NOT LIKE '%/%';

-- =====================================================
-- STEP 3: Ubah tipe kolom tahun_dibayar di tabel pembayaran
-- =====================================================

-- Backup data pembayaran
CREATE TABLE IF NOT EXISTS `pembayaran_backup` AS SELECT * FROM `pembayaran`;

-- Ubah kolom tahun_dibayar dari VARCHAR(4) menjadi VARCHAR(9)
ALTER TABLE `pembayaran` MODIFY COLUMN `tahun_dibayar` VARCHAR(9) NOT NULL;

-- Update data pembayaran yang masih format lama (opsional, jika ada data lama)
-- UPDATE `pembayaran` SET `tahun_dibayar` = CONCAT(`tahun_dibayar`, '/', CAST(`tahun_dibayar` AS UNSIGNED) + 1) WHERE `tahun_dibayar` NOT LIKE '%/%';

-- =====================================================
-- STEP 4: Insert data tahun ajaran baru (contoh)
-- =====================================================

-- Hapus data lama jika perlu (HATI-HATI!)
-- DELETE FROM `spp` WHERE tahun IN ('2023', '2024', '2025');

-- Insert tahun ajaran baru dengan format yang benar
INSERT INTO `spp` (`tahun`, `nominal`) VALUES
('2023/2024', 150000),
('2024/2025', 160000),
('2025/2026', 170000)
ON DUPLICATE KEY UPDATE nominal = VALUES(nominal);

-- =====================================================
-- SELESAI!
-- =====================================================
-- Catatan:
-- 1. Tahun ajaran dimulai dari Juli (semester ganjil)
-- 2. Format: 2024/2025 = Juli 2024 s/d Juni 2025
-- 3. Backup table sudah dibuat: spp_backup, pembayaran_backup
-- =====================================================

SELECT 'Update tahun ajaran selesai!' as status;
SELECT * FROM spp ORDER BY tahun DESC;
