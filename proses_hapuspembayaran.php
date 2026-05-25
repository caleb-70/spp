<?php
session_start();
include 'koneksi.php';
include 'includes/notification_helper.php';

// Cek apakah user adalah admin
if(!isset($_SESSION['level']) || $_SESSION['level'] != 'admin'){
    notifyError(
        'Akses Ditolak!',
        'Hanya admin yang dapat menghapus data pembayaran.',
        'konfirmasi_petugas.php'
    );
    header('Location: konfirmasi_petugas.php');
    exit();
}

// Ambil ID pembayaran
$id_pembayaran = mysqli_real_escape_string($koneksi, $_GET['id']);

// Validasi ID
if(empty($id_pembayaran)){
    notifyError(
        'ID Tidak Valid!',
        'ID pembayaran tidak ditemukan.',
        'konfirmasi_petugas.php'
    );
    header('Location: konfirmasi_petugas.php');
    exit();
}

// Ambil data pembayaran sebelum dihapus (untuk log)
$query_data = "SELECT p.*, s.nama 
               FROM pembayaran p
               JOIN siswa s ON p.nisn = s.nisn
               WHERE p.id_pembayaran = '$id_pembayaran'";
$result_data = mysqli_query($koneksi, $query_data);

if(mysqli_num_rows($result_data) == 0){
    notifyError(
        'Data Tidak Ditemukan!',
        'Data pembayaran tidak ditemukan di database.',
        'konfirmasi_petugas.php'
    );
    header('Location: konfirmasi_petugas.php');
    exit();
}

$data = mysqli_fetch_assoc($result_data);

// Hapus data pembayaran
$query_hapus = "DELETE FROM pembayaran WHERE id_pembayaran = '$id_pembayaran'";
$result_hapus = mysqli_query($koneksi, $query_hapus);

if(!$result_hapus){
    notifyError(
        'Gagal Menghapus!',
        'Terjadi kesalahan: ' . mysqli_error($koneksi),
        'konfirmasi_petugas.php'
    );
    header('Location: konfirmasi_petugas.php');
    exit();
} else {
    $detail = "NISN: {$data['nisn']}\n" .
              "Nama: {$data['nama']}\n" .
              "Bulan: " . ucfirst($data['bulan_dibayar']) . " {$data['tahun_dibayar']}\n" .
              "Jumlah: Rp " . number_format($data['jumlah_bayar'], 0, ',', '.');
    
    notifySuccess(
        'Data Pembayaran Berhasil Dihapus!',
        $detail,
        'konfirmasi_petugas.php'
    );
    header('Location: konfirmasi_petugas.php');
    exit();
}
?>
