<?php
include 'koneksi.php';

echo "<h2>Fix Akun Login Siswa</h2>";
echo "<p>Script ini akan membuat akun login untuk siswa yang belum punya akun.</p>";
echo "<hr>";

// Ambil semua siswa
$query_siswa = "SELECT nisn, nama, tgl_lahir FROM siswa ORDER BY nisn ASC";
$result_siswa = mysqli_query($koneksi, $query_siswa);

$total_siswa = 0;
$akun_dibuat = 0;
$akun_diupdate = 0;
$error = 0;

while($siswa = mysqli_fetch_array($result_siswa)) {
    $total_siswa++;
    $nisn = $siswa['nisn'];
    $nama = $siswa['nama'];
    $tgl_lahir = $siswa['tgl_lahir'];
    
    // Generate password dari tanggal lahir
    if($tgl_lahir) {
        $date = new DateTime($tgl_lahir);
        $password = $date->format('dmy'); // Format: DDMMYY
    } else {
        $password = '123456'; // Default password jika tidak ada tanggal lahir
    }
    
    // Cek apakah akun sudah ada
    $query_cek = "SELECT * FROM petugas WHERE username='$nisn' AND level='siswa'";
    $result_cek = mysqli_query($koneksi, $query_cek);
    
    if(mysqli_num_rows($result_cek) == 0) {
        // Akun belum ada, buat baru
        $query_insert = "INSERT INTO petugas (username, password, nama_petugas, level) 
                        VALUES ('$nisn', '$password', '$nama', 'siswa')";
        if(mysqli_query($koneksi, $query_insert)) {
            echo "✅ <strong>DIBUAT:</strong> NISN: $nisn | Nama: $nama | Password: $password<br>";
            $akun_dibuat++;
        } else {
            echo "❌ <strong>ERROR:</strong> Gagal membuat akun untuk $nisn - " . mysqli_error($koneksi) . "<br>";
            $error++;
        }
    } else {
        // Akun sudah ada, update password dan nama
        $query_update = "UPDATE petugas SET password='$password', nama_petugas='$nama' 
                        WHERE username='$nisn' AND level='siswa'";
        if(mysqli_query($koneksi, $query_update)) {
            echo "🔄 <strong>DIUPDATE:</strong> NISN: $nisn | Nama: $nama | Password: $password<br>";
            $akun_diupdate++;
        } else {
            echo "❌ <strong>ERROR:</strong> Gagal update akun untuk $nisn - " . mysqli_error($koneksi) . "<br>";
            $error++;
        }
    }
}

echo "<hr>";
echo "<h3>Ringkasan:</h3>";
echo "<ul>";
echo "<li>Total Siswa: <strong>$total_siswa</strong></li>";
echo "<li>Akun Dibuat: <strong style='color: green;'>$akun_dibuat</strong></li>";
echo "<li>Akun Diupdate: <strong style='color: blue;'>$akun_diupdate</strong></li>";
echo "<li>Error: <strong style='color: red;'>$error</strong></li>";
echo "</ul>";

echo "<hr>";
echo "<p><a href='siswa.php' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Kembali ke Data Siswa</a></p>";
echo "<p><strong>Note:</strong> Setelah selesai, hapus file ini (fix_akun_siswa.php) untuk keamanan.</p>";
?>
