<?php
// memanggil file koneksi.php untuk melakukan koneksi database
include 'koneksi.php';

// membuat variabel untuk menampung data dari form
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);
$nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
$level = mysqli_real_escape_string($koneksi, $_POST['level']);

// Validasi input tidak boleh kosong
if(empty($username) || empty($password) || empty($nama_petugas) || empty($level)) {
    echo "<script>
            alert('Semua field harus diisi!');
            window.location='tambah_petugas.php';
          </script>";
    exit();
}

// Cek apakah username sudah ada
$query_cek = "SELECT username FROM petugas WHERE username='$username'";
$result_cek = mysqli_query($koneksi, $query_cek);

if(mysqli_num_rows($result_cek) > 0) {
    echo "<script>
            alert('Username $username sudah terdaftar!\\n\\nSilakan gunakan username yang berbeda.');
            window.location='tambah_petugas.php';
          </script>";
    exit();
}

// INSERT tanpa menyertakan id_petugas (auto-increment)
$query = "INSERT INTO petugas (username, password, nama_petugas, level) 
          VALUES ('$username', '$password', '$nama_petugas', '$level')";
$result = mysqli_query($koneksi, $query);

// periksa query apakah ada error
if(!$result){
    die ("Query gagal dijalankan: ".mysqli_errno($koneksi).
         " - ".mysqli_error($koneksi));
} else {
    //tampil alert dan akan redirect ke halaman petugas.php
    echo "<script>alert('Data berhasil ditambah.');window.location='petugas.php';</script>";
}
?>