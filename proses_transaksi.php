<?php
// Set timezone Jakarta
date_default_timezone_set('Asia/Jakarta');

// memanggil file koneksi.php untuk melakukan koneksi database
include 'koneksi.php';

// membuat variabel untuk menampung data dari form
$id_petugas    = mysqli_real_escape_string($koneksi, $_POST['id_petugas']);
$nisn          = mysqli_real_escape_string($koneksi, $_POST['nisn']);
$tgl_bayar     = mysqli_real_escape_string($koneksi, $_POST['tgl_bayar']);
$bulan_dibayar_array = isset($_POST['bulan_dibayar']) ? $_POST['bulan_dibayar'] : array();
$tahun_dibayar = mysqli_real_escape_string($koneksi, $_POST['tahun_dibayar']);
$id_spp        = mysqli_real_escape_string($koneksi, $_POST['id_spp']);
$jumlah_bayar  = mysqli_real_escape_string($koneksi, $_POST['jumlah_bayar']);

// Validasi input tidak boleh kosong
if(empty($id_petugas) || $id_petugas == 0){
    echo "<script>alert('ID Petugas tidak boleh kosong!');window.location='transaksi.php';</script>";
    exit();
}

if(empty($nisn) || empty($tgl_bayar) || empty($tahun_dibayar) || empty($id_spp) || empty($jumlah_bayar)){
    echo "<script>alert('Semua field harus diisi!');window.location='transaksi.php';</script>";
    exit();
}

if(empty($bulan_dibayar_array) || count($bulan_dibayar_array) == 0){
    echo "<script>alert('Pilih minimal 1 bulan untuk dibayar!');window.location='transaksi.php?nisn=$nisn';</script>";
    exit();
}

// Mapping bulan ke angka untuk validasi
$bulan_map = array(
    'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
    'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
    'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12
);

$success_count = 0;
$failed_count = 0;
$failed_messages = array();

// Loop untuk setiap bulan yang dipilih
foreach($bulan_dibayar_array as $bulan_dibayar){
    $bulan_dibayar = mysqli_real_escape_string($koneksi, strtolower($bulan_dibayar));
    
    // Validasi bulan valid
    if(!isset($bulan_map[$bulan_dibayar])){
        $failed_count++;
        $failed_messages[] = "Bulan '$bulan_dibayar' tidak valid";
        continue;
    }
    
    // CEK DUPLIKASI: Cek apakah siswa sudah bayar untuk bulan dan tahun yang sama
    $query_cek = "SELECT * FROM pembayaran 
                  WHERE nisn='$nisn' 
                  AND bulan_dibayar='$bulan_dibayar' 
                  AND tahun_dibayar='$tahun_dibayar'";
    $result_cek = mysqli_query($koneksi, $query_cek);
    
    if(mysqli_num_rows($result_cek) > 0) {
        $failed_count++;
        $failed_messages[] = ucfirst($bulan_dibayar) . " $tahun_dibayar sudah dibayar";
        continue;
    }
    
    // VALIDASI BULAN: Bulan di tgl_bayar harus sama dengan bulan_dibayar
    $bulan_dari_tgl_bayar = date('n', strtotime($tgl_bayar)); // 1-12
    $bulan_dibayar_angka = $bulan_map[$bulan_dibayar];
    
    if($bulan_dari_tgl_bayar != $bulan_dibayar_angka) {
        // Jika tidak sama, adjust tanggal bayar ke bulan yang sesuai
        // Ambil tahun dari tgl_bayar, tapi bulan sesuai bulan_dibayar
        $tahun_tgl = date('Y', strtotime($tgl_bayar));
        $tgl_bayar_adjusted = date('Y-m-d', strtotime("$tahun_tgl-$bulan_dibayar_angka-01"));
    } else {
        $tgl_bayar_adjusted = $tgl_bayar;
    }
    
    // Insert pembayaran dengan created_at otomatis (NOW())
    $query = "INSERT INTO pembayaran (id_petugas, nisn, tgl_bayar, bulan_dibayar, tahun_dibayar, id_spp, jumlah_bayar, sumber_dana, created_at) 
              VALUES ('$id_petugas', '$nisn', '$tgl_bayar_adjusted', '$bulan_dibayar', '$tahun_dibayar', '$id_spp', '$jumlah_bayar', 'tunai', NOW())";
    $result = mysqli_query($koneksi, $query);
    
    // periksa query apakah ada error
    if(!$result){
        $failed_count++;
        $failed_messages[] = ucfirst($bulan_dibayar) . ": " . mysqli_error($koneksi);
    } else {
        $success_count++;
    }
}

// Tampilkan hasil
$total_bulan = count($bulan_dibayar_array);
$total_bayar = $jumlah_bayar * $success_count;

if($success_count > 0 && $failed_count == 0){
    // Semua berhasil
    echo "<script>
            alert('PEMBAYARAN BERHASIL!\\n\\n" .
                 "Jumlah Bulan: $success_count\\n" .
                 "Total Bayar: Rp " . number_format($total_bayar, 0, ',', '.') . "\\n" .
                 "Waktu: " . date('d/m/Y H:i:s') . "');
            window.location='transaksi.php?nisn=$nisn';
          </script>";
} else if($success_count > 0 && $failed_count > 0){
    // Sebagian berhasil
    $failed_msg = implode("\\n", $failed_messages);
    echo "<script>
            alert('PEMBAYARAN SEBAGIAN BERHASIL!\\n\\n" .
                 "Berhasil: $success_count bulan\\n" .
                 "Gagal: $failed_count bulan\\n\\n" .
                 "Detail Gagal:\\n$failed_msg');
            window.location='transaksi.php?nisn=$nisn';
          </script>";
} else {
    // Semua gagal
    $failed_msg = implode("\\n", $failed_messages);
    echo "<script>
            alert('PEMBAYARAN GAGAL!\\n\\n$failed_msg');
            window.location='transaksi.php?nisn=$nisn';
          </script>";
}
?>
