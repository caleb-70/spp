# 🎓 SISTEM PEMBAYARAN SPP - SMP FATAHILLAH

## 🎯 Judul Sistem
**"SISTEM INFORMASI MANAJEMEN PEMBAYARAN SPP BERBASIS WEB UNTUK MENINGKATKAN TRANSPARANSI DAN AKUNTABILITAS KEUANGAN DI SMP FATAHILLAH"**

---

## 🚀 QUICK START

### 1. Import Database
```
1. Buka http://localhost/phpmyadmin
2. Klik tab "Import"
3. Pilih file: database/spp_complete.sql
4. Klik "Go"
5. Selesai!
```
📖 **Panduan lengkap:** [CARA_IMPORT_DATABASE.md](CARA_IMPORT_DATABASE.md)

### 2. Akses Sistem
- **Admin:** `http://localhost/fatahillah/admin/` (admin1 / admin)
- **Siswa:** `http://localhost/fatahillah/siswa/` (2020112233 / 150805)

---

## ✨ FITUR UTAMA

### 👨‍💼 Untuk Admin/Petugas:
✅ Dashboard futuristik dengan gradient theme
✅ Input pembayaran SPP (cash di sekolah)
✅ Kelola data siswa (termasuk status KJP)
✅ **Auto-Create Account Siswa** - Input siswa baru otomatis buat akun login
✅ **Auto-Update Password** - Edit tanggal lahir otomatis update password
✅ **Auto-Delete Account** - Hapus siswa otomatis hapus akun login
✅ Kelola data kelas & SPP
✅ Generate laporan pembayaran
✅ Export data ke Excel

### 🎓 Untuk Siswa:
✅ **Info Cards Besar** - Ringkasan jelas (sudah bayar/belum)
✅ Cek tagihan SPP per bulan
✅ Lihat history pembayaran lengkap
✅ Monitoring status lunas/belum
✅ Info KJP (jika penerima subsidi)
✅ Tampilan user-friendly & mudah dipahami

---

## 💳 SUPPORT KJP (KARTU JAKARTA PINTAR)

### Status KJP:
- **Tidak:** Bayar penuh (100%)
- **Penuh:** Subsidi 100% (bayar Rp 0)
- **Sebagian:** Subsidi 50% (bayar 50%)

### Fitur KJP:
✅ Tracking siswa penerima subsidi
✅ Otomatis adjust nominal bayar
✅ Laporan terpisah KJP vs non-KJP
✅ Badge KJP di dashboard siswa

---

## 🔄 ALUR SISTEM

```
1. Siswa bayar SPP di sekolah (cash/transfer)
   ↓
2. Petugas input data ke sistem web
   ↓
3. Siswa cek tagihan & history di web
   ↓
4. Transparan & akuntabel!
```

**Tidak ada notifikasi real-time** - Siswa cek manual di web kapan saja.

---

## 🎨 UI/UX MODERN

