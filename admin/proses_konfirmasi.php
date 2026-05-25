<?php
// Cek apakah session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('koneksi.php');

// Cek apakah user adalah admin atau petugas
if(!isset($_SESSION['level']) || ($_SESSION['level'] != 'admin' && $_SESSION['level'] != 'petugas')){
    header("location:index.php?pesan=belummasuk");
    exit();
}

// Ambil parameter
if(!isset($_GET['id']) || !isset($_GET['action'])){
    header("location:konfirmasi_petugas.php");
    exit();
}

$id_pembayaran = $_GET['id'];
$action = $_GET['action'];

// Ambil id_petugas dari session
$query_petugas = mysqli_query($koneksi, "SELECT id_petugas FROM petugas WHERE username='{$_SESSION['username']}'");
$data_petugas = mysqli_fetch_array($query_petugas);
$id_petugas = $data_petugas['id_petugas'];

if($action == 'approve'){
    // Konfirmasi pembayaran
    $query = mysqli_query($koneksi, "UPDATE pembayaran 
                                     SET status_pembayaran = 'success', 
                                         id_petugas = '$id_petugas'
                                     WHERE id_pembayaran = '$id_pembayaran'");
    
    if($query){
        header("location:konfirmasi_petugas.php?pesan=sukses");
    } else {
        header("location:konfirmasi_petugas.php?pesan=gagal");
    }
} else if($action == 'reject'){
    // Tolak pembayaran (hapus atau ubah status jadi failed)
    $query = mysqli_query($koneksi, "UPDATE pembayaran 
                                     SET status_pembayaran = 'failed'
                                     WHERE id_pembayaran = '$id_pembayaran'");
    
    if($query){
        header("location:konfirmasi_petugas.php?pesan=tolak");
    } else {
        header("location:konfirmasi_petugas.php?pesan=gagal");
    }
} else {
    header("location:konfirmasi_petugas.php");
}
?>