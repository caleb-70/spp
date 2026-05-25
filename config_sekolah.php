<?php
/**
 * Konfigurasi Data Sekolah
 * File ini berisi informasi resmi sekolah yang digunakan di seluruh aplikasi
 * 
 * Data berdasarkan: Data Pokok Pendidikan (Dapodik)
 */

// Identitas Sekolah
define('NAMA_SEKOLAH', 'SMP FATAHILLAH');
define('NPSN', '20106954');
define('STATUS_SEKOLAH', 'Swasta');
define('BENTUK_PENDIDIKAN', 'SMP');
define('JENJANG_PENDIDIKAN', 'DIKDAS');

// Alamat Lengkap
define('ALAMAT_JALAN', 'Jl. Ciputat Raya No. 5');
define('KELURAHAN', 'Pondok Pinang');
define('KECAMATAN', 'Kec. Kebayoran Lama');
define('KOTA', 'Kota Adm. Jakarta Selatan');
define('PROVINSI', 'Prov. D.K.I. Jakarta');

// Alamat Lengkap (Format Singkat)
define('ALAMAT_LENGKAP', ALAMAT_JALAN . ', ' . KELURAHAN);
define('ALAMAT_LENGKAP_2', KECAMATAN . ', ' . KOTA);

// Kontak
define('TELEPON', '(021) 7650979');
define('EMAIL', 'smpfatahillahkebylama@yahoo.co.id');
define('FAX', '-'); // Tidak ada fax

// Untuk Kop Surat
function getKopSurat() {
    return [
        'nama' => NAMA_SEKOLAH,
        'npsn' => 'NPSN: ' . NPSN,
        'alamat_1' => ALAMAT_LENGKAP,
        'alamat_2' => ALAMAT_LENGKAP_2,
        'kontak' => 'Telp: ' . TELEPON . ' | Email: ' . EMAIL
    ];
}

// Untuk Footer/Sidebar
function getInfoSekolah() {
    return [
        'nama' => NAMA_SEKOLAH,
        'npsn' => 'NPSN: ' . NPSN,
        'status' => STATUS_SEKOLAH,
        'jenjang' => JENJANG_PENDIDIKAN
    ];
}

// Untuk Tanda Tangan Laporan
function getTTDLaporan() {
    return [
        'lokasi' => 'Jakarta Selatan',
        'jabatan' => 'Kepala Sekolah',
        'nama' => '(...........................)', // Kosongkan untuk diisi manual
        'nip' => 'NIP. ................................' // Kosongkan untuk diisi manual
    ];
}
?>
