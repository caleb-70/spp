<?php
include 'koneksi.php';
$id = $_GET["id"];

// Cek apakah kelas masih digunakan oleh siswa
$query_cek = "SELECT COUNT(*) as jumlah FROM siswa WHERE id_kelas='$id'";
$result_cek = mysqli_query($koneksi, $query_cek);
$data = mysqli_fetch_assoc($result_cek);

if($data['jumlah'] > 0) {
    // Masih ada siswa di kelas ini
    echo "<script>
            alert('Data Kelas tidak dapat dihapus!\\n\\nMasih ada " . $data['jumlah'] . " siswa di kelas ini.\\n\\nSilakan pindahkan siswa ke kelas lain terlebih dahulu sebelum menghapus kelas.');
            window.location='kelas.php';
          </script>";
} else {
    // Aman untuk dihapus
    $query = "DELETE FROM kelas WHERE id_kelas='$id'";
    $hasil_query = mysqli_query($koneksi, $query);

    if(!$hasil_query) {
        die ("Gagal menghapus data: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    } else {
        echo "<script>alert('Data Kelas berhasil dihapus.');window.location='kelas.php';</script>";
    }
}
?>