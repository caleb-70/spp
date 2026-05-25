# Sistem Notifikasi Modal Universal

Sistem SPP sekarang menggunakan **Modal Popup** untuk semua notifikasi (sukses, error, warning, info), menggantikan `alert()` JavaScript yang lama.

---

## Fitur Notifikasi Modal

### 1. **4 Tipe Notifikasi**

| Tipe | Warna | Icon | Kegunaan |
|------|-------|------|----------|
| **Success** | Hijau (gradient) | ✓ Check Circle | Operasi berhasil |
| **Error** | Merah (gradient) | ✗ Times Circle | Operasi gagal |
| **Warning** | Orange (gradient) | ⚠ Exclamation Triangle | Peringatan |
| **Info** | Biru (gradient) | ℹ Info Circle | Informasi umum |

### 2. **Komponen Modal**
- **Header**: Gradient sesuai tipe dengan icon
- **Body**: Icon besar + pesan utama + detail
- **Footer**: Tombol OK dengan warna sesuai tipe
- **Auto Redirect**: Otomatis redirect setelah close modal

### 3. **Animasi**
- Fade in/out smooth
- Icon scale animation
- Modal centered di tengah layar

---

## Cara Penggunaan

### A. Setup (Sekali Saja)

#### 1. Include Helper di File Proses
```php
<?php
session_start();
include 'koneksi.php';
include 'includes/notification_helper.php';
```

#### 2. Include Modal di Halaman Tampilan
```php
<?php include('includes/notification_modal.php'); ?>
<?php include('admin/includes/footer.php'); ?>
```

### B. Set Notifikasi di File Proses

#### Cara 1: Fungsi Lengkap
```php
setNotification(
    'success',                    // Tipe: success, error, warning, info
    'Berhasil!',                  // Judul
    'Data berhasil disimpan',     // Pesan utama
    'Detail tambahan di sini',    // Detail (opsional)
    'halaman_tujuan.php'          // Redirect URL (opsional)
);
```

#### Cara 2: Shortcut Functions
```php
// Success
notifySuccess('Data berhasil disimpan', 'Detail...', 'siswa.php');

// Error
notifyError('Gagal menyimpan data', 'Error: ...', 'siswa.php');

// Warning
notifyWarning('Data sudah ada', 'NISN duplikat', 'tambah_siswa.php');

// Info
notifyInfo('Proses sedang berjalan', 'Mohon tunggu...', null);
```

#### Cara 3: Redirect Setelah Set
```php
notifySuccess('Data berhasil dihapus!', $detail, 'siswa.php');
header('Location: siswa.php');
exit();
```

---

## Contoh Implementasi

### 1. Hapus Data Siswa
```php
<?php
session_start();
include 'koneksi.php';
include 'includes/notification_helper.php';

$id = mysqli_real_escape_string($koneksi, $_GET["id"]);

// Ambil data sebelum dihapus
$query = "SELECT * FROM siswa WHERE nisn='$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

// Hapus data
$query_hapus = "DELETE FROM siswa WHERE nisn='$id'";
$hasil = mysqli_query($koneksi, $query_hapus);

if($hasil) {
    $detail = "NISN: {$data['nisn']}\n" .
              "Nama: {$data['nama']}\n" .
              "Kelas: {$data['nama_kelas']}";
    
    notifySuccess('Data Siswa Berhasil Dihapus!', $detail, 'siswa.php');
} else {
    notifyError('Gagal Menghapus!', mysqli_error($koneksi), 'siswa.php');
}

header('Location: siswa.php');
exit();
?>
```

### 2. Tambah Data
```php
if($hasil_insert) {
    notifySuccess(
        'Data Berhasil Ditambahkan!',
        "NISN: $nisn\nNama: $nama",
        'siswa.php'
    );
} else {
    notifyError(
        'Gagal Menambahkan Data!',
        mysqli_error($koneksi),
        'tambah_siswa.php'
    );
}
header('Location: siswa.php');
exit();
```

### 3. Edit Data
```php
if($hasil_update) {
    notifySuccess(
        'Data Berhasil Diupdate!',
        "Perubahan telah disimpan",
        'siswa.php'
    );
} else {
    notifyError(
        'Gagal Mengupdate Data!',
        mysqli_error($koneksi),
        'edit_siswa.php?id=' . $id
    );
}
header('Location: siswa.php');
exit();
```

### 4. Validasi
```php
// Cek duplikat NISN
$query_cek = "SELECT * FROM siswa WHERE nisn='$nisn'";
$result_cek = mysqli_query($koneksi, $query_cek);

if(mysqli_num_rows($result_cek) > 0) {
    notifyWarning(
        'NISN Sudah Terdaftar!',
        "NISN $nisn sudah digunakan oleh siswa lain",
        'tambah_siswa.php'
    );
    header('Location: tambah_siswa.php');
    exit();
}
```

---

## File yang Sudah Diupdate

