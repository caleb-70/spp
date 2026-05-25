# JURNAL KERJA PRAKTEK
## Sistem Informasi Pembayaran SPP - SMP Fatahillah

---

### Identitas Mahasiswa
- **Nama**: [Nama Lengkap]
- **NIM**: [Nomor Induk Mahasiswa]
- **Program Studi**: [Nama Program Studi]
- **Universitas**: [Nama Universitas]
- **Periode KP**: [Tanggal Mulai] s/d [Tanggal Selesai]
- **Tempat KP**: SMP Fatahillah, Jakarta Selatan
- **Pembimbing Lapangan**: [Nama Pembimbing]
- **Pembimbing Akademik**: [Nama Dosen Pembimbing]

---

## MINGGU 1

### Hari 1 - [Tanggal]
**Kegiatan:**
- Perkenalan dengan staff sekolah dan pembimbing lapangan
- Observasi sistem pembayaran SPP yang sedang berjalan
- Identifikasi masalah dalam sistem manual pembayaran SPP
- Wawancara dengan petugas tata usaha tentang proses pembayaran

**Hasil:**
- Memahami alur proses pembayaran SPP secara manual
- Mengidentifikasi kebutuhan sistem: pencatatan pembayaran, laporan, history siswa
- Mendapatkan data struktur organisasi dan jumlah siswa

**Kendala:**
- Tidak ada kendala

---

### Hari 2 - [Tanggal]
**Kegiatan:**
- Analisis kebutuhan sistem (functional & non-functional requirements)
- Pengumpulan data siswa, kelas, dan nominal SPP
- Diskusi dengan pembimbing tentang fitur yang dibutuhkan
- Membuat use case diagram

**Hasil:**
- Dokumen analisis kebutuhan sistem
- Use case diagram untuk admin, petugas, dan siswa
- Daftar fitur prioritas: CRUD siswa, transaksi pembayaran, laporan

**Kendala:**
- Tidak ada kendala

---

### Hari 3 - [Tanggal]
**Kegiatan:**
- Perancangan database (ERD - Entity Relationship Diagram)
- Identifikasi tabel: siswa, kelas, spp, petugas, pembayaran
- Menentukan relasi antar tabel
- Membuat struktur database di MySQL

**Hasil:**
- ERD sistem pembayaran SPP
- Database schema dengan 5 tabel utama
- Dokumentasi struktur database

**Kendala:**
- Tidak ada kendala

---

### Hari 4 - [Tanggal]
**Kegiatan:**
- Setup environment development (XAMPP, PHP, MySQL)
- Membuat struktur folder project
- Konfigurasi koneksi database
- Membuat file koneksi.php

**Hasil:**
- Environment development siap digunakan
- Struktur folder project terorganisir
- Koneksi database berhasil

**Kendala:**
- Tidak ada kendala

---

### Hari 5 - [Tanggal]
**Kegiatan:**
- Implementasi sistem login untuk admin dan petugas
- Membuat halaman login dengan validasi
- Implementasi session management
- Testing login functionality

**Hasil:**
- Halaman login admin/petugas berfungsi
- Session management untuk keamanan
- Redirect berdasarkan level user

**Kendala:**
- Tidak ada kendala

---

## MINGGU 2

### Hari 6 - [Tanggal]
**Kegiatan:**
- Membuat halaman dashboard admin
- Implementasi statistik: total siswa, kelas, transaksi, pembayaran
- Desain UI/UX dashboard dengan Bootstrap
- Membuat menu navigasi sidebar

**Hasil:**
- Dashboard admin dengan statistik real-time
- Sidebar navigasi dengan menu lengkap
- UI modern dan responsive

**Kendala:**
- Tidak ada kendala

---

### Hari 7 - [Tanggal]
**Kegiatan:**
- Implementasi CRUD Data SPP (Create, Read, Update, Delete)
- Membuat form tambah/edit SPP
- Validasi input data SPP
- Testing CRUD SPP

**Hasil:**
- Fitur kelola data SPP lengkap
- Validasi input berfungsi dengan baik
- Data SPP tersimpan di database

**Kendala:**
- Tidak ada kendala

---

### Hari 8 - [Tanggal]
**Kegiatan:**
- Implementasi CRUD Data Kelas
- Membuat form tambah/edit kelas
- Validasi input data kelas
- Testing CRUD Kelas

**Hasil:**
- Fitur kelola data kelas lengkap
- Relasi kelas dengan siswa berfungsi
- Data kelas tersimpan di database

**Kendala:**
- Tidak ada kendala

---

### Hari 9 - [Tanggal]
**Kegiatan:**
- Implementasi CRUD Data Siswa
- Membuat form tambah/edit siswa dengan foto
- Upload dan validasi foto siswa
- Relasi siswa dengan kelas dan SPP

