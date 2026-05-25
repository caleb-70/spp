# 🎨 Cara Menambahkan Logo Sekolah

## 📋 Panduan Menambahkan Logo di Dashboard Admin

Logo sekolah akan ditampilkan di sidebar dashboard admin dengan desain yang modern dan profesional.

---

## 📁 Lokasi File Logo

### Path File:
```
img/logo-sekolah.png
```

### Format yang Didukung:
- ✅ PNG (Recommended - dengan background transparan)
- ✅ JPG/JPEG
- ⚠️ SVG (perlu adjustment kode)

---

## 📐 Spesifikasi Logo

### Ukuran Rekomendasi:
- **Minimal**: 200x200 px
- **Optimal**: 512x512 px atau 1024x1024 px
- **Maksimal**: 2048x2048 px

### Format:
- **Bentuk**: Persegi (1:1 ratio)
- **Background**: Transparan (PNG) atau putih
- **Resolusi**: 72-300 DPI

### Ukuran File:
- **Maksimal**: 500 KB
- **Rekomendasi**: 100-200 KB

---

## 🔧 Cara Menambahkan Logo

### Metode 1: Upload Manual

1. **Siapkan file logo** dengan nama `logo-sekolah.png`
2. **Copy file** ke folder `img/`
3. **Refresh browser** (Ctrl+F5)
4. Logo akan otomatis muncul di sidebar dashboard

### Metode 2: Via FTP/File Manager

1. Login ke hosting/server
2. Navigasi ke folder `img/`
3. Upload file `logo-sekolah.png`
4. Set permission 644 (rw-r--r--)
5. Refresh browser

### Metode 3: Via Laragon (Local)

1. Buka folder project: `C:/laragon/www/fatahillah/img/`
2. Copy file `logo-sekolah.png` ke folder tersebut
3. Refresh browser (Ctrl+F5)

---

## 🎨 Tampilan Logo

### Di Sidebar Dashboard:
```
┌─────────────────────┐
│                     │
│    ┌─────────┐      │
│    │         │      │  ← Logo (80x80px, bulat)
│    │  LOGO   │      │
│    │         │      │
│    └─────────┘      │
│                     │
│  SMP FATAHILLAH     │  ← Nama Sekolah
│  NPSN: 20106954     │  ← NPSN
│                     │
└─────────────────────┘
```

### Styling:
- Logo berbentuk **lingkaran** (border-radius: 50%)
- Background **putih** dengan shadow
- Ukuran tampilan: **80x80 px**
- Posisi: **Center** di sidebar

---

## 🔄 Placeholder Logo

### Jika Logo Belum Ada:
Sistem akan menampilkan **placeholder** dengan inisial "SF" (SMP Fatahillah):

```
┌─────────┐
│         │
│   SF    │  ← Placeholder dengan gradient
│         │
└─────────┘
```

### Warna Placeholder:
- Background: Gradient ungu-biru (#667eea → #764ba2)
- Text: Putih, bold, 36px
- Bentuk: Lingkaran

---

## 🎯 Tips Desain Logo

### Logo yang Baik:
- ✅ Simple dan mudah dikenali
- ✅ Kontras yang jelas
- ✅ Tidak terlalu detail (akan diperkecil)
- ✅ Background transparan (PNG)
- ✅ Warna yang konsisten dengan brand

### Hindari:
- ❌ Logo terlalu kompleks
- ❌ Text terlalu kecil
- ❌ Warna terlalu banyak
- ❌ Resolusi rendah/blur
- ❌ File size terlalu besar

---

## 🛠️ Edit Logo (Jika Perlu)

### Mengubah Ukuran Tampilan:

Edit file `admin/dashboard.php`, cari bagian:
```css
.sidebar-logo {
    width: 80px;   /* Ubah ukuran di sini */
    height: 80px;  /* Ubah ukuran di sini */
    ...
}
```

### Mengubah Bentuk (Kotak/Bulat):

```css
.sidebar-logo {
    border-radius: 50%;  /* 50% = bulat, 0% = kotak */
    ...
}
```

### Mengubah Nama File Logo:

Edit file `admin/dashboard.php`, cari bagian:
```php
<?php if(file_exists('../img/logo-sekolah.png')): ?>
    <img src="../img/logo-sekolah.png" alt="Logo SMP Fatahillah">
```

Ganti `logo-sekolah.png` dengan nama file logo Anda.

---

## 📱 Responsive Design

Logo akan otomatis menyesuaikan di berbagai ukuran layar:
- **Desktop**: 80x80 px
- **Tablet**: 80x80 px
- **Mobile**: 80x80 px (sidebar collapse)

---

## 🐛 Troubleshooting

### Logo Tidak Muncul?

1. **Cek nama file**: Harus `logo-sekolah.png` (case-sensitive)
2. **Cek lokasi**: Harus di folder `img/`
3. **Cek permission**: Set 644 (rw-r--r--)
4. **Clear cache**: Ctrl+F5 atau Ctrl+Shift+R
5. **Cek path**: Pastikan path `../img/logo-sekolah.png` benar

### Logo Terpotong/Blur?

1. **Gunakan resolusi lebih tinggi** (minimal 512x512 px)
2. **Pastikan ratio 1:1** (persegi)
3. **Gunakan format PNG** dengan background transparan
4. **Compress file** jika terlalu besar (gunakan TinyPNG)

### Logo Terlalu Besar/Kecil?

Edit ukuran di CSS:
```css
.sidebar-logo {
    width: 100px;  /* Sesuaikan */
    height: 100px; /* Sesuaikan */
}
```

---

## 📝 Contoh Logo

### Format PNG dengan Background Transparan:
```
logo-sekolah.png
- Ukuran: 512x512 px
- Format: PNG-24
- Background: Transparan
- File size: ~150 KB
```

### Cara Membuat Logo Transparan:

1. **Photoshop**: Save as PNG-24, centang "Transparency"
2. **GIMP**: Export as PNG, centang "Save background color"
3. **Online**: Gunakan remove.bg untuk remove background
4. **Canva**: Download as PNG dengan background transparan

---

## ✅ Checklist

Sebelum upload logo, pastikan:
- [ ] File bernama `logo-sekolah.png`
- [ ] Ukuran minimal 512x512 px
- [ ] Format PNG dengan background transparan
- [ ] File size < 500 KB
- [ ] Ratio 1:1 (persegi)
- [ ] Resolusi cukup tinggi (tidak blur)
- [ ] Sudah di-compress (jika perlu)

---

## 🎨 Alternatif: Gunakan Logo Teks

Jika tidak ada logo gambar, placeholder "SF" sudah cukup bagus dan profesional. Anda bisa:

1. **Ubah inisial**: Edit "SF" menjadi inisial lain
2. **Ubah warna**: Edit gradient background
3. **Ubah font**: Edit font-size dan font-weight

Edit di `admin/dashboard.php`:
```html
<div class="sidebar-logo-placeholder">SF</div>
```

Ganti "SF" dengan inisial yang diinginkan.

---

**Logo sekolah siap ditambahkan! 🎨✨**

Jika ada pertanyaan atau butuh bantuan, silakan hubungi developer.
