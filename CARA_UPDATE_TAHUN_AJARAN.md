# Cara Update Format Tahun Ajaran

## Perubahan Format Tahun

Sistem SPP sekarang menggunakan format **Tahun Ajaran** yang sesuai dengan kalender akademik sekolah:

- **Format Lama**: `2024` (hanya tahun)
- **Format Baru**: `2024/2025` (tahun ajaran)

### Kenapa Perlu Diubah?

Tahun ajaran di sekolah dimulai dari **Juli** dan berakhir di **Juni** tahun berikutnya:
- **Semester Ganjil**: Juli - Desember (2024)
- **Semester Genap**: Januari - Juni (2025)

Jadi tahun ajaran `2024/2025` mencakup:
- Juli 2024, Agustus 2024, ..., Desember 2024
- Januari 2025, Februari 2025, ..., Juni 2025

---

## Langkah Update Database

### 1. Backup Database Dulu!

```bash
# Di phpMyAdmin atau command line
mysqldump -u root spp_monitoring > backup_spp_sebelum_update.sql
```

### 2. Jalankan SQL Update

1. Buka **phpMyAdmin** → Database `spp_monitoring`
2. Klik tab **SQL**
3. Copy isi file `database/update_tahun_ajaran.sql`
4. Paste dan klik **Go**

### 3. Verifikasi Hasil

Cek tabel `spp`:

```sql
SELECT * FROM spp ORDER BY tahun DESC;
```

Harusnya muncul:
```
| id_spp | tahun     | nominal |
|--------|-----------|---------|
| 3      | 2025/2026 | 170000  |
| 2      | 2024/2025 | 160000  |
| 1      | 2023/2024 | 150000  |
```

---

## Fitur Baru di Transaksi

### Filter Tahun Berdasarkan Kelas

Sistem sekarang otomatis membatasi tahun yang bisa dibayar berdasarkan tingkat kelas:

| Kelas | Tahun yang Bisa Dibayar | Keterangan |
|-------|-------------------------|------------|
| **VII (7)** | 1 tahun (tahun ini saja) | Siswa baru, hanya bayar tahun ajaran sekarang |
| **VIII (8)** | 2 tahun (tahun ini + 1 tahun lalu) | Bisa bayar tunggakan tahun lalu |
| **IX (9)** | 3 tahun (tahun ini + 2 tahun lalu) | Bisa bayar tunggakan 2 tahun lalu |

### Contoh Penggunaan

**Siswa Kelas VII:**
- Hanya bisa bayar tahun `2025/2026` (tahun ajaran sekarang)

**Siswa Kelas VIII:**
- Bisa bayar tahun `2025/2026` (tahun ini)
- Bisa bayar tahun `2024/2025` (tunggakan tahun lalu)

**Siswa Kelas IX:**
- Bisa bayar tahun `2025/2026` (tahun ini)
- Bisa bayar tahun `2024/2025` (tunggakan 1 tahun lalu)
- Bisa bayar tahun `2023/2024` (tunggakan 2 tahun lalu)

---

## Cara Tambah Tahun Ajaran Baru

Setiap tahun ajaran baru, admin perlu tambah data SPP:

```sql
-- Contoh: Tambah tahun ajaran 2026/2027 dengan nominal Rp 180.000
INSERT INTO spp (tahun, nominal) VALUES ('2026/2027', 180000);
```

Atau lewat halaman admin (jika ada menu Kelola SPP).

---

## Troubleshooting

### Error: Data type mismatch

Jika ada error saat update, coba:

```sql
-- Cek tipe data kolom tahun
DESCRIBE spp;

-- Jika masih INT, ubah manual:
ALTER TABLE spp MODIFY COLUMN tahun VARCHAR(9) NOT NULL;
ALTER TABLE pembayaran MODIFY COLUMN tahun_dibayar VARCHAR(9) NOT NULL;
```

### Data Pembayaran Lama Tidak Muncul

Data pembayaran lama masih menggunakan format tahun `2024`. Untuk migrasi:

```sql
-- Lihat data pembayaran dengan tahun lama
SELECT DISTINCT tahun_dibayar FROM pembayaran WHERE tahun_dibayar NOT LIKE '%/%';

-- Update manual jika perlu (HATI-HATI!)
-- UPDATE pembayaran SET tahun_dibayar = '2024/2025' WHERE tahun_dibayar = '2024';
```

---

## Catatan Penting

1. **Backup dulu** sebelum update database!
2. Tahun ajaran dimulai dari **Juli**, bukan Januari
3. Format tahun harus konsisten: `2024/2025` (pakai slash `/`)
4. Sistem otomatis convert tahun lama ke format baru
5. File backup otomatis dibuat: `spp_backup` dan `pembayaran_backup`

---

## File yang Diupdate

- ✅ `transaksi.php` - Support format tahun ajaran
- ✅ `proses_transaksi.php` - Handle tahun ajaran
- ✅ `database/update_tahun_ajaran.sql` - Script update database
- ✅ `CARA_UPDATE_TAHUN_AJARAN.md` - Dokumentasi ini

---

**Selamat! Sistem SPP sekarang menggunakan format Tahun Ajaran yang benar! 🎓**
