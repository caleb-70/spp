<?php
    // Cek apakah session sudah dimulai
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    include('koneksi.php');
    
    // Cek apakah user sudah login sebagai siswa
    if(!isset($_SESSION['level']) || $_SESSION['level'] != 'siswa'){
        header("location:index.php?pesan=belummasuk");
        exit();
    }
    
    // Ambil NISN dari session username
    $nisn_login = $_SESSION['username'];
    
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
            $nominal_bayar = $nominal_spp / 2;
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
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - SPP</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="assets/fontawesome-free/css/all.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        /* Dark Mode */
        body.dark-mode {
            background: #1a1a2e;
            color: #e0e0e0;
        }
        
        body.dark-mode .content-card {
            background: #16213e;
            color: #e0e0e0;
        }
        
        body.dark-mode .content-card-header {
            background: linear-gradient(135deg, #4a5f8a 0%, #5a4a7a 100%);
        }
        
        body.dark-mode .content-card-header.success {
            background: linear-gradient(135deg, #0d7a6a 0%, #2a9f7d 100%);
        }
        
        body.dark-mode .summary-card {
            background: #16213e;
            color: #e0e0e0;
        }
        
        body.dark-mode .summary-content h3,
        body.dark-mode .summary-content p {
            color: #e0e0e0;
        }
        
        body.dark-mode .table-modern {
            color: #e0e0e0;
        }
        
        body.dark-mode .table-modern thead th {
            background: #0f3460;
            color: #e0e0e0;
        }
        
        body.dark-mode .table-modern tbody td {
            border-bottom-color: #2d4a6e;
        }
        
        body.dark-mode .table-modern tbody tr:hover {
            background: #1f2f4d;
        }
        
        body.dark-mode .total-row {
            background: #4a3c0f !important;
        }
        
        body.dark-mode .alert-success-custom {
            background: #0f4a2d;
            color: #9bffc8;
            border-left-color: #2d6e4a;
        }
        
        body.dark-mode .alert-info-custom {
            background: #0f3460;
            color: #a8d8ff;
            border-left-color: #2d4a6e;
        }
        
        body.dark-mode .alert-danger-custom {
            background: #4a0f1e;
            color: #ff9bb0;
            border-left-color: #6e2d3c;
        }
        
        body.dark-mode .empty-state-custom {
            color: #7f8c8d;
        }
        
        /* Dark Mode Toggle Button */
        .dark-mode-toggle {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-size: 22px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            z-index: 998;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .dark-mode-toggle:hover {
            transform: scale(1.1) rotate(15deg);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.6);
        }
        
        .dark-mode-toggle:active {
            transform: scale(0.95);
        }
        
        body.dark-mode .dark-mode-toggle {
            background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #0f0f1e 100%);
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-brand {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 15px;
            text-align: center;
            color: white;
        }
        
        .sidebar-brand h3 {
            margin: 0 0 5px 0;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
        }
        
        .sidebar-brand p {
            margin: 0;
            font-size: 12px;
            opacity: 0.9;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }
        
        .sidebar-menu li {
            margin: 5px 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(102, 126, 234, 0.2);
            color: #ffffff;
            border-left-color: #667eea;
        }
        
        .sidebar-menu a i {
            margin-right: 12px;
            font-size: 18px;
            width: 25px;
            text-align: center;
            color: #667eea;
        }
        
        .sidebar-user {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
        }
        
        .sidebar-user strong {
            color: white;
            display: block;
            margin-bottom: 5px;
        }
        
        /* Header */
        .top-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-left: 250px;
            width: calc(100vw - 250px);
            box-sizing: border-box;
        }
        
        .student-info h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        
        .student-info p {
            margin: 5px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
            color: white;
            text-decoration: none;
        }
        
        /* Container */
        .container-fluid {
            padding: 20px;
            margin-left: 250px;
            max-width: calc(100vw - 250px);
            overflow-x: hidden;
            box-sizing: border-box;
        }
        
        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
            width: 100%;
        }
        
        .summary-card {
            background: white;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
            min-width: 0;
        }
        
        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }
        
        .summary-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: white;
            flex-shrink: 0;
        }
        
        .summary-card.success .summary-icon {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .summary-card.warning .summary-icon {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .summary-card.info .summary-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .summary-card.primary .summary-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .summary-content {
            flex: 1;
            min-width: 0;
        }
        
        .summary-content h3 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #333;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .summary-content p {
            margin: 5px 0;
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .summary-amount {
            font-size: 11px;
            color: #666;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .badge-kjp {
            display: inline-block;
            background: #11998e;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        
        /* Content Card */
        .content-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            overflow: hidden;
            width: 100%;
            box-sizing: border-box;
        }
        
        .content-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            font-weight: 600;
            font-size: 16px;
        }
        
        .content-card-header h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }
        
        .content-card-header.success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        
        .content-card-body {
            padding: 20px;
        }
        
        /* Table */
        .table-modern {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table-modern thead th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .table-modern tbody td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        
        .table-modern tbody tr:hover {
            background: #f8f9fa;
        }
        
        .total-row {
            background: #fff3cd !important;
            font-weight: 600;
        }
        
        /* Badge Status */
        .badge-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-status.success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-status.warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-status.info {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .badge-status.primary {
            background: #cce5ff;
            color: #004085;
        }
        
        /* Alerts */
        .alert-success-custom {
            background: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
        }
        
        .alert-info-custom {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px 20px;
            border-radius: 8px;
            border-left: 4px solid #17a2b8;
            margin-top: 15px;
        }
        
        .alert-danger-custom {
            background: #f8d7da;
            color: #721c24;
            padding: 15px 20px;
            border-radius: 8px;
            border-left: 4px solid #dc3545;
        }
        
        .empty-state-custom {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        
        .empty-state-custom i {
            font-size: 60px;
            margin-bottom: 15px;
        }
        
        .empty-state-custom h4 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .empty-state-custom p {
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-250px);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .top-header,
            .container-fluid {
                margin-left: 0;
            }
            
            .container-fluid {
                padding: 15px;
            }
            
            .summary-cards {
                grid-template-columns: 1fr;
            }
            
            .top-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h3><?php echo $data_siswa['nama']; ?></h3>
            <p>NISN: <?php echo $data_siswa['nisn']; ?></p>
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php" class="active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="history_pembayaran.php">
                    <i class="fas fa-history"></i>
                    <span>History Pembayaran</span>
                </a>
            </li>
        </ul>
        <div class="sidebar-user">
            <strong><?php echo $data_siswa['nama_kelas']; ?></strong>
            <span>Tahun Ajaran <?php echo $data_siswa['tahun']; ?></span>
        </div>
    </div>
    
    <!-- Header -->
    <div class="top-header">
        <div class="student-info">
            <h2>Dashboard Siswa</h2>
            <p><?php echo $data_siswa['nama_kelas']; ?> • Tahun Ajaran <?php echo $data_siswa['tahun']; ?></p>
        </div>
        <div>
            <a href="logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container-fluid">
        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card success">
                <div class="summary-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="summary-content">
                    <h3><?php echo $total_bulan_bayar; ?> Bulan</h3>
                    <p>Sudah Dibayar</p>
                    <span class="summary-amount">Rp <?php echo number_format($total_dibayar, 0, ',', '.'); ?></span>
                </div>
            </div>
            
            <div class="summary-card warning">
                <div class="summary-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="summary-content">
                    <h3><?php echo $total_bulan_belum; ?> Bulan</h3>
                    <p>Belum Dibayar</p>
                    <span class="summary-amount">Rp <?php echo number_format($total_tagihan, 0, ',', '.'); ?></span>
                </div>
            </div>
            
            <div class="summary-card info">
                <div class="summary-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="summary-content">
                    <h3>Rp <?php echo number_format($nominal_bayar, 0, ',', '.'); ?></h3>
                    <p>SPP Per Bulan</p>
                    <?php if($status_kjp != 'tidak'){ ?>
                        <span class="badge-kjp">KJP <?php echo ucfirst($status_kjp); ?></span>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- Tagihan Belum Dibayar -->
        <div class="content-card">
            <div class="content-card-header">
                <h4><i class="fas fa-exclamation-triangle"></i> Tagihan Belum Dibayar</h4>
            </div>
            <div class="content-card-body">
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
                echo '<table class="table-modern">';
                echo '<thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Bulan</th>
                            <th>Tahun</th>
                            <th>Jumlah Tagihan</th>
                            <th width="120">Status</th>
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
                                    <span class='badge-status warning'>
                                        <i class='fas fa-clock'></i> Belum Dibayar
                                    </span>
                                </td>
                              </tr>";
                        $no++;
                    }
                }
                
                if(!$ada_tagihan){
                    echo "<tr><td colspan='5'>
                            <div class='alert-success-custom'>
                                <i class='fas fa-check-circle'></i> 
                                <strong>Selamat!</strong> Semua tagihan SPP sudah lunas.
                            </div>
                          </td></tr>";
                } else {
                    echo "<tr class='total-row'>
                            <td colspan='3'><strong>TOTAL TAGIHAN</strong></td>
                            <td><strong style='color: #f5576c; font-size: 16px;'>Rp " . number_format($total_tagihan, 0, ',', '.') . "</strong></td>
                            <td></td>
                          </tr>";
                }
                
                echo '</tbody></table>';
                
                if($ada_tagihan){
                    echo '<div class="alert-info-custom">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Cara Bayar:</strong> Silakan datang ke sekolah dan bayar ke petugas. Setelah pembayaran, data akan otomatis terupdate di sistem ini.
                          </div>';
                }
                ?>
            </div>
        </div>

        <!-- History Pembayaran -->
        <div class="content-card">
            <div class="content-card-header success">
                <h4><i class="fas fa-history"></i> History Pembayaran</h4>
            </div>
            <div class="content-card-body">
                <table class="table-modern">
                    <thead> 
                        <tr>
                            <th width="60">No</th>
                            <th>Waktu Input</th>
                            <th>Bulan/Tahun</th>
                            <th>Jumlah Dibayar</th>
                            <th>Sumber Dana</th>
                            <th width="100">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Cek apakah kolom sumber_dana ada
                        $check_sumber = mysqli_query($koneksi, "SHOW COLUMNS FROM pembayaran LIKE 'sumber_dana'");
                        $sumber_exists = mysqli_num_rows($check_sumber) > 0;
                        
                        if($sumber_exists){
                            $query_history = mysqli_query($koneksi, "SELECT p.*, 
                                                                     COALESCE(p.sumber_dana, 'tunai') as sumber_dana,
                                                                     COALESCE(p.created_at, p.tgl_bayar) as waktu_input
                                                                     FROM pembayaran p
                                                                     WHERE p.nisn='$nisn_login' 
                                                                     ORDER BY p.created_at DESC, p.tgl_bayar DESC");
                        } else {
                            $query_history = mysqli_query($koneksi, "SELECT p.*, 
                                                                     'tunai' as sumber_dana,
                                                                     p.tgl_bayar as waktu_input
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
                                    $sumber_text = '<span class="badge-status success"><i class="fas fa-gift"></i> KJP Penuh</span>';
                                } elseif($sumber == 'kjp_sebagian'){
                                    $sumber_text = '<span class="badge-status info"><i class="fas fa-gift"></i> KJP Sebagian</span>';
                                } else {
                                    $sumber_text = '<span class="badge-status primary"><i class="fas fa-money-bill"></i> Tunai</span>';
                                }
                                
                                echo "<tr>
                                        <td>$no</td>
                                        <td>" . date('d/m/Y H:i', strtotime($row['waktu_input'])) . "</td>
                                        <td><strong>" . ucfirst($row['bulan_dibayar']) . " {$row['tahun_dibayar']}</strong></td>
                                        <td><strong>Rp " . number_format($row['jumlah_bayar'], 0, ',', '.') . "</strong></td>
                                        <td>$sumber_text</td>
                                        <td><span class='badge-status success'><i class='fas fa-check'></i> Lunas</span></td>
                                      </tr>";
                                $no++;
                            }
                        } else {
                            echo "<tr><td colspan='6'>
                                    <div class='empty-state-custom'>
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
    
    <!-- Dark Mode Toggle Button -->
    <button class="dark-mode-toggle" onclick="toggleDarkMode()" title="Toggle Dark Mode">
        <i class="fas fa-moon" id="darkModeIcon"></i>
    </button>
    
    <script>
        // Dark Mode Toggle
        function toggleDarkMode() {
            const body = document.body;
            const icon = document.getElementById('darkModeIcon');
            
            body.classList.toggle('dark-mode');
            
            // Update icon
            if (body.classList.contains('dark-mode')) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
                localStorage.setItem('darkMode', 'enabled');
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
                localStorage.setItem('darkMode', 'disabled');
            }
        }
        
        // Load dark mode preference on page load
        document.addEventListener('DOMContentLoaded', function() {
            const darkMode = localStorage.getItem('darkMode');
            const icon = document.getElementById('darkModeIcon');
            
            if (darkMode === 'enabled') {
                document.body.classList.add('dark-mode');
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            }
        });
    </script>
</body>
</html>
