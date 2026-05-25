<?php
include 'koneksi.php';
$id = $_GET["id"];

// Cek apakah petugas masih memiliki transaksi pembayaran
$query_cek = "SELECT COUNT(*) as jumlah FROM pembayaran WHERE id_petugas='$id'";
$result_cek = mysqli_query($koneksi, $query_cek);
$data = mysqli_fetch_assoc($result_cek);

if($data['jumlah'] > 0) {
    // Masih ada transaksi yang dilakukan petugas ini
    echo "<script>
            alert('Data Petugas tidak dapat dihapus!\\n\\nPetugas ini masih memiliki " . $data['jumlah'] . " transaksi pembayaran.\\n\\nData petugas tidak dapat dihapus karena sudah ada riwayat transaksi.');
            window.location='petugas.php';
          </script>";
} else {
    // Aman untuk dihapus
    $query = "DELETE FROM petugas WHERE id_petugas='$id'";
    $hasil_query = mysqli_query($koneksi, $query);

    if(!$hasil_query) {
        die ("Gagal menghapus data: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    } else {
        echo "<script>alert('Data Petugas berhasil dihapus.');window.location='petugas.php';</script>";
    }
}
?>