**Hasil:**
- Fitur kelola data siswa lengkap
- Upload foto siswa berfungsi
- Relasi antar tabel berfungsi dengan baik

**Kendala:**
- Tidak ada kendala

---

### Hari 10 - [Tanggal]
**Kegiatan:**
- Implementasi CRUD Data Petugas
- Membuat form tambah/edit petugas
- Enkripsi password dengan MD5
- Testing CRUD Petugas

**Hasil:**
- Fitur kelola data petugas lengkap
- Password terenkripsi dengan aman
- Level akses (admin/petugas) berfungsi

**Kendala:**
- Tidak ada kendala

---

## MINGGU 3

### Hari 11 - [Tanggal]
**Kegiatan:**
- Implementasi fitur transaksi pembayaran SPP
- Membuat form input pembayaran
- Auto-fill nominal SPP berdasarkan siswa
- Validasi duplikasi pembayaran

**Hasil:**
- Fitur transaksi pembayaran berfungsi
- Validasi mencegah pembayaran duplikat
- Data pembayaran tersimpan dengan lengkap

**Kendala:**
- Tidak ada kendala

---

### Hari 12 - [Tanggal]
**Kegiatan:**
- Implementasi validasi bulan pembayaran
- Tanggal bayar harus sesuai dengan bulan dibayar
- Validasi frontend (JavaScript) dan backend (PHP)
- Testing validasi pembayaran

**Hasil:**
- Validasi bulan pembayaran berfungsi
- Mencegah kesalahan input tanggal
- Alert error yang informatif

**Kendala:**
- Tidak ada kendala

---

### Hari 13 - [Tanggal]
**Kegiatan:**
- Implementasi halaman konfirmasi pembayaran
- Menampilkan history pembayaran 100 terakhir
- Fitur hapus pembayaran untuk admin
- Menampilkan waktu input pembayaran

**Hasil:**
- Halaman konfirmasi pembayaran lengkap
- History pembayaran terurut berdasarkan waktu input
- Admin dapat menghapus data pembayaran salah

**Kendala:**
- Tidak ada kendala

---

### Hari 14 - [Tanggal]
**Kegiatan:**
- Implementasi fitur laporan pembayaran SPP
- Filter laporan berdasarkan rentang tanggal
- Grouping laporan per kelas
- Subtotal per kelas dan grand total

**Hasil:**
- Laporan pembayaran dengan filter tanggal
- Laporan terstruktur per kelas
- Perhitungan subtotal dan total otomatis

**Kendala:**
- Tidak ada kendala

---

### Hari 15 - [Tanggal]
**Kegiatan:**
- Implementasi export laporan ke Excel
- Format laporan sesuai standar sekolah
- Kop surat dan tanda tangan
- Testing export Excel

**Hasil:**
- Export laporan ke Excel berfungsi
- Format laporan profesional
- File Excel dapat dibuka dengan baik

**Kendala:**
- Tidak ada kendala

---

## MINGGU 4

### Hari 16 - [Tanggal]
**Kegiatan:**
- Implementasi fitur print laporan
- CSS khusus untuk print
- Hide elemen yang tidak perlu saat print
- Testing print laporan

**Hasil:**
- Fitur print laporan berfungsi
- Tampilan print bersih dan profesional
- Pagination otomatis untuk laporan panjang

**Kendala:**
- Tidak ada kendala

---

### Hari 17 - [Tanggal]
**Kegiatan:**
- Implementasi sistem login siswa
- Dashboard siswa dengan informasi pembayaran
- History pembayaran siswa
- Status pembayaran per bulan

**Hasil:**
- Sistem login siswa berfungsi
- Dashboard siswa informatif
- Siswa dapat melihat history pembayaran sendiri

**Kendala:**
- Tidak ada kendala

---

### Hari 18 - [Tanggal]
**Kegiatan:**
- Implementasi dark mode
- Toggle dark/light mode dengan localStorage
- Styling dark mode untuk semua halaman
- Testing dark mode

**Hasil:**
- Dark mode berfungsi di semua halaman
- Preferensi dark mode tersimpan
- Transisi smooth antara mode

**Kendala:**
- Tidak ada kendala

---

### Hari 19 - [Tanggal]
**Kegiatan:**
- Implementasi responsive design
- Mobile-friendly sidebar
- Responsive table dan form
- Testing di berbagai ukuran layar

**Hasil:**
- Website responsive di semua device
- Mobile menu berfungsi dengan baik
- Table scrollable di mobile

**Kendala:**
- Tidak ada kendala

---

