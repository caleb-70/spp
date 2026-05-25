<?php
// memanggil file koneksi.php untuk melakukan koneksi database
include 'koneksi.php';

// membuat variabel untuk menampung data dari form
$nama_kelas = $_POST['nama_kelas'];
$kompetensi_keahlian = $_POST['kompetensi_keahlian'];

// Validasi input
if(empty($nama_kelas) || empty($kompetensi_keahlian)) {
    echo "<script>alert('Semua field harus diisi!');window.location='tambah_kelas.php';</script>";
    exit();
}

// Cek apakah nama kelas sudah ada
$query_cek = "SELECT * FROM kelas WHERE nama_kelas='$nama_kelas'";
$result_cek = mysqli_query($koneksi, $query_cek);

if(mysqli_num_rows($result_cek) > 0) {
    echo "<script>alert('Nama kelas $nama_kelas sudah ada!\\nSilakan gunakan nama kelas yang berbeda.');window.location='tambah_kelas.php';</script>";
} else {
    // Insert data kelas (id_kelas auto increment, tidak perlu diisi)
    $query = "INSERT INTO kelas (nama_kelas, kompetensi_keahlian) VALUES ('$nama_kelas', '$kompetensi_keahlian')";
    $result = mysqli_query($koneksi, $query);
    
    if(!$result){
        die ("Query gagal dijalankan: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    } else {
        echo "<script>alert('Data kelas berhasil ditambahkan!');window.location='kelas.php';</script>";
    }
}
?>