<?php
session_start();
include('../koneksi.php');

// Cek apakah user sudah login sebagai siswa
if(!isset($_SESSION['level']) || $_SESSION['level'] != 'siswa'){
    header("location:../login_siswa.php?pesan=belummasuk");
    exit();
}

$nisn = $_SESSION['username'];

// Ambil data siswa
$query_siswa = "SELECT s.*, k.nama_kelas, sp.tahun, sp.nominal 
                FROM siswa s
                JOIN kelas k ON s.id_kelas = k.id_kelas
                JOIN spp sp ON s.id_spp = sp.id_spp
                WHERE s.nisn = '$nisn'";
$result_siswa = mysqli_query($koneksi, $query_siswa);
$data_siswa = mysqli_fetch_assoc($result_siswa);

if(!$data_siswa){
    echo "<script>alert('Data siswa tidak ditemukan!');window.location='../login_siswa.php';</script>";
    exit();
}

// Include file dari dashboard siswa yang sudah ada
include('koneksi.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Pembayaran - Siswa</title>
    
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
        
        body.dark-mode .history-card {
            background: #16213e;
            color: #e0e0e0;
            border-left-color: #667eea;
        }
        
        body.dark-mode .history-card.deleted {
            background: #2d1a1f;
            border-left-color: #d63031;
        }
        
        body.dark-mode .history-header {
            border-bottom-color: #2d4a6e;
        }
        
        body.dark-mode .history-title,
        body.dark-mode .history-value {
            color: #e0e0e0;
        }
        
        body.dark-mode .history-label {
            color: #7f8c8d;
        }
        
        body.dark-mode .alert-info-custom {
            background: linear-gradient(135deg, #4a5f8a 0%, #5a4a7a 100%);
        }
        
        body.dark-mode .alert-warning {
            background: #4a3c0f;
            color: #ffd89b;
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
            max-width: calc(100vw - 250px);
            box-sizing: border-box;
        }
        
        .header-info h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        
        .header-info p {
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
            white-space: nowrap;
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
            box-sizing: border-box;
            overflow-x: hidden;
            width: calc(100vw - 250px);
        }
        
        /* History Card */
        .history-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-left: 4px solid #667eea;
            transition: all 0.3s;
            width: 100%;
            box-sizing: border-box;
        }
        
        .history-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        
        .history-card.deleted {
            border-left-color: #d63031;
            background: #fff5f5;
        }
        
        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .history-title {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            flex: 1;
            min-width: 0;
        }
        
        .history-body {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            width: 100%;
        }
        
        .history-item {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        
        .history-label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .history-value {
            font-size: 14px;
            color: #333;
            font-weight: 600;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .badge-status {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-aktif {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-dihapus {
            background: #f8d7da;
            color: #721c24;
        }
        
        .alert-info-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            width: 100%;
            box-sizing: border-box;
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
                width: 100vw;
                max-width: 100vw;
            }
            
            .container-fluid {
                padding: 15px;
            }
            
            .history-body {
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
                <a href="dashboard.php">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="history_pembayaran.php" class="active">
                    <i class="fas fa-history"></i>
                    <span>History Pembayaran</span>
                </a>
            </li>
        </ul>
        
        <div style="padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.5); font-size: 12px; position: absolute; bottom: 0; width: 100%;">
            <strong style="color: white; display: block; margin-bottom: 5px;"><?php echo $data_siswa['nama_kelas']; ?></strong>
            <span>Tahun Ajaran <?php echo $data_siswa['tahun']; ?></span>
        </div>
    </div>
    
    <!-- Header -->
    <div class="top-header">
        <div class="header-info">
            <h2>History Pembayaran SPP</h2>
            <p><?php echo $data_siswa['nama_kelas']; ?> - Tahun Ajaran <?php echo $data_siswa['tahun']; ?></p>
        </div>
        <div>
            <a href="../logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container-fluid">
        <!-- Alert Info -->
        <div class="alert-info-custom">
            <i class="fas fa-shield-alt"></i> <strong>Bukti Resmi Transaksi:</strong> History pembayaran ini tersimpan permanen dan tidak dapat dihapus oleh siapapun, termasuk admin. Data ini adalah bukti sah pembayaran Anda.
        </div>
        
        <!-- History Cards -->
        <?php
        $query_history = "SELECT * FROM history_pembayaran 
                         WHERE nisn = '$nisn' 
                         ORDER BY waktu_input DESC";
        $result_history = mysqli_query($koneksi, $query_history);
        
        if(mysqli_num_rows($result_history) > 0){
            while($history = mysqli_fetch_assoc($result_history)){
                $status_class = $history['status_data'] == 'aktif' ? 'aktif' : 'dihapus';
                $status_badge = $history['status_data'] == 'aktif' ? 'badge-aktif' : 'badge-dihapus';
                $status_text = $history['status_data'] == 'aktif' ? 'Aktif' : 'Dihapus';
                $icon = $history['status_data'] == 'aktif' ? 'fa-check-circle' : 'fa-times-circle';
                $card_class = $history['status_data'] == 'dihapus' ? 'deleted' : '';
                
                $waktu = date('d/m/Y H:i', strtotime($history['waktu_input']));
                
                $bulan_array = array(
                    'januari' => 'Januari', 'februari' => 'Februari', 'maret' => 'Maret',
                    'april' => 'April', 'mei' => 'Mei', 'juni' => 'Juni',
                    'juli' => 'Juli', 'agustus' => 'Agustus', 'september' => 'September',
                    'oktober' => 'Oktober', 'november' => 'November', 'desember' => 'Desember'
                );
                $bulan_dibayar = isset($bulan_array[strtolower($history['bulan_dibayar'])]) ? 
                                $bulan_array[strtolower($history['bulan_dibayar'])] : 
                                ucfirst($history['bulan_dibayar']);
                
                echo '<div class="history-card ' . $card_class . '">
                        <div class="history-header">
                            <div class="history-title">
                                <i class="fas fa-calendar-alt" style="color: #667eea;"></i> ' . $bulan_dibayar . ' ' . $history['tahun_dibayar'] . '
                            </div>
                            <span class="badge-status ' . $status_badge . '">
                                <i class="fas ' . $icon . '"></i> ' . $status_text . '
                            </span>
                        </div>
                        <div class="history-body">
                            <div class="history-item">
                                <span class="history-label">Waktu Input</span>
                                <span class="history-value">' . $waktu . '</span>
                            </div>
                            <div class="history-item">
                                <span class="history-label">Jumlah Bayar</span>
                                <span class="history-value" style="color: #667eea;">Rp ' . number_format($history['jumlah_bayar'], 0, ',', '.') . '</span>
                            </div>
                            <div class="history-item">
                                <span class="history-label">Sumber Dana</span>
                                <span class="history-value">' . ucwords(str_replace('_', ' ', $history['sumber_dana'])) . '</span>
                            </div>
                            <div class="history-item">
                                <span class="history-label">Diinput Oleh</span>
                                <span class="history-value">' . $history['nama_petugas'] . '</span>
                            </div>';
                
                if($history['status_data'] == 'dihapus' && $history['waktu_dihapus']){
                    $waktu_hapus = date('d/m/Y H:i', strtotime($history['waktu_dihapus']));
                    echo '<div class="history-item">
                            <span class="history-label">Dihapus Pada</span>
                            <span class="history-value" style="color: #d63031;">' . $waktu_hapus . '</span>
                          </div>';
                }
                
                echo '  </div>
                      </div>';
            }
        } else {
            echo '<div class="alert alert-warning" style="border-radius: 12px; padding: 20px;">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Belum ada history pembayaran</strong><br>
                    <small>History akan muncul setelah Anda melakukan pembayaran SPP</small>
                  </div>';
        }
        ?>
    </div>
    
    <!-- Dark Mode Toggle Button -->
    <button class="dark-mode-toggle" onclick="toggleDarkMode()" title="Toggle Dark Mode">
        <i class="fas fa-moon" id="darkModeIcon"></i>
    </button>
    
    <!-- Bootstrap JS -->
    <script src="bootstrap/jquery-3.3.1.min.js"></script>
    <script src="bootstrap/bootstrap.min.js"></script>
    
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
