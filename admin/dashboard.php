<?php
    // Cek apakah session sudah dimulai
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    include('../koneksi.php');
    
    // Cek apakah user sudah login sebagai admin
    if(!isset($_SESSION['level']) || ($_SESSION['level'] != 'admin' && $_SESSION['level'] != 'petugas')){
        header("location:../index.php?pesan=belummasuk");
        exit();
    }
    
    $username = $_SESSION['username'];
    $level = $_SESSION['level'];
    
    // Hitung statistik
    $query_siswa = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa");
    $total_siswa = mysqli_fetch_array($query_siswa)['total'];
    
    $query_kelas = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kelas");
    $total_kelas = mysqli_fetch_array($query_kelas)['total'];
    
    $query_petugas = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM petugas WHERE level='petugas'");
    $total_petugas = mysqli_fetch_array($query_petugas)['total'];
    
    $query_pembayaran = mysqli_query($koneksi, "SELECT COUNT(*) as total, SUM(jumlah_bayar) as total_bayar FROM pembayaran");
    $data_pembayaran = mysqli_fetch_array($query_pembayaran);
    $total_transaksi = $data_pembayaran['total'];
    $total_pembayaran = $data_pembayaran['total_bayar'] ? $data_pembayaran['total_bayar'] : 0;
    
    // Include sidebar
    include('includes/sidebar.php');
?>

<style>
        /* Container */
        .container-fluid {
            padding: 20px;
            margin-left: 0;
            width: 100%;
            overflow-x: hidden;
            box-sizing: border-box;
        }
        
        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
            width: 100%;
            box-sizing: border-box;
        }
        
        .summary-card {
            background: white;
            border-radius: 10px;
            padding: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            min-width: 0;
            box-sizing: border-box;
        }
        
        .summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        
        .summary-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            flex-shrink: 0;
        }
        
        .summary-card.primary .summary-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        
        .summary-content {
            flex: 1;
            min-width: 0;
        }
        
        .summary-content h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #333;
            line-height: 1.2;
        }
        
        .summary-content p {
            margin: 2px 0 0 0;
            font-size: 10px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Content Card */
        .content-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            overflow: hidden;
            width: 100%;
            box-sizing: border-box;
        }
        
        .content-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 18px;
            font-weight: 600;
            font-size: 15px;
        }
        
        .content-card-header h4 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
        }
        
        .content-card-body {
            padding: 18px;
        }
        
        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }
        
        .action-btn:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
            text-decoration: none;
            color: #667eea;
        }
        
        .action-btn i {
            font-size: 20px;
            color: #667eea;
        }
        
        .action-btn-text {
            flex: 1;
        }
        
        .action-btn-text strong {
            display: block;
            font-size: 13px;
            margin-bottom: 2px;
        }
        
        .action-btn-text span {
            font-size: 11px;
            color: #999;
        }
        
        /* Responsive */
        @media (max-width: 1400px) {
            .summary-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 1200px) {
            .container-fluid {
                width: calc(100% - 250px);
            }
            
            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .container-fluid {
                margin-left: 0;
                width: 100%;
                padding: 15px;
            }
            
            .summary-cards,
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
        
        /* Ensure no horizontal scroll */
        body {
            overflow-x: hidden;
        }
        
        .main-content {
            overflow-x: hidden;
        }
        
        /* Dark Mode Support for Dashboard Content */
        body.dark-mode .summary-card {
            background: #16213e;
            color: #e0e0e0;
        }
        
        body.dark-mode .summary-content h3,
        body.dark-mode .summary-content p {
            color: #e0e0e0;
        }
        
        body.dark-mode .content-card {
            background: #16213e;
            color: #e0e0e0;
        }
        
        body.dark-mode .content-card-header {
            background: linear-gradient(135deg, #4a5f8a 0%, #5a4a7a 100%);
        }
        
        body.dark-mode .action-btn {
            background: #16213e;
            border-color: #2d4a6e;
            color: #e0e0e0;
        }
        
        body.dark-mode .action-btn:hover {
            background: #1f2f4d;
            border-color: #667eea;
            color: #667eea;
        }
        
        body.dark-mode .action-btn-text span {
            color: #7f8c8d;
        }
        
        /* Force Dark Mode Button Position */
        .dark-mode-toggle {
            position: fixed !important;
            bottom: 20px !important;
            right: 20px !important;
            width: 50px !important;
            height: 50px !important;
            font-size: 20px !important;
            z-index: 9999 !important;
        }
    </style>

    <!-- Dashboard Content -->
    <div class="container-fluid">
        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card primary">
                <div class="summary-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="summary-content">
                    <h3><?php echo $total_siswa; ?></h3>
                    <p>Total Siswa</p>
                </div>
            </div>
            
            <div class="summary-card success">
                <div class="summary-icon">
                    <i class="fas fa-chalkboard"></i>
                </div>
                <div class="summary-content">
                    <h3><?php echo $total_kelas; ?></h3>
                    <p>Total Kelas</p>
                </div>
            </div>
            
            <div class="summary-card warning">
                <div class="summary-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="summary-content">
                    <h3><?php echo $total_transaksi; ?></h3>
                    <p>Transaksi</p>
                </div>
            </div>
            
            <div class="summary-card info">
                <div class="summary-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="summary-content">
                    <h3>Rp <?php echo number_format($total_pembayaran/1000000, 1); ?>Jt</h3>
                    <p>Total Pembayaran</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="content-card">
            <div class="content-card-header">
                <h4><i class="fas fa-bolt"></i> Menu Cepat</h4>
            </div>
            <div class="content-card-body">
                <div class="quick-actions">
                    <?php if($level == 'admin'){ ?>
                    <a href="../siswa.php" class="action-btn">
                        <i class="fas fa-user-graduate"></i>
                        <div class="action-btn-text">
                            <strong>Kelola Siswa</strong>
                            <span>Tambah, edit, hapus data siswa</span>
                        </div>
                    </a>
                    
                    <a href="../kelas.php" class="action-btn">
                        <i class="fas fa-chalkboard"></i>
                        <div class="action-btn-text">
                            <strong>Kelola Kelas</strong>
                            <span>Manajemen data kelas</span>
                        </div>
                    </a>
                    
                    <a href="../spp.php" class="action-btn">
                        <i class="fas fa-database"></i>
                        <div class="action-btn-text">
                            <strong>Kelola SPP</strong>
                            <span>Atur nominal SPP</span>
                        </div>
                    </a>
                    <?php } ?>
                    
                    <a href="../transaksi.php" class="action-btn">
                        <i class="fas fa-money-check-alt"></i>
                        <div class="action-btn-text">
                            <strong>Input Pembayaran</strong>
                            <span>Catat transaksi pembayaran</span>
                        </div>
                    </a>
                    
                    <a href="../konfirmasi_petugas.php" class="action-btn">
                        <i class="fas fa-check-circle"></i>
                        <div class="action-btn-text">
                            <strong>Konfirmasi</strong>
                            <span>Verifikasi pembayaran</span>
                        </div>
                    </a>
                    
                    <a href="../laporan.php" class="action-btn">
                        <i class="fas fa-book"></i>
                        <div class="action-btn-text">
                            <strong>Laporan</strong>
                            <span>Cetak laporan pembayaran</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

<?php include('includes/footer.php'); ?>
