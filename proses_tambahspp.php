<?php
// memanggil file koneksi.php untuk melakukan koneksi database
include 'koneksi.php';

// membuat variabel untuk menampung data dari form
$tahun   = $_POST['tahun'];
$nominal = $_POST['nominal'];

// Validasi input
if(empty($tahun) || empty($nominal)) {
    echo "<script>alert('Semua field harus diisi!');window.location='tambah_spp.php';</script>";
    exit();
}

// Cek apakah tahun sudah ada
$query_cek = "SELECT * FROM spp WHERE tahun='$tahun'";
$result_cek = mysqli_query($koneksi, $query_cek);

if(mysqli_num_rows($result_cek) > 0) {
    echo "<script>alert('Tahun $tahun sudah ada di database!\\nSilakan gunakan tahun yang berbeda.');window.location='tambah_spp.php';</script>";
} else {
    // Insert data SPP (id_spp auto increment, tidak perlu diisi)
    $query = "INSERT INTO spp (tahun, nominal) VALUES ('$tahun', '$nominal')";
    $result = mysqli_query($koneksi, $query);
    
    if(!$result){
        die ("Query gagal dijalankan: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    } else {
        echo "<script>alert('Data SPP berhasil ditambahkan!');window.location='spp.php';</script>";
    }
}
?>