<?php
// memanggil file koneksi.php untuk melakukan koneksi database
include 'koneksi.php';

// membuat variabel untuk menampung data dari form
$id = mysqli_real_escape_string($koneksi, $_POST['id']);
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);
$nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
$level = mysqli_real_escape_string($koneksi, $_POST['level']);

// Validasi input tidak boleh kosong
if(empty($username) || empty($password) || empty($nama_petugas) || empty($level)) {
    echo "<script>
            alert('Semua field harus diisi!');
            window.location='edit_petugas.php?id=$id';
          </script>";
    exit();
}

// Cek apakah username sudah digunakan oleh petugas lain
$query_cek = "SELECT id_petugas FROM petugas WHERE username='$username' AND id_petugas != '$id'";
$result_cek = mysqli_query($koneksi, $query_cek);

if(mysqli_num_rows($result_cek) > 0) {
    echo "<script>
            alert('Username $username sudah digunakan oleh petugas lain!\\n\\nSilakan gunakan username yang berbeda.');
            window.location='edit_petugas.php?id=$id';
          </script>";
    exit();
}

// UPDATE semua field sekaligus dalam satu query
$query = "UPDATE petugas SET 
          username = '$username',
          password = '$password',
          nama_petugas = '$nama_petugas',
          level = '$level'
          WHERE id_petugas = '$id'";
$result = mysqli_query($koneksi, $query);

// periksa query apakah ada error
if(!$result){
    die ("Query gagal dijalankan: ".mysqli_errno($koneksi).
         " - ".mysqli_error($koneksi));
} else {
    //tampil alert dan akan redirect ke halaman petugas.php
    echo "<script>alert('Data berhasil diubah.');window.location='petugas.php';</script>";
}
?>