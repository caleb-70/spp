<?php
// memanggil file koneksi.php untuk melakukan koneksi database
include 'koneksi.php';

// membuat variabel untuk menampung data dari form
$id         = $_POST['id'];
$nis        = $_POST['nis'];
$nama       = $_POST['nama'];
$tgl_lahir  = $_POST['tgl_lahir'];
$id_kelas   = $_POST['id_kelas'];
$alamat     = $_POST['alamat'];
$no_telp    = $_POST['no_telp'];
$tahun      = $_POST['tahun'];

// Generate password baru dari tanggal lahir
$date = new DateTime($tgl_lahir);
$password = $date->format('dmy'); // Format: DDMMYY

// Update data siswa
$query = "UPDATE siswa SET 
          nis='$nis', 
          nama='$nama', 
          tgl_lahir='$tgl_lahir',
          id_kelas='$id_kelas', 
          alamat='$alamat', 
          no_telp='$no_telp', 
          id_spp='$tahun' 
          WHERE nisn='$id'";
$result = mysqli_query($koneksi, $query);

// Cek apakah update siswa berhasil
if(!$result){
    die ("Query gagal dijalankan: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
} else {
    // Update password di tabel petugas jika tanggal lahir berubah
    $query_update_password = "UPDATE petugas SET 
                              password='$password', 
                              nama_petugas='$nama' 
                              WHERE username='$id' AND level='siswa'";
    mysqli_query($koneksi, $query_update_password);
    
    // Tampil alert
    echo "<script>
            alert('Data siswa berhasil diupdate!\\n\\nJika tanggal lahir diubah, password login juga sudah diupdate:\\nUsername (NISN): $id\\nPassword Baru: $password');
            window.location='siswa.php';
          </script>";
}
?>
