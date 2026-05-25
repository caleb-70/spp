# 🔐 LOGIN CREDENTIALS

## 👨‍💼 ADMIN
```
Username: admin1
Password: admin
```
**Akses:** Full access (CRUD semua data, input pembayaran, laporan)

---

## 👤 PETUGAS
```
Username: petugas1
Password: petugas
```
**Akses:** Input pembayaran, lihat data siswa, laporan

---

## 🎓 SISWA (Contoh)
```
Username: 2020112233
Password: 150805
```

**Data Siswa:**
- NISN: 2020112233
- Nama: Muhammad Ramdan
- Tanggal Lahir: 15 Agustus 2005
- Password Format: DDMMYY → 150805

**Akses:** Lihat tagihan & history pembayaran sendiri (read-only)

---

## 📝 CATATAN PASSWORD SISWA

Password siswa menggunakan format **DDMMYY** (6 digit dari tanggal lahir):

| Tanggal Lahir | Format | Password |
|---------------|--------|----------|
| 15-08-2005 | DD-MM-YY | 150805 |
| 01-01-2005 | DD-MM-YY | 010105 |
| 25-12-2004 | DD-MM-YY | 251204 |

**Contoh:**
- Lahir: 15 Agustus 2005
- DD = 15
- MM = 08
- YY = 05
- Password = **150805**

---

## 🔄 CARA TAMBAH SISWA BARU

1. **Tambah di tabel `siswa`:**
```sql
INSERT INTO `siswa` VALUES 
('NISN', 'NIS', 'Nama', 'YYYY-MM-DD', id_kelas, 'Alamat', 'No HP', id_spp);
```

2. **Tambah akun login di tabel `petugas`:**
```sql
INSERT INTO `petugas` VALUES 
(NULL, 'NISN', 'DDMMYY', 'Nama', 'siswa');
```

**Contoh:**
```sql
-- Siswa: Budi lahir 20 Maret 2005
INSERT INTO `siswa` VALUES 
('2020112234', '18191011', 'Budi Santoso', '2005-03-20', 1, 'Jl. Merdeka No.10', '081234567890', 3);

INSERT INTO `petugas` VALUES 
(NULL, '2020112234', '200305', 'Budi Santoso', 'siswa');
```

---

## 🌐 URL AKSES

**Local Development (Laragon):**
```
http://localhost/spp-github/
```

**Login Admin/Petugas:**
```
http://localhost/spp-github/index.php
```

**Login Siswa/Orang Tua:**
```
http://localhost/spp-github/login_siswa.php
```

---

## ⚠️ TROUBLESHOOTING

**Login gagal?**
- Cek username & password (case-sensitive)
- Pastikan database sudah diimport
- Cek koneksi database di `koneksi.php`

**Password siswa salah?**
- Format harus DDMMYY (6 digit)
- Contoh: 15-08-2005 = 150805 (bukan 15082005)
- Cek tanggal lahir di tabel `siswa`
