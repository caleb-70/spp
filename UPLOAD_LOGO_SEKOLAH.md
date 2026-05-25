# 🎨 Upload Logo Sekolah - Quick Guide

## 📍 Lokasi Upload

Upload logo ke folder:
```
C:\laragon\www\fatahillah\img\
```

Nama file harus:
```
logo-sekolah.png
```

---

## ⚡ Quick Steps

### 1️⃣ Siapkan Logo
- Format: PNG atau JPG
- Ukuran: 300x300px hingga 1024x1024px (square)
- Max size: 500KB
- Background: Transparan (PNG) atau putih

### 2️⃣ Upload
**Via Windows Explorer:**
1. Buka folder: `C:\laragon\www\fatahillah\img\`
2. Copy file logo Anda
3. Rename menjadi: `logo-sekolah.png`

**Via Laragon:**
1. Klik kanan icon Laragon
2. Pilih **www** → **fatahillah** → **img**
3. Copy file logo
4. Rename menjadi: `logo-sekolah.png`

### 3️⃣ Test
1. Buka browser: `http://localhost/fatahillah/`
2. Login sebagai admin
3. Lihat sidebar - logo harus muncul
4. Jika belum muncul: `Ctrl+F5` (clear cache)

---

## ✅ Checklist

Sebelum upload:
- [ ] File format PNG atau JPG
- [ ] Ukuran gambar square (contoh: 512x512px)
- [ ] File size < 500KB
- [ ] Nama file: `logo-sekolah.png` (lowercase, no space)
- [ ] Lokasi: folder `img/` (bukan subfolder)

---

## 🎯 Hasil

Logo akan muncul di:
- ✅ Sidebar admin (semua halaman)
- ✅ Ukuran: 60px x 60px (circle)
- ✅ Posisi: Di atas nama "SMP FATAHILLAH"

**Tampilan:**
```
┌─────────────────┐
│   ┌─────────┐   │
│   │  LOGO   │   │  ← Logo sekolah (60px circle)
│   └─────────┘   │
│                 │
│ SMP FATAHILLAH  │
│ NPSN: 20106954  │
└─────────────────┘
```

---

## 🔧 Troubleshooting

**Logo tidak muncul?**
1. Cek nama: harus `logo-sekolah.png` (lowercase)
2. Cek lokasi: `C:\laragon\www\fatahillah\img\logo-sekolah.png`
3. Clear cache: `Ctrl+F5`
4. Test akses: `http://localhost/fatahillah/img/logo-sekolah.png`

**Logo blur/terpotong?**
1. Gunakan gambar square (512x512px)
2. Format PNG dengan background transparan
3. Minimal resolusi 300x300px

---

## 📁 Folder Structure

```
fatahillah/
├── img/                          ← Upload di sini
│   ├── logo-sekolah.png         ← File logo (UPLOAD INI)
│   ├── avatar/                   ← Folder avatar user
│   └── README.md                 ← Dokumentasi folder
├── admin/
├── siswa/
└── ...
```

---

## 💡 Tips

✅ **Compress logo** dengan TinyPNG jika file > 500KB
✅ **Backup logo** di tempat lain sebagai cadangan
✅ **Format PNG** lebih bagus (background transparan)
✅ **Square image** untuk hasil terbaik (512x512px)

---

**Siap upload logo! 🚀**

Folder `img/` sudah dibuat dan siap digunakan.
