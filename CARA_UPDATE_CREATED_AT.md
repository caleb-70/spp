# Cara Update Database - Tambah Kolom created_at

## Langkah-langkah:

### 1. Buka phpMyAdmin
- Akses: `http://localhost/phpmyadmin`
- Login dengan user MySQL Anda

### 2. Pilih Database
- Klik database `spp` di sidebar kiri

### 3. Jalankan SQL Query
- Klik tab **SQL** di bagian atas
- Copy-paste query berikut:

```sql
-- Tambah kolom created_at untuk mencatat waktu input pembayaran
ALTER TABLE `pembayaran` 
ADD COLUMN `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP AFTER `sumber_dana`;

-- Update data lama dengan tgl_bayar sebagai created_at (opsional)
UPDATE `pembayaran` 
SET `created_at` = `tgl_bayar` 
WHERE `created_at` IS NULL;
```

- Klik tombol **Go** untuk menjalankan query

### 4. Verifikasi
- Klik tabel `pembayaran` di sidebar
- Klik tab **Structure**
- Pastikan kolom `created_at` sudah ada dengan tipe `DATETIME`

## Penjelasan Kolom:

| Kolom | Fungsi | Contoh |
|-------|--------|--------|
| `tgl_bayar` | Tanggal pembayaran yang diinput petugas (manual) | 15/02/2026 |
| `created_at` | Waktu kapan data diinput ke sistem (otomatis) | 22/05/2026 14:30:45 |

## Fitur Baru:

### 1. Admin - Konfirmasi Pembayaran
- Kolom baru: **Waktu Input**
- Menampilkan kapan pembayaran diinput ke sistem
- Format: `22/05/2026 14:30`
- Urutan: Terbaru dulu (berdasarkan `created_at`)

### 2. Siswa - History Pembayaran
- Sudah ada field **Waktu Input**
- Menggunakan tabel `history_pembayaran`

## Catatan:
- Kolom `created_at` akan otomatis terisi saat ada pembayaran baru
- Data lama akan menggunakan `tgl_bayar` sebagai `created_at`
- Tidak perlu update manual untuk pembayaran baru
