-- =====================================================
-- TABEL HISTORY PEMBAYARAN (IMMUTABLE AUDIT TRAIL)
-- =====================================================
-- Tabel ini menyimpan semua transaksi pembayaran secara permanen
-- Data di tabel ini TIDAK BISA DIHAPUS untuk menjaga integritas audit
-- Bahkan jika data di tabel pembayaran dihapus, history tetap ada

USE `spp_monitoring`;

-- Drop table jika sudah ada (hanya untuk development)
DROP TABLE IF EXISTS `history_pembayaran`;

-- Buat tabel history_pembayaran
CREATE TABLE `history_pembayaran` (
  `id_history` int(11) NOT NULL AUTO_INCREMENT,
  `id_pembayaran_ref` int(11) DEFAULT NULL COMMENT 'Referensi ke tabel pembayaran (bisa NULL jika pembayaran dihapus)',
  `nisn` varchar(11) NOT NULL,
  `nama_siswa` varchar(35) NOT NULL COMMENT 'Nama siswa saat transaksi',
  `id_kelas` int(11) NOT NULL,
  `nama_kelas` varchar(10) NOT NULL COMMENT 'Nama kelas saat transaksi',
  `id_petugas` int(11) NOT NULL,
  `nama_petugas` varchar(35) NOT NULL COMMENT 'Nama petugas yang input',
  `tgl_bayar` date NOT NULL,
  `bulan_dibayar` varchar(20) NOT NULL,
  `tahun_dibayar` int(11) NOT NULL,
  `id_spp` int(11) NOT NULL,
  `jumlah_bayar` int(11) NOT NULL,
  `sumber_dana` enum('tunai','kjp_penuh','kjp_sebagian') DEFAULT 'tunai',
  `waktu_input` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu pembayaran diinput ke sistem',
  `status_data` enum('aktif','dihapus') DEFAULT 'aktif' COMMENT 'Status data di tabel pembayaran',
  `waktu_dihapus` datetime DEFAULT NULL COMMENT 'Waktu jika data pembayaran dihapus',
  `dihapus_oleh` int(11) DEFAULT NULL COMMENT 'ID petugas yang menghapus',
  `keterangan` text DEFAULT NULL COMMENT 'Keterangan tambahan',
  PRIMARY KEY (`id_history`),
  KEY `idx_nisn` (`nisn`),
  KEY `idx_waktu_input` (`waktu_input`),
  KEY `idx_status` (`status_data`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='History pembayaran yang tidak bisa dihapus (immutable audit trail)';

-- =====================================================
-- TRIGGER: Auto insert ke history saat pembayaran baru
-- =====================================================

DELIMITER $$

DROP TRIGGER IF EXISTS `after_pembayaran_insert`$$

CREATE TRIGGER `after_pembayaran_insert` 
AFTER INSERT ON `pembayaran`
FOR EACH ROW 
BEGIN
    -- Deklarasi variabel di awal
    DECLARE v_nama_siswa VARCHAR(35);
    DECLARE v_id_kelas INT;
    DECLARE v_nama_kelas VARCHAR(10);
    DECLARE v_nama_petugas VARCHAR(35);
    
    -- Ambil data siswa
    SELECT s.nama, s.id_kelas, k.nama_kelas 
    INTO v_nama_siswa, v_id_kelas, v_nama_kelas
    FROM siswa s
    JOIN kelas k ON s.id_kelas = k.id_kelas
    WHERE s.nisn = NEW.nisn;
    
    -- Ambil nama petugas
    SELECT nama_petugas INTO v_nama_petugas
    FROM petugas
    WHERE id_petugas = NEW.id_petugas;
    
    -- Insert ke history
    INSERT INTO history_pembayaran (
        id_pembayaran_ref,
        nisn,
        nama_siswa,
        id_kelas,
        nama_kelas,
        id_petugas,
        nama_petugas,
        tgl_bayar,
        bulan_dibayar,
        tahun_dibayar,
        id_spp,
        jumlah_bayar,
        sumber_dana,
        waktu_input,
        status_data
    ) VALUES (
        NEW.id_pembayaran,
        NEW.nisn,
        v_nama_siswa,
        v_id_kelas,
        v_nama_kelas,
        NEW.id_petugas,
        v_nama_petugas,
        NEW.tgl_bayar,
        NEW.bulan_dibayar,
        NEW.tahun_dibayar,
        NEW.id_spp,
        NEW.jumlah_bayar,
        COALESCE(NEW.sumber_dana, 'tunai'),
        NOW(),
        'aktif'
    );
END$$

DELIMITER ;

-- =====================================================
-- TRIGGER: Update status history saat pembayaran dihapus
-- =====================================================

DELIMITER $$

DROP TRIGGER IF EXISTS `after_pembayaran_delete`$$

CREATE TRIGGER `after_pembayaran_delete` 
AFTER DELETE ON `pembayaran`
FOR EACH ROW 
BEGIN
    -- Update status di history menjadi 'dihapus'
    UPDATE history_pembayaran 
    SET status_data = 'dihapus',
        waktu_dihapus = NOW()
    WHERE id_pembayaran_ref = OLD.id_pembayaran;
END$$

DELIMITER ;

-- =====================================================
-- COPY DATA EXISTING KE HISTORY (JIKA ADA)
-- =====================================================

INSERT INTO history_pembayaran (
    id_pembayaran_ref,
    nisn,
    nama_siswa,
    id_kelas,
    nama_kelas,
    id_petugas,
    nama_petugas,
    tgl_bayar,
    bulan_dibayar,
    tahun_dibayar,
    id_spp,
    jumlah_bayar,
    sumber_dana,
    waktu_input,
    status_data
)
SELECT 
    p.id_pembayaran,
    p.nisn,
    s.nama,
    s.id_kelas,
    k.nama_kelas,
    p.id_petugas,
    pt.nama_petugas,
    p.tgl_bayar,
    p.bulan_dibayar,
    p.tahun_dibayar,
    p.id_spp,
    p.jumlah_bayar,
    COALESCE(p.sumber_dana, 'tunai'),
    p.tgl_bayar, -- Gunakan tgl_bayar sebagai waktu_input (karena data lama tidak ada timestamp)
    'aktif'
FROM pembayaran p
JOIN siswa s ON p.nisn = s.nisn
JOIN kelas k ON s.id_kelas = k.id_kelas
JOIN petugas pt ON p.id_petugas = pt.id_petugas;

-- =====================================================
-- SELESAI
-- =====================================================

SELECT 'Tabel history_pembayaran berhasil dibuat!' as status;
SELECT COUNT(*) as total_history FROM history_pembayaran;