### Hari 20 - [Tanggal]
**Kegiatan:**
- Testing keseluruhan sistem
- Bug fixing
- Optimasi query database
- Performance testing

**Hasil:**
- Semua fitur berfungsi dengan baik
- Bug yang ditemukan sudah diperbaiki
- Query database optimal

**Kendala:**
- Tidak ada kendala

---

## MINGGU 5

### Hari 21 - [Tanggal]
**Kegiatan:**
- User Acceptance Testing (UAT) dengan petugas TU
- Demonstrasi sistem kepada pembimbing lapangan
- Pengumpulan feedback dari user
- Perbaikan berdasarkan feedback

**Hasil:**
- UAT berjalan lancar
- Feedback positif dari user
- Beberapa perbaikan minor dilakukan

**Kendala:**
- Tidak ada kendala

---

### Hari 22 - [Tanggal]
**Kegiatan:**
- Migrasi data siswa dari sistem lama
- Import data pembayaran historis
- Verifikasi data hasil migrasi
- Backup database

**Hasil:**
- Data siswa berhasil dimigrasikan
- Data pembayaran historis tersimpan
- Backup database tersedia

**Kendala:**
- Tidak ada kendala

---

### Hari 23 - [Tanggal]
**Kegiatan:**
- Pelatihan penggunaan sistem untuk petugas TU
- Membuat user manual
- Dokumentasi sistem
- Q&A session dengan user

**Hasil:**
- Petugas TU dapat menggunakan sistem
- User manual lengkap tersedia
- Dokumentasi sistem selesai

**Kendala:**
- Tidak ada kendala

---

### Hari 24 - [Tanggal]
**Kegiatan:**
- Go-live sistem pembayaran SPP
- Monitoring penggunaan sistem
- Standby untuk troubleshooting
- Evaluasi hari pertama implementasi

**Hasil:**
- Sistem berjalan dengan lancar
- User dapat menggunakan sistem dengan baik
- Tidak ada masalah teknis

**Kendala:**
- Tidak ada kendala

---

### Hari 25 - [Tanggal]
**Kegiatan:**
- Monitoring sistem hari kedua
- Perbaikan minor berdasarkan penggunaan
- Dokumentasi akhir
- Persiapan laporan KP

**Hasil:**
- Sistem stabil dan berjalan lancar
- Dokumentasi lengkap
- Draft laporan KP selesai

**Kendala:**
- Tidak ada kendala

---

## KESIMPULAN KERJA PRAKTEK

### Pencapaian:
1. ✅ Berhasil mengembangkan Sistem Informasi Pembayaran SPP berbasis web
2. ✅ Sistem dapat mengelola data siswa, kelas, SPP, dan petugas
3. ✅ Fitur transaksi pembayaran dengan validasi lengkap
4. ✅ Laporan pembayaran dengan filter dan export Excel
5. ✅ Dashboard untuk admin, petugas, dan siswa
6. ✅ Sistem responsive dan user-friendly
7. ✅ Dark mode untuk kenyamanan user
8. ✅ Sistem berhasil diimplementasikan dan digunakan oleh sekolah

### Manfaat untuk Sekolah:
1. Proses pembayaran SPP lebih cepat dan akurat
2. Pencatatan pembayaran terdigitalisasi dan aman
3. Laporan pembayaran dapat diakses kapan saja
4. Siswa dapat mengecek history pembayaran sendiri
5. Mengurangi kesalahan pencatatan manual
6. Data pembayaran tersimpan dengan rapi di database

### Pembelajaran yang Didapat:
1. Pengalaman mengembangkan sistem informasi real-world
2. Kemampuan analisis kebutuhan sistem
3. Implementasi CRUD dengan PHP dan MySQL
4. Desain UI/UX yang user-friendly
5. Testing dan debugging aplikasi web
6. Komunikasi dengan user dan stakeholder
7. Dokumentasi sistem yang baik

### Saran untuk Pengembangan Selanjutnya:
1. Integrasi dengan payment gateway untuk pembayaran online
2. Notifikasi otomatis via WhatsApp/Email untuk reminder pembayaran
3. Fitur cetak kartu pembayaran SPP
4. Dashboard analytics yang lebih detail
5. Mobile app untuk siswa dan orang tua
6. Integrasi dengan sistem akademik sekolah

---

**Catatan:**
Jurnal ini dapat disesuaikan dengan kegiatan aktual yang dilakukan selama Kerja Praktek.
Pastikan untuk mengisi tanggal, nama, dan detail lainnya sesuai dengan data pribadi dan kegiatan KP Anda.

---

**Tanda Tangan:**

Mahasiswa,                          Pembimbing Lapangan,


[Nama Mahasiswa]                    [Nama Pembimbing]
NIM: [NIM]                          NIP: [NIP]
