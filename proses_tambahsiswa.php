<?php
// memanggil file koneksi.php untuk melakukan koneksi database
include 'koneksi.php';

// membuat variabel untuk menampung data dari form
$nisn       = mysqli_real_escape_string($koneksi, $_POST['nisn']);
$nis        = mysqli_real_escape_string($koneksi, $_POST['nis']);
$nama       = mysqli_real_escape_string($koneksi, $_POST['nama']);
$tgl_lahir  = mysqli_real_escape_string($koneksi, $_POST['tgl_lahir']);
$id_kelas   = mysqli_real_escape_string($koneksi, $_POST['id_kelas']);
$alamat     = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$telp       = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
$tahun      = mysqli_real_escape_string($koneksi, $_POST['tahun']);

// Validasi input tidak boleh kosong
if(empty($nisn) || empty($nis) || empty($nama) || empty($tgl_lahir) || empty($id_kelas) || empty($alamat) || empty($telp) || empty($tahun)) {
    echo "<script>
            alert('Semua field harus diisi!');
            window.location='tambah_siswa.php';
          </script>";
    exit();
}

// Cek apakah NISN sudah ada
$query_cek_nisn = "SELECT nisn FROM siswa WHERE nisn='$nisn'";
$result_cek_nisn = mysqli_query($koneksi, $query_cek_nisn);

if(mysqli_num_rows($result_cek_nisn) > 0) {
    echo "<script>
            alert('NISN $nisn sudah terdaftar!\\n\\nSilakan gunakan NISN yang berbeda.');
            window.location='tambah_siswa.php';
          </script>";
    exit();
}

// Generate password dari tanggal lahir (format DDMMYY)
$date = new DateTime($tgl_lahir);
$password = $date->format('dmy'); // Format: DDMMYY

// Insert data siswa
$query = "INSERT INTO siswa (nisn, nis, nama, tgl_lahir, id_kelas, alamat, no_telp, id_spp) 
          VALUES ('$nisn', '$nis', '$nama', '$tgl_lahir', '$id_kelas', '$alamat', '$telp', '$tahun')";
$result = mysqli_query($koneksi, $query);

// Cek apakah insert siswa berhasil
if(!$result){
    die ("Query gagal dijalankan: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
} else {
    // Otomatis buat akun login siswa di tabel petugas
    $query_akun = "INSERT INTO petugas (username, password, nama_petugas, level) 
                   VALUES ('$nisn', '$password', '$nama', 'siswa')";
    $result_akun = mysqli_query($koneksi, $query_akun);
    
    if(!$result_akun){
        // Jika gagal buat akun, hapus data siswa yang sudah diinput
        mysqli_query($koneksi, "DELETE FROM siswa WHERE nisn='$nisn'");
        die ("Gagal membuat akun login: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    } else {
        // Tampil alert dengan info login
        echo "<script>
                alert('Data siswa berhasil ditambahkan!\\n\\nAkun Login Siswa:\\nUsername (NISN): $nisn\\nPassword: $password\\n\\nSilakan catat password ini!');
                window.location='siswa.php';
              </script>";
    }
}
?>