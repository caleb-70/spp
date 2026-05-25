# 📁 Folder IMG - Image Assets

Folder ini digunakan untuk menyimpan semua file gambar/image yang digunakan dalam aplikasi SPP Monitoring.

---

## 📂 Struktur Folder

```
img/
├── logo-sekolah.png          ← Logo SMP Fatahillah (untuk sidebar)
├── avatar/                   ← Folder untuk foto profil user (jika ada)
├── .gitkeep                  ← File untuk keep folder di git
└── README.md                 ← File ini
```

---

## 🎯 File yang Harus Ada

### 1. **logo-sekolah.png**
- **Fungsi**: Logo sekolah yang ditampilkan di sidebar admin
- **Lokasi**: `img/logo-sekolah.png`
- **Ukuran**: 200x200px hingga 1024x1024px (square/persegi)
- **Format**: PNG (dengan background transparan) atau JPG
- **Max Size**: 500KB
- **Status**: ⚠️ **BELUM ADA** - Silakan upload logo sekolah

**Cara Upload:**
1. Siapkan file logo dengan nama `logo-sekolah.png`
2. Copy file ke folder ini: `C:/laragon/www/fatahillah/img/`
3. Refresh browser dengan `Ctrl+F5`
4. Logo akan muncul di sidebar admin

**Jika belum ada logo:**
- Sistem akan menampilkan placeholder "SF" (SMP Fatahillah)
- Placeholder berbentuk circle dengan gradient ungu

---

## 📋 Spesifikasi File Image

### Logo Sekolah:
```
Nama File    : logo-sekolah.png
Format       : PNG (recommended) atau JPG
Ukuran       : 512x512px (optimal)
Ratio        : 1:1 (square/persegi)
Background   : Transparan (PNG) atau putih
Max Size     : 500KB
Display Size : 60x60px (circle) di sidebar
```

### Avatar User (Optional):
```
Folder       : img/avatar/
Format       : PNG atau JPG
Ukuran       : 200x200px hingga 500x500px
Ratio        : 1:1 (square)
Naming       : [username].png atau [nisn].png
Max Size     : 200KB per file
```

---

## 🚀 Cara Upload File

### Via Windows Explorer (Laragon):
1. Buka folder: `C:\laragon\www\fatahillah\img\`
2. Copy file gambar ke folder ini
3. Rename sesuai kebutuhan (contoh: `logo-sekolah.png`)
4. Refresh browser: `Ctrl+F5`

### Via Laragon Menu:
1. Klik kanan icon Laragon di system tray
2. Pilih **"www"** → **"fatahillah"** → **"img"**
3. Copy file gambar ke folder yang terbuka
4. Refresh browser

### Via FTP (Hosting/Server):
1. Connect ke FTP server
2. Navigate ke: `/public_html/fatahillah/img/`
3. Upload file gambar
4. Set permission: **644** (rw-r--r--)
5. Refresh browser

---

## 🎨 Tips Optimasi Gambar

### Compress Image:
- **Online Tools**: 
  - TinyPNG (https://tinypng.com)
  - Compressor.io (https://compressor.io)
  - Squoosh (https://squoosh.app)
  
- **Desktop Tools**:
  - Photoshop: Save for Web
  - GIMP: Export with compression
  - ImageOptim (Mac)
  - FileOptimizer (Windows)

### Remove Background:
- **Online**: remove.bg (https://remove.bg)
- **Photoshop**: Magic Wand Tool + Delete
- **GIMP**: Select by Color + Delete
- **Canva**: Background Remover

### Resize Image:
- **Online**: 
  - ResizeImage.net
  - ILoveIMG (https://iloveimg.com)
  
- **Desktop**:
  - Photoshop: Image → Image Size
  - GIMP: Image → Scale Image
  - Paint.NET: Image → Resize

---

## 📝 Naming Convention

### Logo:
```
✅ logo-sekolah.png          (correct)
❌ Logo Sekolah.PNG          (wrong - ada spasi & uppercase)
❌ logo.png                  (wrong - tidak spesifik)
❌ logo_sekolah.jpg          (wrong - underscore)
```

### Avatar:
```
✅ admin1.png                (username)
✅ 1234567890.png            (NISN)
❌ Admin 1.png               (wrong - ada spasi)
❌ foto-admin.png            (wrong - tidak spesifik)
```

---

## 🔒 Security & Permission

### File Permission (Linux/Hosting):
```
Folder img/     : 755 (rwxr-xr-x)
File *.png      : 644 (rw-r--r--)
File *.jpg      : 644 (rw-r--r--)
```

### Security Tips:
- ✅ Hanya upload file image (PNG, JPG, GIF)
- ✅ Scan file dengan antivirus sebelum upload
- ✅ Jangan upload file executable (.exe, .php, .js)
- ✅ Batasi ukuran file maksimal 500KB
- ✅ Validasi file type di server-side

---

## 📊 Current Status

### Files:
- [ ] `logo-sekolah.png` - **BELUM ADA** (silakan upload)
- [x] `avatar/` - Folder sudah ada
- [x] `.gitkeep` - File marker untuk git
- [x] `README.md` - Dokumentasi ini

### Next Steps:
1. Upload logo sekolah (`logo-sekolah.png`)
2. Test tampilan di browser
3. Optimize ukuran file jika terlalu besar
4. Backup file logo di tempat lain

---

## 🐛 Troubleshooting

### File tidak muncul di browser?
1. Cek nama file (case-sensitive)
2. Cek lokasi file (harus di `img/`, bukan subfolder)
3. Clear browser cache: `Ctrl+F5`
4. Cek permission file (644)
5. Restart Laragon (jika perlu)

### File terlalu besar?
1. Compress dengan TinyPNG
2. Resize ke ukuran optimal (512x512px)
3. Convert ke format yang lebih efisien (PNG → JPG)
4. Reduce quality (80-90% masih bagus)

### Logo terpotong/blur?
1. Gunakan gambar square (1:1 ratio)
2. Minimal resolusi 512x512px
3. Format PNG dengan background transparan
4. Jangan stretch/distort gambar

---

## 📞 Support

Jika ada masalah atau pertanyaan:
1. Baca dokumentasi: `CARA_TAMBAH_LOGO.md`
2. Cek troubleshooting di atas
3. Contact developer/admin

---

**Folder siap digunakan! 📁✨**

Upload logo sekolah Anda sekarang untuk tampilan yang lebih profesional.
