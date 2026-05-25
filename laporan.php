<?php
    include('koneksi.php');
    include('admin/includes/sidebar.php');
?>

<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-book"></i> Laporan Transaksi Pembayaran</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label><strong>Dari Tanggal</strong> <span class="text-danger">*</span></label>
                            <input type="date" name="daritanggal" class="form-control" placeholder="dd/mm/yyyy" required />
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label><strong>Sampai Tanggal</strong> <span class="text-danger">*</span></label>
                            <input type="date" name="sampaitanggal" class="form-control" placeholder="dd/mm/yyyy" required />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="submit" name="tampilkan" class="btn btn-primary btn-block" style="border-radius: 8px;">
                                <i class="fas fa-eye"></i> Tampilkan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            
            <div class="alert alert-info" style="border-radius: 8px;">
                <i class="fas fa-info-circle"></i> <strong>Informasi:</strong> Pilih rentang tanggal untuk melihat laporan transaksi pembayaran SPP.
            </div>
        </div>
    </div>

    <?php
    if(isset($_POST['tampilkan']) || isset($_POST['daritanggal'])){
        $daritanggal = $_POST['daritanggal'];
        $sampaitanggal = $_POST['sampaitanggal'];
        
        // Format tanggal Indonesia
        $dari = date('d F Y', strtotime($daritanggal));
        $sampai = date('d F Y', strtotime($sampaitanggal));
        
        $bulan_indo = array(
            'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
            'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
            'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
        );
        $dari = str_replace(array_keys($bulan_indo), array_values($bulan_indo), $dari);
        $sampai = str_replace(array_keys($bulan_indo), array_values($bulan_indo), $sampai);
    ?>
    
    <!-- Preview Laporan -->
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none; margin-top: 20px;">
        <div class="card-header" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border-radius: 12px 12px 0 0; display: flex; justify-content: space-between; align-items: center;">
            <h4 style="margin: 0;"><i class="fas fa-file-alt"></i> Preview Laporan</h4>
            <div>
                <button onclick="printLaporan()" class="btn btn-light" style="border-radius: 8px; margin-right: 10px;">
                    <i class="fas fa-print"></i> Print
                </button>
                <form method="POST" action="ekspor.php" style="margin: 0; display: inline-block;">
                    <input type="hidden" name="daritanggal" value="<?php echo $daritanggal; ?>">
                    <input type="hidden" name="sampaitanggal" value="<?php echo $sampaitanggal; ?>">
                    <button type="submit" class="btn btn-success" style="border-radius: 8px;">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <!-- KOP SURAT -->
            <div style="text-align: center; margin-bottom: 30px; border-bottom: 3px solid #000; padding-bottom: 10px;">
                <h2 style="margin: 5px 0; font-size: 20px; font-weight: bold;">SMP FATAHILLAH</h2>
                <h3 style="margin: 3px 0; font-size: 16px; font-weight: normal;">NPSN: 20106954</h3>
                <p style="margin: 2px 0; font-size: 12px;">Jl. Ciputat Raya No. 5, Pondok Pinang</p>
                <p style="margin: 2px 0; font-size: 12px;">Kec. Kebayoran Lama, Kota Adm. Jakarta Selatan</p>
                <p style="margin: 2px 0; font-size: 12px;">Telp: (021) 7650979 | Email: smpfatahillahkebylama@yahoo.co.id</p>
            </div>

            <!-- JUDUL -->
            <div style="text-align: center; margin: 20px 0;">
                <h3 style="margin: 5px 0; font-size: 16px; font-weight: bold; text-decoration: underline;">LAPORAN PEMBAYARAN SPP</h3>
                <p style="margin-top: 10px;"><strong>Periode: <?php echo $dari; ?> s/d <?php echo $sampai; ?></strong></p>
            </div>

            <!-- TABEL -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead style="background: #4472C4; color: white;">
                        <tr>
                            <th class="text-center" width="40">No</th>
                            <th class="text-center" width="100">NISN</th>
                            <th>Nama Siswa</th>
                            <th class="text-center" width="80">Kelas</th>
                            <th class="text-center" width="100">Tanggal</th>
                            <th class="text-center" width="80">Bulan</th>
                            <th class="text-center" width="60">Tahun</th>
                            <th class="text-right" width="120">Jumlah</th>
                            <th class="text-center" width="100">Sumber</th>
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
                    
                    if(mysqli_num_rows($result) > 0){
                        while ($data = mysqli_fetch_assoc($result)){
                            // Cek jika kelas berubah
                            if($current_kelas != '' && $current_kelas != $data['nama_kelas']){
                                // Tampilkan subtotal kelas sebelumnya
                                ?>
                                <tr style="background: #D9E1F2; font-weight: bold;">
                                    <td colspan="7" class="text-right"><strong>SUBTOTAL <?php echo strtoupper($current_kelas); ?>:</strong></td>
                                    <td class="text-right"><strong>Rp <?php echo number_format($subtotal_kelas, 0, ',', '.'); ?></strong></td>
                                    <td class="text-center"><strong><?php echo $count_kelas; ?> Transaksi</strong></td>
                                    <td></td>
                                </tr>
                                <tr style="height: 10px; background: #f8f9fa;">
                                    <td colspan="10"></td>
                                </tr>
                                <?php
                                // Reset subtotal
                                $subtotal_kelas = 0;
                                $count_kelas = 0;
                            }
                            
                            // Jika kelas baru, tampilkan header kelas
                            if($current_kelas != $data['nama_kelas']){
                                ?>
                                <tr style="background: #4472C4; color: white;">
                                    <td colspan="10" style="font-weight: bold; font-size: 14px; padding: 12px;">
                                        <i class="fas fa-graduation-cap"></i> KELAS <?php echo strtoupper($data['nama_kelas']); ?>
                                    </td>
                                </tr>
                                <?php
                                $current_kelas = $data['nama_kelas'];
                            }
                            
                            $total_pembayaran += $data['jumlah_bayar'];
                            $subtotal_kelas += $data['jumlah_bayar'];
                            $count_kelas++;
                            
                            $bulan_array = array(
                                'januari' => 'Januari', 'februari' => 'Februari', 'maret' => 'Maret',
                                'april' => 'April', 'mei' => 'Mei', 'juni' => 'Juni',
                                'juli' => 'Juli', 'agustus' => 'Agustus', 'september' => 'September',
                                'oktober' => 'Oktober', 'november' => 'November', 'desember' => 'Desember'
                            );
                            $bulan_dibayar = isset($bulan_array[strtolower($data['bulan_dibayar'])]) ? 
                                            $bulan_array[strtolower($data['bulan_dibayar'])] : 
                                            ucfirst($data['bulan_dibayar']);
                            
                            $sumber_dana_text = '';
                            if($data['sumber_dana'] == 'kjp_penuh'){
                                $sumber_dana_text = '<span class="badge badge-success">KJP Penuh</span>';
                            } elseif($data['sumber_dana'] == 'kjp_sebagian'){
                                $sumber_dana_text = '<span class="badge badge-info">KJP Sebagian</span>';
                            } else {
                                $sumber_dana_text = '<span class="badge badge-primary">Tunai</span>';
                            }
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $no; ?></td>
                                <td class="text-center"><?php echo $data['nisn']; ?></td>
                                <td><?php echo $data['nama']; ?></td>
                                <td class="text-center"><?php echo $data['nama_kelas']; ?></td>
                                <td class="text-center"><?php echo date('d/m/Y', strtotime($data['tgl_bayar'])); ?></td>
                                <td class="text-center"><?php echo $bulan_dibayar; ?></td>
                                <td class="text-center"><?php echo $data['tahun_dibayar']; ?></td>
                                <td class="text-right"><strong>Rp <?php echo number_format($data['jumlah_bayar'], 0, ',', '.'); ?></strong></td>
                                <td class="text-center"><?php echo $sumber_dana_text; ?></td>
                                <td><?php echo $data['nama_petugas']; ?></td>
                            </tr>
                        <?php
                            $no++;
                        }
                        
                        // Tampilkan subtotal kelas terakhir
                        if($current_kelas != ''){
                            ?>
                            <tr style="background: #D9E1F2; font-weight: bold;">
                                <td colspan="7" class="text-right"><strong>SUBTOTAL <?php echo strtoupper($current_kelas); ?>:</strong></td>
                                <td class="text-right"><strong>Rp <?php echo number_format($subtotal_kelas, 0, ',', '.'); ?></strong></td>
                                <td class="text-center"><strong><?php echo $count_kelas; ?> Transaksi</strong></td>
                                <td></td>
                            </tr>
                            <?php
                        }
                        ?>
                        <tr style="height: 10px; background: #f8f9fa;">
                            <td colspan="10"></td>
                        </tr>
                        <tr style="background: #FFE699; font-weight: bold;">
                            <td colspan="7" class="text-right"><strong>TOTAL PEMBAYARAN:</strong></td>
                            <td class="text-right"><strong>Rp <?php echo number_format($total_pembayaran, 0, ',', '.'); ?></strong></td>
                            <td colspan="2"></td>
                        </tr>
                        <tr style="background: #E7E6E6; font-weight: bold;">
                            <td colspan="7" class="text-right"><strong>JUMLAH TRANSAKSI:</strong></td>
                            <td class="text-center"><strong><?php echo ($no - 1); ?> Transaksi</strong></td>
                            <td colspan="2"></td>
                        </tr>
                        <?php
                    } else {
                        echo "<tr><td colspan='10' class='text-center'>
                                <div class='alert alert-warning' style='margin: 20px;'>
                                    <i class='fas fa-exclamation-triangle'></i> Tidak ada data transaksi pada periode tersebut
                                </div>
                              </td></tr>";
                    }
                    ?>
                    </tbody>
                </table>
            </div>

            <!-- TTD -->
            <div style="margin-top: 40px; text-align: right; padding-right: 50px;">
                <p>Jakarta Selatan, <?php echo date('d F Y'); ?></p>
                <p><strong>Kepala Sekolah</strong></p>
                <div style="height: 60px;"></div>
                <p><strong><u>(...........................)</u></strong></p>
                <p>NIP. ................................</p>
            </div>
        </div>
    </div>
    
    <?php } ?>
</div>

<script>
function printLaporan() {
    window.print();
}
</script>

<style>
@media print {
    .sidebar, .top-header, .btn, .alert-info, .card-header > div {
        display: none !important;
    }
    
    .container-fluid {
        margin-left: 0 !important;
        padding: 0 !important;
        max-width: 100% !important;
    }
    
    .card {
        box-shadow: none !important;
        border: none !important;
    }
    
    .card-body {
        padding: 20px !important;
    }
    
    table {
        page-break-inside: auto;
    }
    
    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }
    
    thead {
        display: table-header-group;
    }
    
    .badge {
        border: 1px solid #000 !important;
        padding: 2px 8px !important;
    }
}
</style>

<?php include('admin/includes/footer.php'); ?>
