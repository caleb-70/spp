<?php
    // Cek apakah session sudah dimulai
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    // Cek apakah user sudah login
    if(!isset($_SESSION['level']) || ($_SESSION['level'] != 'admin' && $_SESSION['level'] != 'petugas')){
        header("location:../index.php?pesan=belummasuk");
        exit();
    }
    
    $username = $_SESSION['username'];
    $level = $_SESSION['level'];
    
    // Deteksi halaman aktif
    $current_page = basename($_SERVER['PHP_SELF']);
    
    // Deteksi apakah dipanggil dari folder admin/ atau root
    $is_admin_folder = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false);
    $base_path = $is_admin_folder ? '../' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo $base_path; ?>bootstrap/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/fontawesome-free/css/all.css">
    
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
        
        body.dark-mode .card,
        body.dark-mode .content-card {
            background: #16213e;
            color: #e0e0e0;
        }
        
        body.dark-mode .table {
            color: #e0e0e0;
        }
        
        body.dark-mode .table thead th {
            background: #0f3460;
            color: #e0e0e0;
        }
        
        body.dark-mode .table tbody tr {
            background: #16213e;
        }
        
        body.dark-mode .table tbody tr:hover {
            background: #1f2f4d;
        }
        
        body.dark-mode .table-striped tbody tr:nth-of-type(odd) {
            background: #1a2540;
        }
        
        body.dark-mode .form-control,
        body.dark-mode .modern-input {
            background: #0f3460;
            color: #e0e0e0;
            border-color: #2d4a6e;
        }
        
        body.dark-mode .form-control:focus,
        body.dark-mode .modern-input:focus {
            background: #16213e;
            color: #e0e0e0;
            border-color: #667eea;
        }
        
        body.dark-mode .alert-info {
            background: #0f3460;
            color: #a8d8ff;
            border-color: #2d4a6e;
        }
        
        body.dark-mode .alert-warning {
            background: #4a3c0f;
            color: #ffd89b;
            border-color: #6e5a2d;
        }
        
        body.dark-mode .alert-success {
            background: #0f4a2d;
            color: #9bffc8;
            border-color: #2d6e4a;
        }
        
        body.dark-mode .alert-danger {
            background: #4a0f1e;
            color: #ff9bb0;
            border-color: #6e2d3c;
        }
        
        /* Dark Mode - Table Text Readable */
        body.dark-mode .table {
            color: #e0e0e0;
        }
        
        body.dark-mode .table tbody td {
            color: #e0e0e0;
        }
        
        body.dark-mode .table thead th {
            color: #ffffff;
        }
        
        /* Button Alignment Fix */
        .btn-sm {
            min-width: 60px;
            margin-right: 5px;
            margin-bottom: 0;
            padding: 5px 10px;
            display: inline-block;
            text-align: center;
            white-space: nowrap;
        }
        
        .btn-sm:last-child {
            margin-right: 0;
        }
        
        /* Table Action Column */
        table td {
            white-space: nowrap;
        }
        
        table td .btn-sm {
            vertical-align: middle;
        }
        
        /* Dark Mode Toggle Button */
        .dark-mode-toggle {
            position: fixed !important;
            bottom: 20px !important;
            right: 20px !important;
            width: 50px !important;
            height: 50px !important;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-size: 20px !important;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            z-index: 998;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .dark-mode-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        .dark-mode-toggle:active {
            transform: scale(0.95);
        }
        
        body.dark-mode .dark-mode-toggle {
            background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
        }
        
        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
        }
        
        .mobile-menu-toggle:hover {
            transform: scale(1.05);
        }
        
        .mobile-menu-toggle i {
            font-size: 20px;
        }
        
        /* Overlay untuk mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        
        .sidebar-overlay.active {
            display: block;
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
            transition: transform 0.3s ease;
        }
        
        .sidebar-brand {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 15px;
            text-align: center;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        
        .sidebar-logo {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            padding: 5px;
        }
        
        .sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .sidebar-logo-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: bold;
            color: white;
        }
        
        .sidebar-brand-text {
            text-align: center;
        }
        
        .sidebar-brand h3 {
            margin: 0 0 2px 0;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
        }
        
        .sidebar-brand p {
            margin: 0;
            font-size: 9px;
            opacity: 0.9;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 10px 0;
        }
        
        .menu-group {
            margin-bottom: 15px;
        }
        
        .menu-group-title {
            padding: 6px 20px;
            font-size: 10px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        
        .sidebar-menu li {
            margin: 1px 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 8px 20px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            font-size: 13px;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(102, 126, 234, 0.2);
            color: #ffffff;
            border-left-color: #667eea;
        }
        
        .sidebar-menu a i {
            margin-right: 10px;
            font-size: 14px;
            width: 18px;
            text-align: center;
            color: #667eea;
        }
        
        .sidebar-user {
            padding: 15px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 11px;
            text-align: center;
        }
        
        .sidebar-user strong {
            color: white;
            display: block;
            margin-bottom: 3px;
            font-size: 12px;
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
        
        /* User Profile Dropdown */
        .user-profile {
            position: relative;
        }
        
        .user-profile-toggle {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 8px;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        .user-profile-toggle:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.05);
        }
        
        .user-profile-dropdown {
            position: absolute;
            top: 55px;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            min-width: 220px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1001;
            overflow: hidden;
        }
        
        .user-profile-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .user-profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .user-profile-avatar {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 28px;
            border: 3px solid rgba(255,255,255,0.5);
        }
        
        .user-profile-name {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .user-profile-role {
            font-size: 12px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .user-profile-menu {
            padding: 10px 0;
        }
        
        .user-profile-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .user-profile-menu a:hover {
            background: #f8f9fa;
            color: #667eea;
        }
        
        .user-profile-menu a i {
            font-size: 16px;
            width: 20px;
            text-align: center;
            color: #667eea;
        }
        
        .user-profile-menu .logout-btn {
            color: #dc3545;
            border-top: 1px solid #e9ecef;
        }
        
        .user-profile-menu .logout-btn:hover {
            background: #fff5f5;
            color: #dc3545;
        }
        
        .user-profile-menu .logout-btn i {
            color: #dc3545;
        }
        
        body.dark-mode .user-profile-dropdown {
            background: #16213e;
        }
        
        body.dark-mode .user-profile-menu a {
            color: #e0e0e0;
        }
        
        body.dark-mode .user-profile-menu a:hover {
            background: #1f2f4d;
        }
        
        body.dark-mode .user-profile-menu .logout-btn:hover {
            background: #4a0f1e;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 0;
            min-height: calc(100vh - 80px);
            max-width: calc(100vw - 250px);
            box-sizing: border-box;
        }
        
        /* Responsive Tables */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }
            
            .sidebar {
                transform: translateX(-250px);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .top-header {
                margin-left: 0;
                width: 100vw;
                padding: 20px 15px 20px 70px;
            }
            
            .top-header .header-info h2 {
                font-size: 18px;
            }
            
            .top-header .header-info p {
                font-size: 12px;
            }
            
            .user-profile-toggle {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }
            
            .user-profile-dropdown {
                right: -10px;
            }
            
            .main-content {
                margin-left: 0;
                max-width: 100vw;
                padding: 15px;
            }
            
            /* Card adjustments for mobile */
            .card {
                margin-bottom: 15px;
            }
            
            .card-body {
                padding: 15px;
            }
            
            /* Form adjustments */
            .form-group {
                margin-bottom: 15px;
            }
            
            /* Button adjustments */
            .btn {
                padding: 10px 15px;
                font-size: 14px;
            }
        }
        
        @media (max-width: 576px) {
            .top-header {
                flex-direction: column;
                gap: 10px;
                text-align: center;
                padding: 15px 15px 15px 70px;
            }
            
            .header-info {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle Button -->
    <button class="mobile-menu-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Dark Mode Toggle Button -->
    <button class="dark-mode-toggle" onclick="toggleDarkMode()" title="Toggle Dark Mode">
        <i class="fas fa-moon" id="darkModeIcon"></i>
    </button>
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <?php if(file_exists($base_path . 'img/logo/logo.png')): ?>
                    <img src="<?php echo $base_path; ?>img/logo/logo.png" alt="Logo SMP Fatahillah">
                <?php else: ?>
                    <div class="sidebar-logo-placeholder">SF</div>
                <?php endif; ?>
            </div>
            <div class="sidebar-brand-text">
                <h3>SMP FATAHILLAH</h3>
                <p>NPSN: 20106954</p>
            </div>
        </div>
        <ul class="sidebar-menu">
            <!-- Dashboard -->
            <li>
                <a href="<?php echo $base_path; ?>admin/dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <?php if($level == 'admin'){ ?>
            <!-- Data Master -->
            <div class="menu-group">
                <div class="menu-group-title">Data Master</div>
                <li>
                    <a href="<?php echo $base_path; ?>spp.php" class="<?php echo ($current_page == 'spp.php') ? 'active' : ''; ?>">
                        <i class="fas fa-database"></i>
                        <span>SPP</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo $base_path; ?>kelas.php" class="<?php echo ($current_page == 'kelas.php') ? 'active' : ''; ?>">
                        <i class="fas fa-chalkboard"></i>
                        <span>Kelas</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo $base_path; ?>siswa.php" class="<?php echo ($current_page == 'siswa.php') ? 'active' : ''; ?>">
                        <i class="fas fa-user-graduate"></i>
                        <span>Siswa</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo $base_path; ?>petugas.php" class="<?php echo ($current_page == 'petugas.php') ? 'active' : ''; ?>">
                        <i class="fas fa-user-tie"></i>
                        <span>Petugas</span>
                    </a>
                </li>
            </div>
            <?php } ?>
            
            <!-- Transaksi -->
            <div class="menu-group">
                <div class="menu-group-title">Transaksi</div>
                <li>
                    <a href="<?php echo $base_path; ?>transaksi.php" class="<?php echo ($current_page == 'transaksi.php') ? 'active' : ''; ?>">
                        <i class="fas fa-money-check-alt"></i>
                        <span>Pembayaran</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo $base_path; ?>konfirmasi_petugas.php" class="<?php echo ($current_page == 'konfirmasi_petugas.php') ? 'active' : ''; ?>">
                        <i class="fas fa-check-circle"></i>
                        <span>Konfirmasi</span>
                    </a>
                </li>
            </div>
            
            <!-- Laporan -->
            <div class="menu-group">
                <div class="menu-group-title">Laporan</div>
                <li>
                    <a href="<?php echo $base_path; ?>laporan.php" class="<?php echo ($current_page == 'laporan.php') ? 'active' : ''; ?>">
                        <i class="fas fa-book"></i>
                        <span>Laporan SPP</span>
                    </a>
                </li>
            </div>
        </ul>
    </div>
    
    <!-- Header -->
    <div class="top-header">
        <div class="header-info">
            <h2><?php 
                $page_titles = [
                    'dashboard.php' => 'Dashboard',
                    'spp.php' => 'Data SPP',
                    'kelas.php' => 'Data Kelas',
                    'petugas.php' => 'Data Petugas',
                    'siswa.php' => 'Data Siswa',
                    'transaksi.php' => 'Transaksi Pembayaran',
                    'konfirmasi_petugas.php' => 'Konfirmasi Pembayaran',
                    'laporan.php' => 'Laporan'
                ];
                echo isset($page_titles[$current_page]) ? $page_titles[$current_page] : 'Admin Panel';
            ?></h2>
            <p>Sistem Informasi Pembayaran SPP</p>
        </div>
        <div class="user-profile">
            <button class="user-profile-toggle" onclick="toggleUserDropdown()">
                <i class="fas fa-user-circle"></i>
            </button>
            <div class="user-profile-dropdown" id="userDropdown">
                <div class="user-profile-header">
                    <div class="user-profile-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-profile-name"><?php echo $username; ?></div>
                    <div class="user-profile-role"><?php echo $level; ?></div>
                </div>
                <div class="user-profile-menu">
                    <a href="<?php echo $base_path; ?>logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content Start -->
    <div class="main-content">

<script>
// Toggle User Dropdown
function toggleUserDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const userProfile = document.querySelector('.user-profile');
    const dropdown = document.getElementById('userDropdown');
    
    if (userProfile && !userProfile.contains(event.target)) {
        dropdown.classList.remove('show');
    }
});

// Toggle Sidebar for Mobile
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
}

// Dark Mode Toggle
function toggleDarkMode() {
    const body = document.body;
    const icon = document.getElementById('darkModeIcon');
    
    body.classList.toggle('dark-mode');
    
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

// Load dark mode preference
document.addEventListener('DOMContentLoaded', function() {
    const darkMode = localStorage.getItem('darkMode');
    const icon = document.getElementById('darkModeIcon');
    
    if (darkMode === 'enabled' && icon) {
        document.body.classList.add('dark-mode');
        icon.classList.remove('fa-moon');
        icon.classList.add('fa-sun');
    }
});
</script>
