# 📦 CARA IMPORT DATABASE

## 🎯 File Database
**File:** `database/spp_complete.sql`

Database ini sudah lengkap dengan:
- ✅ Semua tabel (kelas, spp, siswa, petugas, pembayaran)
- ✅ Support KJP (Kartu Jakarta Pintar)
- ✅ Data contoh lengkap (3 siswa: reguler, KJP penuh, KJP sebagian)
- ✅ View untuk laporan KJP

---

## 🚀 CARA IMPORT (MUDAH)

### Via phpMyAdmin:

1. **Buka phpMyAdmin**
   ```
   http://localhost/phpmyadmin
   ```

2. **Klik tab "Import"** di menu atas

3. **Klik "Choose File"** atau "Pilih File"

4. **Pilih file:**
   ```
   C:\laragon\www\fatahillah\database\spp_complete.sql
   ```

5. **Klik "Go"** atau "Kirim" di bawah

6. **Tunggu sampai selesai** - Akan muncul pesan sukses

7. **Selesai!** Database `spp_monitoring` sudah siap

---

## ✅ CEK HASIL IMPORT

### 1. Cek Database:
- Klik database `spp_monitoring` di sidebar kiri
- Harus ada 5 tabel:
  - ✅ kelas (3 data)
  - ✅ spp (3 data)
  - ✅ siswa (3 data)
  - ✅ petugas (5 data)
  - ✅ pembayaran (9 data)

### 2. Cek Kolom KJP di Tabel Siswa:
- Klik tabel `siswa`
- Klik tab "Structure"
- Harus ada kolom:
  - ✅ status_kjp
  - ✅ nomor_kjp
  - ✅ keterangan_kjp

### 3. Cek Kolom Sumber Dana di Tabel Pembayaran:
- Klik tabel `pembayaran`
- Klik tab "Structure"
- Harus ada kolom:
  - ✅ sumber_dana

---

## 🔐 LOGIN CREDENTIALS

### Admin:
- Username: `admin1`
- Password: `admin`
- URL: `http://localhost/fatahillah/admin/`

### Petugas:
- Username: `petugas1`
- Password: `petugas`
- URL: `http://localhost/fatahillah/admin/`

### Siswa Reguler:
- NISN: `2020112233`
- Password: `150805` (tanggal lahir: 15-08-2005)
- URL: `http://localhost/fatahillah/siswa/`

### Siswa KJP Penuh:
- NISN: `2020112234`
- Password: `201205` (tanggal lahir: 20-12-2005)
- URL: `http://localhost/fatahillah/siswa/`

### Siswa KJP Sebagian:
- NISN: `2020112235`
- Password: `100905` (tanggal lahir: 10-09-2005)
- URL: `http://localhost/fatahillah/siswa/`

---

## 🎓 DATA CONTOH

### Siswa 1: Muhammad Ramdan (Reguler)
- NISN: 2020112233
- Kelas: VII A
- SPP: Rp 170.000/bulan
- Status: Reguler (bayar penuh)
- Sudah bayar: Januari, Februari, Maret 2025

### Siswa 2: Siti Nurhaliza (KJP Penuh)
- NISN: 2020112234
- Kelas: VII A
- SPP: Rp 170.000/bulan
- Status: KJP Penuh (bayar Rp 0)
- Nomor KJP: KJP2020001234
- Sudah bayar: Januari, Februari, Maret 2025

### Siswa 3: Ahmad Fauzi (KJP Sebagian)
- NISN: 2020112235
- Kelas: VII B
- SPP: Rp 170.000/bulan
- Status: KJP Sebagian 50% (bayar Rp 85.000)
- Nomor KJP: KJP2020001235
- Sudah bayar: Januari, Februari, Maret 2025

---

## ⚠️ TROUBLESHOOTING

### Error: "Database already exists"
**Solusi:**
1. Klik database `spp_monitoring` di sidebar
2. Klik tab "Operations"
3. Scroll ke bawah, klik "Drop the database (DROP)"
4. Konfirmasi
5. Import ulang file `spp_complete.sql`

### Error: "Table already exists"
**Solusi:**
File `spp_complete.sql` sudah include `DROP TABLE IF EXISTS`, jadi akan otomatis hapus tabel lama. Kalau masih error, drop database dulu (lihat cara di atas).

### Error: "Foreign key constraint fails"
**Solusi:**
Import file lengkap `spp_complete.sql` dari awal. Jangan import sebagian-sebagian.

---

## 🎯 SETELAH IMPORT

1. **Clear browser cache:** Ctrl + F5

2. **Test login admin:**
   ```
   http://localhost/fatahillah/admin/
   Username: admin1
   Password: admin
   ```

3. **Test login siswa:**
   ```
   http://localhost/fatahillah/siswa/
   NISN: 2020112233
   Password: 150805
   ```

4. **Cek dashboard siswa:**
   - Harus muncul info cards
   - Harus ada tagihan belum dibayar
   - Harus ada history pembayaran

---

## 📞 BANTUAN

Kalau masih error, cek:
1. ✅ Laragon sudah running
2. ✅ MySQL sudah aktif
3. ✅ File `koneksi.php` sudah benar
4. ✅ Browser cache sudah di-clear

---

**Database siap digunakan! 🎉**
