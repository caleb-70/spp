# 🏫 Data Sekolah - SMP Fatahillah

## 📋 Identitas Sekolah

### Informasi Dasar
- **Nama Sekolah**: SMP FATAHILLAH
- **NPSN**: 20106954
- **Status**: Swasta
- **Bentuk Pendidikan**: SMP
- **Jenjang**: DIKDAS (Pendidikan Dasar)

---

## 📍 Alamat Lengkap

### Alamat Resmi
```
Jl. Ciputat Raya No. 5
Pondok Pinang
Kec. Kebayoran Lama
Kota Adm. Jakarta Selatan
Prov. D.K.I. Jakarta
```

### Format Kop Surat
```
SMP FATAHILLAH
NPSN: 20106954
Jl. Ciputat Raya No. 5, Pondok Pinang
Kec. Kebayoran Lama, Kota Adm. Jakarta Selatan
```

---

## 📞 Kontak

- **Telepon**: (021) 7650979
- **Email**: smpfatahillahkebylama@yahoo.co.id
- **Fax**: - (tidak ada)
- **Website**: - (tidak ada)

---

## 📄 Penggunaan Data di Aplikasi

### 1. Laporan Cetak (`laporan.php`)
Data sekolah ditampilkan di kop surat:
- Nama sekolah
- NPSN
- Alamat lengkap
- Kontak (telepon & email)

### 2. Export Excel (`ekspor.php`)
Data sekolah ditampilkan di header Excel:
- Sama seperti laporan cetak
- Format disesuaikan untuk Excel

### 3. Sidebar Admin (`admin/includes/sidebar.php`)
Informasi singkat di footer sidebar:
- Nama sekolah
- NPSN

### 4. Dashboard Admin (`admin/dashboard.php`)
Informasi singkat di sidebar:
- Nama sekolah
- NPSN

---

## 🔧 File Konfigurasi

### `config_sekolah.php`
File ini berisi konstanta PHP untuk data sekolah yang bisa digunakan di seluruh aplikasi:

```php
// Contoh penggunaan
include('config_sekolah.php');

// Ambil data kop surat
$kop = getKopSurat();
echo $kop['nama']; // SMP FATAHILLAH
echo $kop['npsn']; // NPSN: 20106954

// Ambil info sekolah
$info = getInfoSekolah();
echo $info['nama']; // SMP FATAHILLAH
echo $info['status']; // Swasta
```

---

## 📝 Catatan Penting

### Tanda Tangan Laporan
Nama dan NIP Kepala Sekolah **sengaja dikosongkan** dengan format:
```
(...........................) 
NIP. ................................
```

**Alasan**: 
- Data kepala sekolah bisa berubah
- Lebih fleksibel untuk diisi manual saat print
- Menghindari data yang tidak valid

### Update Data
Jika ada perubahan data sekolah (alamat, telepon, dll), update di:
1. ✅ `config_sekolah.php` (file konfigurasi)
2. ✅ `laporan.php` (kop surat laporan)
3. ✅ `ekspor.php` (kop surat export)
4. ✅ `admin/includes/sidebar.php` (sidebar admin)
5. ✅ `admin/dashboard.php` (dashboard admin)

---

## ✅ Status Update

### File yang Sudah Diupdate:
- ✅ `laporan.php` - Kop surat dengan data resmi
- ✅ `ekspor.php` - Kop surat export Excel
- ✅ `admin/includes/sidebar.php` - Footer sidebar
- ✅ `admin/dashboard.php` - Sidebar dashboard
- ✅ `config_sekolah.php` - File konfigurasi (BARU)
- ✅ `DATA_SEKOLAH.md` - Dokumentasi (BARU)

### Data yang Digunakan:
- ✅ Nama sekolah resmi
- ✅ NPSN resmi
- ✅ Alamat lengkap sesuai Dapodik
- ✅ Kontak resmi (telepon & email)
- ✅ Status sekolah (Swasta)
- ✅ Jenjang pendidikan (DIKDAS)

---

## 🎯 Standar Nasional Indonesia (SNI)

Data sekolah yang ditampilkan sudah sesuai dengan:
- ✅ Format alamat standar Indonesia
- ✅ NPSN (Nomor Pokok Sekolah Nasional)
- ✅ Struktur administratif (Kelurahan, Kecamatan, Kota, Provinsi)
- ✅ Kontak resmi sekolah
- ✅ Status dan jenjang pendidikan

---

## 📊 Contoh Tampilan

### Kop Surat Laporan:
```
═══════════════════════════════════════════════════════
              SMP FATAHILLAH
              NPSN: 20106954
    Jl. Ciputat Raya No. 5, Pondok Pinang
  Kec. Kebayoran Lama, Kota Adm. Jakarta Selatan
  Telp: (021) 7650979 | Email: smpfatahillahkebylama@yahoo.co.id
═══════════════════════════════════════════════════════
```

### Footer Sidebar:
```
SMP Fatahillah
NPSN: 20106954
```

---

**Data sekolah sudah diupdate sesuai dengan data resmi Dapodik! ✅**
