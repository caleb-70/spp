<?php
include 'koneksi.php';
$id = $_GET["id"];

// Cek apakah SPP masih digunakan oleh siswa
$query_cek_siswa = "SELECT COUNT(*) as jumlah FROM siswa WHERE id_spp='$id'";
$result_cek_siswa = mysqli_query($koneksi, $query_cek_siswa);
$data_siswa = mysqli_fetch_assoc($result_cek_siswa);

// Cek apakah SPP masih digunakan di pembayaran
$query_cek_bayar = "SELECT COUNT(*) as jumlah FROM pembayaran WHERE id_spp='$id'";
$result_cek_bayar = mysqli_query($koneksi, $query_cek_bayar);
$data_bayar = mysqli_fetch_assoc($result_cek_bayar);

if($data_siswa['jumlah'] > 0) {
    // Masih ada siswa yang menggunakan SPP ini
    echo "<script>
            alert('Data SPP tidak dapat dihapus!\\n\\nMasih ada " . $data_siswa['jumlah'] . " siswa yang menggunakan SPP ini.\\n\\nSilakan ubah SPP siswa terlebih dahulu sebelum menghapus data SPP.');
            window.location='spp.php';
          </script>";
} elseif($data_bayar['jumlah'] > 0) {
    // Masih ada transaksi pembayaran yang menggunakan SPP ini
    echo "<script>
            alert('Data SPP tidak dapat dihapus!\\n\\nMasih ada " . $data_bayar['jumlah'] . " transaksi pembayaran yang terkait dengan SPP ini.\\n\\nData SPP tidak dapat dihapus karena sudah ada riwayat transaksi.');
            window.location='spp.php';
          </script>";
} else {
    // Aman untuk dihapus
    $query = "DELETE FROM spp WHERE id_spp='$id'";
    $hasil_query = mysqli_query($koneksi, $query);

    if(!$hasil_query) {
        die ("Gagal menghapus data: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    } else {
        echo "<script>alert('Data SPP berhasil dihapus.');window.location='spp.php';</script>";
    }
}
?>