<?php
session_start();
include 'koneksi.php';
include 'includes/notification_helper.php';

$id = mysqli_real_escape_string($koneksi, $_GET["id"]);

// Ambil data siswa sebelum dihapus
$query_siswa = "SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.id_kelas = k.id_kelas WHERE s.nisn='$id'";
$result_siswa = mysqli_query($koneksi, $query_siswa);

if(mysqli_num_rows($result_siswa) == 0){
    notifyError(
        'Data Tidak Ditemukan!',
        'Data siswa tidak ditemukan di database.',
        'siswa.php'
    );
    header('Location: siswa.php');
    exit();
}

$data_siswa = mysqli_fetch_assoc($result_siswa);

// Hapus data pembayaran siswa terlebih dahulu (foreign key constraint)
$query_hapus_pembayaran = "DELETE FROM pembayaran WHERE nisn='$id'";
mysqli_query($koneksi, $query_hapus_pembayaran);

// Hapus akun login siswa di tabel petugas
$query_hapus_akun = "DELETE FROM petugas WHERE username='$id' AND level='siswa'";
mysqli_query($koneksi, $query_hapus_akun);

// Hapus data siswa
$query = "DELETE FROM siswa WHERE nisn='$id'";
$hasil_query = mysqli_query($koneksi, $query);

// Periksa query, apakah ada kesalahan
if(!$hasil_query) {
    notifyError(
        'Gagal Menghapus!',
        'Terjadi kesalahan: ' . mysqli_error($koneksi),
        'siswa.php'
    );
    header('Location: siswa.php');
    exit();
} else {
    $detail = "NISN: {$data_siswa['nisn']}\n" .
              "Nama: {$data_siswa['nama']}\n" .
              "Kelas: {$data_siswa['nama_kelas']}\n\n" .
              "Data pembayaran dan akun login juga telah dihapus.";
    
    notifySuccess(
        'Data Siswa Berhasil Dihapus!',
        $detail,
        'siswa.php'
    );
    header('Location: siswa.php');
    exit();
}
?>
