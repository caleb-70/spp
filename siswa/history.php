<?php
    // File ini sudah tidak digunakan, redirect ke dashboard
    header("location:dashboard.php");
    exit();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Tagihan & History SPP</title>
</head>
<body>
    <?php
    include ('tampilan/header.php');
    include ('tampilan/footer.php');
    include ('tampilan/sidebar.php');
    ?>

    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1><i class="fas fa-wallet"></i> Tagihan & History Pembayaran SPP</h1>
            </div>
        
        <?php 
        // Cek apakah kolom status_kjp sudah ada
        $check_column = mysqli_query($koneksi, "SHOW COLUMNS FROM siswa LIKE 'status_kjp'");
        $kjp_exists = mysqli_num_rows($check_column) > 0;
        
        // Ambil data siswa yang login
        if($kjp_exists){
            $query_siswa = mysqli_query($koneksi, "SELECT s.*, sp.nominal, sp.tahun, k.nama_kelas,
                                                   COALESCE(s.status_kjp, 'tidak') as status_kjp,
                                                   s.nomor_kjp
                                                   FROM siswa s 
                                                   JOIN spp sp ON s.id_spp = sp.id_spp 
                                                   JOIN kelas k ON s.id_kelas = k.id_kelas 
                                                   WHERE s.nisn='$nisn_login'");
        } else {
            $query_siswa = mysqli_query($koneksi, "SELECT s.*, sp.nominal, sp.tahun, k.nama_kelas,
                                                   'tidak' as status_kjp,
                                                   NULL as nomor_kjp
                                                   FROM siswa s 
                                                   JOIN spp sp ON s.id_spp = sp.id_spp 
                                                   JOIN kelas k ON s.id_kelas = k.id_kelas 
                                                   WHERE s.nisn='$nisn_login'");
        }
        $data_siswa = mysqli_fetch_array($query_siswa);
        
        if($data_siswa){
            // Hitung statistik
            $nominal_spp = $data_siswa['nominal'];
            $status_kjp = $data_siswa['status_kjp'];
            
            // Adjust nominal berdasarkan KJP
            if($status_kjp == 'penuh'){
                $nominal_bayar = 0;
            } elseif($status_kjp == 'sebagian'){
                $nominal_bayar = $nominal_spp / 2; // Asumsi subsidi 50%
            } else {
                $nominal_bayar = $nominal_spp;
            }
            
            // Hitung total sudah bayar dan belum bayar
            $query_count = mysqli_query($koneksi, "SELECT COUNT(*) as total_bayar FROM pembayaran WHERE nisn='$nisn_login'");
            $count_data = mysqli_fetch_array($query_count);
            $total_bulan_bayar = $count_data['total_bayar'];
            $total_bulan_belum = 12 - $total_bulan_bayar;
            
            $query_sum = mysqli_query($koneksi, "SELECT SUM(jumlah_bayar) as total_dibayar FROM pembayaran WHERE nisn='$nisn_login'");
            $sum_data = mysqli_fetch_array($query_sum);
            $total_dibayar = $sum_data['total_dibayar'] ? $sum_data['total_dibayar'] : 0;
            $total_tagihan = $nominal_bayar * $total_bulan_belum;
        ?>
        
        <!-- Info Cards - Ringkasan -->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-card">
                    <div class="info-card-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="info-card-title">Nama Siswa</div>
                    <div class="info-card-value" style="font-size: 20px;"><?php echo $data_siswa['nama']; ?></div>
                    <div class="info-card-subtitle"><?php echo $data_siswa['nama_kelas']; ?></div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-card">
                    <div class="info-card-icon" style="background: linear-gradient(135deg, #00d4a1 0%, #00a67e 100%);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="info-card-title">Sudah Dibayar</div>
                    <div class="info-card-value"><?php echo $total_bulan_bayar; ?> Bulan</div>
                    <div class="info-card-subtitle">Rp <?php echo number_format($total_dibayar, 0, ',', '.'); ?></div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-card">
                    <div class="info-card-icon" style="background: linear-gradient(135deg, #ffa502 0%, #ff7f00 100%);">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="info-card-title">Belum Dibayar</div>
                    <div class="info-card-value"><?php echo $total_bulan_belum; ?> Bulan</div>
                    <div class="info-card-subtitle">Rp <?php echo number_format($total_tagihan, 0, ',', '.'); ?></div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-card">
                    <div class="info-card-icon" style="background: linear-gradient(135deg, #7b2ff7 0%, #5a1fb7 100%);">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="info-card-title">SPP Per Bulan</div>
                    <div class="info-card-value" style="font-size: 24px;">Rp <?php echo number_format($nominal_bayar, 0, ',', '.'); ?></div>
                    <?php if($status_kjp != 'tidak'){ ?>
                        <div class="info-card-subtitle">
                            <span class="badge badge-success">
                                <i class="fas fa-gift"></i> KJP <?php echo ucfirst($status_kjp); ?>
                            </span>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- Data Siswa Detail -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-info">
                        <h4><i class="fas fa-id-card"></i> Informasi Siswa</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="180"><strong>NISN</strong></td>
                                        <td>: <?php echo $data_siswa['nisn']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>NIS</strong></td>
                                        <td>: <?php echo $data_siswa['nis']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nama Lengkap</strong></td>
                                        <td>: <?php echo $data_siswa['nama']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kelas</strong></td>
                                        <td>: <?php echo $data_siswa['nama_kelas']; ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="180"><strong>Tahun Ajaran</strong></td>
                                        <td>: <?php echo $data_siswa['tahun']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>SPP Per Bulan</strong></td>
                                        <td>: Rp <?php echo number_format($nominal_spp, 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php if($status_kjp != 'tidak'){ ?>
                                    <tr>
                                        <td><strong>Status KJP</strong></td>
                                        <td>: <span class="badge badge-success">KJP <?php echo ucfirst($status_kjp); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nomor KJP</strong></td>
                                        <td>: <?php echo $data_siswa['nomor_kjp']; ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Bayar Per Bulan</strong></td>
                                        <td>: Rp <?php echo number_format($nominal_bayar, 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php } ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tagihan Belum Dibayar -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h4><i class="fas fa-exclamation-triangle"></i> Tagihan Belum Dibayar</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        // Daftar bulan
                        $bulan_list = array(
                            'januari', 'februari', 'maret', 'april', 'mei', 'juni',
                            'juli', 'agustus', 'september', 'oktober', 'november', 'desember'
                        );
                        
                        // Ambil tahun SPP siswa
                        $tahun_spp = $data_siswa['tahun'];
                        
                        // Ambil bulan yang sudah dibayar
                        $query_bayar = mysqli_query($koneksi, "SELECT bulan_dibayar, tahun_dibayar 
                                                               FROM pembayaran 
                                                               WHERE nisn='$nisn_login'");
                        $bulan_dibayar = array();
                        while($row = mysqli_fetch_array($query_bayar)){
                            $bulan_dibayar[] = strtolower($row['bulan_dibayar']) . '_' . $row['tahun_dibayar'];
                        }
                        
                        // Tampilkan tagihan belum dibayar
                        $ada_tagihan = false;
                        echo '<div class="table-responsive">';
                        echo '<table class="table table-striped">';
                        echo '<thead>
                                <tr>
                                    <th width="80">No</th>
                                    <th>Bulan</th>
                                    <th>Tahun</th>
                                    <th>Jumlah Tagihan</th>
                                    <th width="150">Status</th>
                                </tr>
                              </thead>
                              <tbody>';
                        
                        $no = 1;
                        foreach($bulan_list as $bulan){
                            $key = $bulan . '_' . $tahun_spp;
                            if(!in_array($key, $bulan_dibayar)){
                                $ada_tagihan = true;
                                echo "<tr>
                                        <td>$no</td>
                                        <td><strong>" . ucfirst($bulan) . "</strong></td>
                                        <td>$tahun_spp</td>
                                        <td><strong>Rp " . number_format($nominal_bayar, 0, ',', '.') . "</strong></td>
                                        <td>
                                            <span class='badge badge-warning'>
                                                <i class='fas fa-clock'></i> Belum Dibayar
                                            </span>
                                        </td>
                                      </tr>";
                                $no++;
                            }
                        }
                        
                        if(!$ada_tagihan){
                            echo "<tr><td colspan='5'>
                                    <div class='alert alert-success' style='margin: 0;'>
                                        <i class='fas fa-check-circle'></i> 
                                        <strong>Selamat!</strong> Semua tagihan SPP sudah lunas untuk tahun ajaran ini.
                                    </div>
                                  </td></tr>";
                        } else {
                            echo "<tr style='background: #fff3cd;'>
                                    <td colspan='3'><strong>TOTAL TAGIHAN</strong></td>
                                    <td><strong style='color: #ff7f00; font-size: 16px;'>Rp " . number_format($total_tagihan, 0, ',', '.') . "</strong></td>
                                    <td></td>
                                  </tr>";
                        }
                        
                        echo '</tbody></table>';
                        echo '</div>';
                        
                        if($ada_tagihan){
                            echo '<div class="alert alert-warning" style="margin-top: 20px; margin-bottom: 0;">
                                    <i class="fas fa-info-circle"></i> 
                                    <strong>Cara Bayar:</strong> Silakan datang ke sekolah dan bayar ke petugas. Setelah pembayaran, data akan otomatis terupdate di sistem ini.
                                  </div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- History Pembayaran -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-success">
                        <h4><i class="fas fa-history"></i> History Pembayaran</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead> 
                                    <tr>
                                        <th width="80">No</th>
                                        <th>Tanggal Bayar</th>
                                        <th>Bulan/Tahun</th>
                                        <th>Jumlah Dibayar</th>
                                        <th>Sumber Dana</th>
                                        <th width="120">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Cek apakah kolom sumber_dana ada
                                    $check_sumber = mysqli_query($koneksi, "SHOW COLUMNS FROM pembayaran LIKE 'sumber_dana'");
                                    $sumber_exists = mysqli_num_rows($check_sumber) > 0;
                                    
                                    if($sumber_exists){
                                        $query_history = mysqli_query($koneksi, "SELECT p.*, 
                                                                                 COALESCE(p.sumber_dana, 'tunai') as sumber_dana
                                                                                 FROM pembayaran p
                                                                                 WHERE p.nisn='$nisn_login' 
                                                                                 ORDER BY p.tgl_bayar DESC");
                                    } else {
                                        $query_history = mysqli_query($koneksi, "SELECT p.*, 
                                                                                 'tunai' as sumber_dana
                                                                                 FROM pembayaran p
                                                                                 WHERE p.nisn='$nisn_login' 
                                                                                 ORDER BY p.tgl_bayar DESC");
                                    }
                                    
                                    if(mysqli_num_rows($query_history) > 0){
                                        $no = 1;
                                        while($row = mysqli_fetch_array($query_history)){
                                            $sumber = $row['sumber_dana'];
                                            $sumber_text = '';
                                            if($sumber == 'kjp_penuh'){
                                                $sumber_text = '<span class="badge badge-success"><i class="fas fa-gift"></i> KJP Penuh</span>';
                                            } elseif($sumber == 'kjp_sebagian'){
                                                $sumber_text = '<span class="badge badge-info"><i class="fas fa-gift"></i> KJP Sebagian</span>';
                                            } else {
                                                $sumber_text = '<span class="badge badge-primary"><i class="fas fa-money-bill"></i> Tunai</span>';
                                            }
                                            
                                            echo "<tr>
                                                    <td>$no</td>
                                                    <td>" . date('d/m/Y', strtotime($row['tgl_bayar'])) . "</td>
                                                    <td><strong>" . ucfirst($row['bulan_dibayar']) . " {$row['tahun_dibayar']}</strong></td>
                                                    <td><strong>Rp " . number_format($row['jumlah_bayar'], 0, ',', '.') . "</strong></td>
                                                    <td>$sumber_text</td>
                                                    <td><span class='badge badge-success'><i class='fas fa-check'></i> Lunas</span></td>
                                                  </tr>";
                                            $no++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='6'>
                                                <div class='empty-state'>
                                                    <i class='fas fa-inbox'></i>
                                                    <h4>Belum Ada History Pembayaran</h4>
                                                    <p>Silakan lakukan pembayaran SPP di sekolah</p>
                                                </div>
                                              </td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php 
        } else {
            echo "<div class='alert alert-danger'>
                    <i class='fas fa-exclamation-triangle'></i> 
                    <strong>Error!</strong> Data siswa tidak ditemukan di database.
                  </div>";
        }
        ?>
        
        </section>
    </div>
</body>
</html>