-- Tambah kolom created_at untuk mencatat waktu input pembayaran
-- Jalankan query ini di phpMyAdmin atau MySQL client

ALTER TABLE `pembayaran` 
ADD COLUMN `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP AFTER `sumber_dana`;

-- Update data lama dengan tgl_bayar sebagai created_at (opsional)
UPDATE `pembayaran` 
SET `created_at` = `tgl_bayar` 
WHERE `created_at` IS NULL;

-- Penjelasan:
-- created_at = Waktu kapan data pembayaran diinput ke sistem (otomatis)
-- tgl_bayar = Tanggal pembayaran yang diinput oleh petugas (manual)
