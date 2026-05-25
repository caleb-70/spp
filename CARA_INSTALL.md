# Cara Install Sistem Monitoring Pembayaran Sekolah

## 1. Import Database Baru

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru dengan nama: `spp_monitoring`
3. Import file: `database/spp_new.sql`

## 2. Update Koneksi Database

File `koneksi.php` sudah diset ke database `spp`:
```php
$koneksi = mysqli_connect("localhost","root","","spp");
```

**Jika pakai database baru (`spp_monitoring`), ganti jadi:**
```php
$koneksi = mysqli_connect("localhost","root","","spp_monitoring");
```

## 3. Login Credentials

### Admin:
- Username: `admin1`
- Password: `admin`

### Petugas:
- Username: `petugas1`
- Password: `petugas`

### Siswa (Contoh):
- Username: `2020112233` (NISN)
- Password: `150805` (Format DDMMYY dari tanggal lahir 15-08-2005)

**Detail Siswa:**
- NISN: 2020112233
- Nama: Muhammad Ramdan
- Tanggal Lahir: 15 Agustus 2005
- Kelas: X MIPA 1

## 4. Fitur Sistem

### Admin/Petugas:
- ✅ Input pembayaran cash siswa
- ✅ CRUD data siswa, kelas, SPP, petugas
- ✅ Lihat laporan pembayaran
- ✅ Export laporan ke Word

### Siswa/Orang Tua (Shared Login):
- ✅ Login dengan NISN & password (DDMMYY)
- ✅ Lihat data siswa
- ✅ Lihat tagihan belum dibayar
- ✅ Lihat history pembayaran lengkap

## 5. Konsep Sistem

**Masalah:**
Siswa menerima uang SPP dari orang tua tapi tidak dibayarkan ke sekolah.

**Solusi:**
1. Siswa bayar cash ke TU/Admin di sekolah
2. Admin/Petugas input pembayaran ke sistem
3. Orang tua bisa login ke akun siswa (shared login)
4. Orang tua lihat history pembayaran & tagihan
5. Transparansi = Orang tua tahu kapan anak benar-benar bayar

## 6. Perubahan dari Versi Lama

### Dihapus:
- ❌ Fitur bayar online (payment gateway)
- ❌ Notifikasi Email/SMS
- ❌ Metode pembayaran (transfer, e-wallet, VA, QRIS)
- ❌ Status pembayaran (pending/success/failed)
- ❌ Payment reference code

### Simplified:
- ✅ Cash payment only
- ✅ Input manual oleh admin/petugas
- ✅ Siswa & orang tua monitoring via shared login
- ✅ Password otomatis dari tanggal lahir (DDMMYY)

## 7. Struktur Database

### Tabel `siswa`:
- Tambah kolom: `tgl_lahir` (untuk generate password)

### Tabel `pembayaran`:
- Hapus kolom: `metode_pembayaran`, `status_pembayaran`, `payment_reference`
- Simplified: Cash only

### Tabel `petugas`:
- Password siswa format: DDMMYY (dari tanggal lahir)

## 8. Troubleshooting

**Error foreign key:**
- Pastikan data di tabel `spp` dan `kelas` sudah ada sebelum insert siswa
- Pastikan `id_spp` dan `id_kelas` di tabel siswa sesuai dengan yang ada di master

**Login siswa gagal:**
- Cek password format DDMMYY (6 digit)
- Contoh: Lahir 15 Agustus 2005 = 150805

**Pembayaran tidak muncul:**
- Cek NISN siswa sudah benar
- Cek bulan dan tahun pembayaran
