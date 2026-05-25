<?php
include 'koneksi.php';

// Set header untuk Excel
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment;Filename=Laporan_Pembayaran_SPP_" . date('d-m-Y') . ".xls");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran SPP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .kop-surat {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
        }
        .kop-surat h2 {
            margin: 5px 0;
            font-size: 18px;
            font-weight: bold;
        }
        .kop-surat h3 {
            margin: 3px 0;
            font-size: 16px;
            font-weight: bold;
        }
        .kop-surat p {
            margin: 2px 0;
            font-size: 11px;
        }
        .judul-laporan {
            text-align: center;
            margin: 20px 0;
        }
        .judul-laporan h3 {
            margin: 5px 0;
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
        }
        .periode {
            text-align: center;
            margin-bottom: 20px;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th {
            background-color: #4472C4;
            color: white;
            padding: 10px;
            border: 1px solid #000;
            font-size: 12px;
            font-weight: bold;
        }
        table td {
            padding: 8px;
            border: 1px solid #000;
            font-size: 11px;
        }
        table tr:nth-child(even) {
            background-color: #F2F2F2;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            background-color: #FFE699 !important;
            font-weight: bold;
        }
        .ttd-section {
            margin-top: 40px;
            text-align: right;
            padding-right: 50px;
        }
        .ttd-box {
            display: inline-block;
            text-align: center;
            min-width: 200px;
        }
        .ttd-box p {
            margin: 5px 0;
            font-size: 12px;
        }
        .ttd-space {
            height: 60px;
        }
    </style>
</head>
<body>
<?php
if (isset($_POST['daritanggal'])) {
    $daritanggal = $_POST['daritanggal'];
    $sampaitanggal = $_POST['sampaitanggal'];
    
    // Format tanggal Indonesia
    $dari = date('d F Y', strtotime($daritanggal));
    $sampai = date('d F Y', strtotime($sampaitanggal));
    
    // Bulan Indonesia
    $bulan_indo = array(
        'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
        'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
        'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
        'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
    );
    $dari = str_replace(array_keys($bulan_indo), array_values($bulan_indo), $dari);
    $sampai = str_replace(array_keys($bulan_indo), array_values($bulan_indo), $sampai);
?>

<!-- KOP SURAT -->
<div class="kop-surat">
    <h2>SMP FATAHILLAH</h2>
    <h3>NPSN: 20106954</h3>
    <p>Jl. Ciputat Raya No. 5, Pondok Pinang</p>
    <p>Kec. Kebayoran Lama, Kota Adm. Jakarta Selatan</p>
    <p>Telp: (021) 7650979 | Email: smpfatahillahkebylama@yahoo.co.id</p>
</div>

<!-- JUDUL LAPORAN -->
<div class="judul-laporan">
    <h3>LAPORAN PEMBAYARAN SPP</h3>
</div>

<!-- PERIODE -->
<div class="periode">
    <strong>Periode: <?php echo $dari; ?> s/d <?php echo $sampai; ?></strong>
</div>

<!-- TABEL DATA -->
<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th width="100">NISN</th>
            <th width="150">Nama Siswa</th>
            <th width="80">Kelas</th>
            <th width="100">Tanggal Bayar</th>
            <th width="80">Bulan</th>
            <th width="60">Tahun</th>
            <th width="100">Jumlah Bayar</th>
            <th width="80">Sumber Dana</th>
            <th width="120">Petugas</th>
        </tr>
    </thead>
    <tbody>
    <?php
    // Tambahkan waktu ke sampaitanggal untuk mencakup seluruh hari
    $sampaitanggal_full = $sampaitanggal . ' 23:59:59';
    
    $query = "SELECT p.*, s.nama, s.nisn, k.nama_kelas, k.id_kelas, pt.nama_petugas,
              COALESCE(p.sumber_dana, 'tunai') as sumber_dana
              FROM pembayaran p
              JOIN siswa s ON p.nisn = s.nisn
              JOIN kelas k ON s.id_kelas = k.id_kelas
              JOIN petugas pt ON p.id_petugas = pt.id_petugas
              WHERE p.tgl_bayar BETWEEN '$daritanggal' AND '$sampaitanggal_full'
              ORDER BY 
                CASE 
                    WHEN k.nama_kelas LIKE 'VII %' OR k.nama_kelas = 'VII' THEN 1
                    WHEN k.nama_kelas LIKE 'VIII %' OR k.nama_kelas = 'VIII' THEN 2
                    WHEN k.nama_kelas LIKE 'IX %' OR k.nama_kelas = 'IX' THEN 3
                    WHEN k.nama_kelas LIKE 'X %' OR k.nama_kelas = 'X' THEN 4
                    WHEN k.nama_kelas LIKE 'XI %' OR k.nama_kelas = 'XI' THEN 5
                    WHEN k.nama_kelas LIKE 'XII %' OR k.nama_kelas = 'XII' THEN 6
                    ELSE 7
                END,
                k.nama_kelas ASC,
                p.tgl_bayar ASC,
                s.nama ASC";
    
    $result = mysqli_query($koneksi, $query);
    
    if(!$result){
        die ("Query Error: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    }
    
    $no = 1;
    $total_pembayaran = 0;
    $current_kelas = '';
    $subtotal_kelas = 0;
    $count_kelas = 0;
    
    while ($data = mysqli_fetch_assoc($result)){
        // Cek jika kelas berubah
        if($current_kelas != '' && $current_kelas != $data['nama_kelas']){
            // Tampilkan subtotal kelas sebelumnya
            ?>
            <tr style="background-color: #D9E1F2; font-weight: bold;">
                <td colspan="7" class="text-right"><strong>SUBTOTAL <?php echo strtoupper($current_kelas); ?>:</strong></td>
                <td class="text-right"><strong>Rp <?php echo number_format($subtotal_kelas, 0, ',', '.'); ?></strong></td>
                <td class="text-center"><strong><?php echo $count_kelas; ?> Transaksi</strong></td>
                <td></td>
            </tr>
            <tr style="height: 5px;">
                <td colspan="10" style="background-color: #f8f9fa; border: none;"></td>
            </tr>
            <?php
            // Reset subtotal
            $subtotal_kelas = 0;
            $count_kelas = 0;
        }
        
        // Jika kelas baru, tampilkan header kelas
        if($current_kelas != $data['nama_kelas']){
            ?>
            <tr style="background-color: #4472C4;">
                <td colspan="10" style="font-weight: bold; font-size: 13px; padding: 10px; color: white;">
                    KELAS <?php echo strtoupper($data['nama_kelas']); ?>
                </td>
            </tr>
            <?php
            $current_kelas = $data['nama_kelas'];
        }
        
        $total_pembayaran += $data['jumlah_bayar'];
        $subtotal_kelas += $data['jumlah_bayar'];
        $count_kelas++;
        
        // Format bulan
        $bulan_array = array(
            'januari' => 'Januari', 'februari' => 'Februari', 'maret' => 'Maret',
            'april' => 'April', 'mei' => 'Mei', 'juni' => 'Juni',
            'juli' => 'Juli', 'agustus' => 'Agustus', 'september' => 'September',
            'oktober' => 'Oktober', 'november' => 'November', 'desember' => 'Desember'
        );
        $bulan_dibayar = isset($bulan_array[strtolower($data['bulan_dibayar'])]) ? 
                        $bulan_array[strtolower($data['bulan_dibayar'])] : 
                        ucfirst($data['bulan_dibayar']);
        
        // Format sumber dana
        $sumber_dana_text = '';
        if($data['sumber_dana'] == 'kjp_penuh'){
            $sumber_dana_text = 'KJP Penuh';
        } elseif($data['sumber_dana'] == 'kjp_sebagian'){
            $sumber_dana_text = 'KJP Sebagian';
        } else {
            $sumber_dana_text = 'Tunai';
        }
    ?>
        <tr>
            <td class="text-center"><?php echo $no; ?></td>
            <td class="text-center"><?php echo $data['nisn']; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td class="text-center"><?php echo $data['nama_kelas']; ?></td>
            <td class="text-center"><?php echo date('d/m/Y', strtotime($data['tgl_bayar'])); ?></td>
            <td><?php echo $bulan_dibayar; ?></td>
            <td class="text-center"><?php echo $data['tahun_dibayar']; ?></td>
            <td class="text-right">Rp <?php echo number_format($data['jumlah_bayar'], 0, ',', '.'); ?></td>
            <td class="text-center"><?php echo $sumber_dana_text; ?></td>
            <td><?php echo $data['nama_petugas']; ?></td>
        </tr>
    <?php
        $no++;
    }
    
    // Tampilkan subtotal kelas terakhir
    if($current_kelas != ''){
        ?>
        <tr style="background-color: #D9E1F2; font-weight: bold;">
            <td colspan="7" class="text-right"><strong>SUBTOTAL <?php echo strtoupper($current_kelas); ?>:</strong></td>
            <td class="text-right"><strong>Rp <?php echo number_format($subtotal_kelas, 0, ',', '.'); ?></strong></td>
            <td class="text-center"><strong><?php echo $count_kelas; ?> Transaksi</strong></td>
            <td></td>
        </tr>
        <?php
    }
    ?>
        <tr style="height: 5px;">
            <td colspan="10" style="background-color: #f8f9fa; border: none;"></td>
        </tr>
        <tr class="total-row">
            <td colspan="7" class="text-right"><strong>TOTAL PEMBAYARAN:</strong></td>
            <td class="text-right"><strong>Rp <?php echo number_format($total_pembayaran, 0, ',', '.'); ?></strong></td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="7" class="text-right"><strong>JUMLAH TRANSAKSI:</strong></td>
            <td class="text-center"><strong><?php echo ($no - 1); ?> Transaksi</strong></td>
            <td colspan="2"></td>
        </tr>
    </tbody>
</table>

<!-- TANDA TANGAN -->
<div class="ttd-section">
    <div class="ttd-box">
        <p>Jakarta Selatan, <?php echo date('d F Y'); ?></p>
        <p><strong>Kepala Sekolah</strong></p>
        <div class="ttd-space"></div>
        <p><strong><u>(...........................)</u></strong></p>
        <p>NIP. ................................</p>
    </div>
</div>

<?php
}
?>
</body>
</html>