### Design System:
- **Theme:** Gradient Cyan (#00d4ff) → Purple (#7b2ff7)
- **Style:** Futuristik, clean, modern
- **Responsive:** Desktop & Mobile friendly
- **Animations:** Smooth transitions & hover effects

### Screenshot:
- Login modern dengan gradient background
- Dashboard admin futuristik
- Dashboard siswa dengan info cards yang jelas
- Tables modern dengan hover effects

---

## 🛠️ TEKNOLOGI

- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Framework CSS:** Bootstrap 4 + Custom Modern CSS
- **Icons:** FontAwesome 5
- **Server:** Apache (Laragon)

---

## 📁 STRUKTUR FILE

```
fatahillah/
├── admin/                      # Dashboard Admin/Petugas
│   ├── css/
│   │   └── modern-dashboard.css   # Theme futuristik
│   ├── index.php                  # Login admin
│   └── tampilan/
│
├── siswa/                      # Dashboard Siswa
│   ├── css/
│   │   └── modern-siswa.css       # Theme user-friendly
│   ├── index.php                  # Login siswa
│   └── history.php                # Tagihan & history
│
├── database/
│   └── spp_complete.sql           # Database lengkap + KJP
│
├── index.php                   # Login root
├── login_siswa.php             # Login siswa (root)
└── koneksi.php                 # Database connection
```

---

## 📊 DATABASE

### Tables:
1. **siswa** - Data siswa (+ status_kjp, nomor_kjp)
2. **kelas** - Data kelas
3. **spp** - Data SPP per tahun
4. **petugas** - Data admin/petugas/siswa (login)
5. **pembayaran** - Transaksi pembayaran (+ sumber_dana)

### Views:
- **view_rekap_kjp** - Rekap siswa per kelas by status KJP
- **view_subsidi_kjp** - Total subsidi KJP per bulan

---

## 🔐 LOGIN CREDENTIALS

| Role | Username/NISN | Password | URL |
|------|---------------|----------|-----|
| Admin | admin1 | admin | /admin/ |
| Petugas | petugas1 | petugas | /admin/ |
| Siswa Reguler | 2020112233 | 150805 | /siswa/ |
| Siswa KJP Penuh | 2020112234 | 201205 | /siswa/ |
| Siswa KJP Sebagian | 2020112235 | 100905 | /siswa/ |

*Password siswa = tanggal lahir format DDMMYY*

---

## 💰 ESTIMASI BIAYA HOSTING

| Item | Biaya/Bulan |
|------|-------------|
| Hosting Shared (Niagahoster) | Rp 15.000 |
| Domain .sch.id | Rp 2.500 |
| **TOTAL** | **Rp 17.500/bulan** |

**Sangat terjangkau untuk sekolah!**

---

## 📚 DOKUMENTASI LENGKAP

1. **[QUICK_REFERENCE.md](QUICK_REFERENCE.md)** - Quick reference untuk akses cepat
2. **[TESTING_GUIDE.md](TESTING_GUIDE.md)** - Panduan testing lengkap dengan checklist
3. **[IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md)** - Ringkasan implementasi fitur
4. **[CARA_IMPORT_DATABASE.md](CARA_IMPORT_DATABASE.md)** - Panduan import database
5. **[KONSEP_SISTEM_REVISI.md](KONSEP_SISTEM_REVISI.md)** - Konsep sistem lengkap
6. **[PANDUAN_SISTEM_BARU.md](PANDUAN_SISTEM_BARU.md)** - Panduan penggunaan detail

---

## 🎓 UNTUK SKRIPSI/TA

### Fokus:
- ✅ Transparansi pembayaran SPP
- ✅ Akuntabilitas keuangan sekolah
- ✅ Kemudahan akses informasi untuk siswa/orangtua
- ✅ Support program pemerintah (KJP)
- ✅ UI/UX yang user-friendly dan mudah dipahami

### Batasan:
- ❌ Tidak ada payment gateway (bayar di sekolah)
- ❌ Tidak ada notifikasi real-time (siswa cek manual)
- ❌ Tidak ada SMS/WhatsApp blast
- ❌ Tidak ada mobile app (web responsive)

---

## ✅ CHECKLIST FITUR

### Sudah Selesai:
- [x] Login admin/petugas/siswa
- [x] CRUD data master (SPP, Kelas, Siswa, Petugas)
- [x] **Auto-create student account** (input siswa → akun login otomatis)
- [x] **Auto-update password** (edit tanggal lahir → password update)
- [x] **Auto-delete account** (hapus siswa → akun login terhapus)
- [x] Input transaksi pembayaran
- [x] History pembayaran siswa dengan info cards
- [x] Laporan pembayaran dengan preview
- [x] Export laporan ke Excel format resmi
- [x] Support KJP (Penuh & Sebagian)
- [x] UI/UX modern & user-friendly
- [x] Responsive design
- [x] Dashboard futuristik

### Bisa Dikembangkan:
- [ ] Export laporan ke PDF
- [ ] Cetak bukti pembayaran
- [ ] Grafik statistik pembayaran
- [ ] Filter laporan by periode
- [ ] Backup database otomatis

---

## 🎯 TARGET PENGGUNA

- **Siswa:** ±80 siswa SMP Fatahillah
- **Petugas:** 2-3 petugas keuangan
- **Admin:** 1 admin sistem
- **Orangtua:** Bisa login dengan akun siswa

---

## 📞 SUPPORT

Jika ada pertanyaan atau masalah:
- Baca dokumentasi di folder root
- Cek file CARA_IMPORT_DATABASE.md
- Cek file PANDUAN_SISTEM_BARU.md

---

## 📝 LICENSE

Sistem ini dibuat untuk keperluan pendidikan (Skripsi/TA) dan dapat digunakan secara gratis untuk sekolah.

---

**Dibuat dengan ❤️ untuk SMP Fatahillah**

*Meningkatkan transparansi dan akuntabilitas pembayaran SPP melalui teknologi web modern.*