### ✅ Komponen Sistem:
1. **includes/notification_modal.php** - Modal component
2. **includes/notification_helper.php** - Helper functions

### ✅ File Proses:
1. **proses_hapuspembayaran.php** - Hapus pembayaran
2. **proses_hapussiswa.php** - Hapus siswa

### ✅ Halaman Tampilan:
1. **konfirmasi_petugas.php** - Include modal
2. **siswa.php** - Include modal

### 🔄 Perlu Diupdate:
- proses_hapuskelas.php
- proses_hapuspetugas.php
- proses_hapusspp.php
- proses_tambahsiswa.php
- proses_editsiswa.php
- proses_transaksi.php
- Dan file proses lainnya...

---

## Struktur Modal

```html
<div class="modal fade" id="notificationModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Header dengan gradient -->
            <div class="modal-header" style="background: gradient...">
                <h5><i class="fas fa-check-circle"></i> Berhasil</h5>
            </div>
            
            <!-- Body dengan icon besar -->
            <div class="modal-body">
                <div style="font-size: 60px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h4>Data Berhasil Disimpan!</h4>
                <p>Detail tambahan...</p>
            </div>
            
            <!-- Footer dengan tombol -->
            <div class="modal-footer">
                <button class="btn btn-success">OK</button>
            </div>
        </div>
    </div>
</div>
```

---

## JavaScript API

### Tampilkan Modal Secara Manual
```javascript
// Dari JavaScript
showNotification(
    'success',                    // type
    'Berhasil!',                  // title
    'Operasi berhasil',           // message
    'Detail tambahan',            // detail
    'redirect.php'                // redirectUrl (optional)
);
```

### Contoh Penggunaan
```javascript
// Success
showNotification('success', 'Berhasil!', 'Data tersimpan', '', 'siswa.php');

// Error
showNotification('error', 'Gagal!', 'Terjadi kesalahan', 'Error: ...', null);

// Warning
showNotification('warning', 'Peringatan!', 'Data duplikat', '', null);

// Info
showNotification('info', 'Informasi', 'Proses berjalan', '', null);
```

---

## Keuntungan Modal vs Alert()

| Fitur | `alert()` Lama | Modal Baru |
|-------|----------------|------------|
| **Tampilan** | Browser default (jelek) | Custom design (modern) |
| **Warna** | Tidak ada | Gradient sesuai tipe |
| **Icon** | Tidak ada | Icon besar dengan animasi |
| **Detail** | Text biasa | Formatted dengan line break |
| **Responsif** | Tidak | Ya, mobile-friendly |
| **Customizable** | Tidak | Bisa diubah sesuai kebutuhan |
| **UX** | Mengganggu | Smooth dan elegant |
| **Animasi** | Tidak ada | Fade + scale animation |

---

## Troubleshooting

### Modal tidak muncul?
1. Cek apakah `includes/notification_modal.php` sudah di-include
2. Pastikan jQuery dan Bootstrap JS sudah di-load
3. Cek console browser untuk error JavaScript
4. Pastikan session sudah di-start

### Redirect tidak jalan?
1. Pastikan parameter redirect sudah diisi
2. Cek apakah `header('Location: ...')` sudah dipanggil setelah `setNotification()`
3. Pastikan ada `exit()` setelah `header()`

### Detail tidak muncul dengan line break?
- Gunakan `\n` untuk line break di PHP
- Contoh: `"Baris 1\nBaris 2\nBaris 3"`

### Session notification tidak hilang?
- Modal otomatis unset session setelah ditampilkan
- Jika masih ada, cek apakah `notification_modal.php` sudah di-include

---

## Contoh Tampilan

### Success Modal
```
┌─────────────────────────────────────────┐
│ ✓ Berhasil!                      [X]    │ ← Gradient hijau
├─────────────────────────────────────────┤
│                                         │
│            ✓                            │ ← Icon besar
│         (60px)                          │
│                                         │
│   Data Siswa Berhasil Dihapus!         │ ← Pesan utama
│                                         │
│   NISN: 2020112235                     │ ← Detail
│   Nama: Ahmad Fauzi                    │
│   Kelas: VII A                         │
│                                         │
├─────────────────────────────────────────┤
│                [OK]                     │ ← Tombol hijau
└─────────────────────────────────────────┘
```

### Error Modal
```
┌─────────────────────────────────────────┐
│ ✗ Gagal!                         [X]    │ ← Gradient merah
├─────────────────────────────────────────┤
│                                         │
│            ✗                            │ ← Icon besar
│         (60px)                          │
│                                         │
│   Gagal Menghapus Data!                │ ← Pesan utama
│                                         │
│   Terjadi kesalahan:                   │ ← Detail
│   Foreign key constraint failed        │
│                                         │
├─────────────────────────────────────────┤
│                [OK]                     │ ← Tombol merah
└─────────────────────────────────────────┘
```

---

**Selamat! Sistem notifikasi sekarang lebih modern dan user-friendly! 🎉**
