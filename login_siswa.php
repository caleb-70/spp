<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - Sistem Pembayaran SPP</title>
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="assets/fontawesome-free/css/all.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Gradient Background */
        .login-gradient-bg {
            background: linear-gradient(135deg, #00d4ff 0%, #7b2ff7 100%);
            min-height: 100vh;
            width: 100vw;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            overflow: auto;
        }
        
        /* Animated Background Circles */
        .login-gradient-bg::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -250px;
            left: -250px;
            animation: float 6s ease-in-out infinite;
        }
        
        .login-gradient-bg::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            bottom: -200px;
            right: -200px;
            animation: float 8s ease-in-out infinite reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(20px); }
        }
        
        /* Login Card */
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px 30px;
            width: 100%;
            max-width: 400px;
            position: relative;
            z-index: 1;
            animation: slideUp 0.5s ease-out;
            box-sizing: border-box;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Logo/Icon */
        .login-icon {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-icon i {
            font-size: 60px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2ff7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Title */
        .login-title {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        
        .login-subtitle {
            text-align: center;
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 35px;
        }
        
        /* Form Group */
        .modern-form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .modern-form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }
        
        /* Input Fields */
        .modern-input {
            width: 100%;
            padding: 10px 10px 10px 40px;
            border: none;
            border-bottom: 2px solid #e0e0e0;
            border-radius: 0;
            font-size: 14px;
            transition: all 0.3s ease;
            background: transparent;
            box-sizing: border-box;
            max-width: 100%;
        }
        
        .modern-input:focus {
            outline: none;
            border-bottom-color: #00d4ff;
            background: transparent;
            box-shadow: none;
        }
        
        .modern-input::placeholder {
            color: #bbb;
        }
        
        /* Input Icon */
        .input-icon {
            position: absolute;
            left: 10px;
            top: 38px;
            font-size: 16px;
            color: #999;
            transition: all 0.3s ease;
        }
        
        .modern-form-group:focus-within .input-icon {
            color: #00d4ff;
        }
        
        /* Helper Text */
        .helper-text {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
            display: block;
        }
        
        /* Remember Me Checkbox */
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 13px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            color: #555;
        }
        
        .remember-me input[type="checkbox"] {
            margin-right: 8px;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }
        
        .forgot-password {
            color: #7b2ff7;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .forgot-password:hover {
            color: #00d4ff;
            text-decoration: none;
        }
        
        /* Login Button */
        .btn-login {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #00d4ff 0%, #7b2ff7 100%);
            color: #ffffff;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(123, 47, 247, 0.3);
            text-transform: uppercase;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(123, 47, 247, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        /* Secondary Button */
        .btn-secondary-login {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            background: #ffffff;
            color: #555;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-secondary-login:hover {
            border-color: #00d4ff;
            color: #00d4ff;
            background: rgba(0, 212, 255, 0.05);
        }
        
        /* Switch Login Link */
        .switch-login {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #777;
            line-height: 1.6;
        }
        
        .switch-login strong {
            color: #7b2ff7;
        }
        
        /* Alert Messages */
        .alert-modern {
            border-radius: 10px;
            padding: 12px 20px;
            margin-bottom: 20px;
            border: none;
            font-size: 13px;
            animation: slideDown 0.3s ease-out;
            position: relative;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-modern.alert-danger {
            background: #ffe5e5;
            color: #d63031;
        }
        
        .alert-modern.alert-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .alert-modern .close {
            position: absolute;
            right: 15px;
            top: 10px;
            font-size: 20px;
            font-weight: 300;
            opacity: 0.5;
            cursor: pointer;
            background: none;
            border: none;
        }
        
        /* Responsive */
        @media (max-width: 576px) {
            .login-card {
                padding: 40px 30px;
            }
            
            .login-title {
                font-size: 24px;
            }
            
            .modern-input {
                padding: 12px 15px 12px 45px;
            }
            
            .input-icon {
                top: 40px;
                left: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="login-gradient-bg">
        <div class="login-card">
            <!-- Alert Messages -->
            <?php 
            if(isset($_GET['pesan'])){
                if($_GET['pesan']=="gagal"){
                    echo '<div class="alert-modern alert-danger">
                            <strong>Login Gagal!</strong> NISN atau Password salah.
                            <button type="button" class="close" onclick="this.parentElement.style.display=\'none\'">&times;</button>
                          </div>';
                }
                if($_GET['pesan']=="belummasuk"){
                    echo '<div class="alert-modern alert-warning">
                            <strong>Perhatian!</strong> Silakan login terlebih dahulu.
                            <button type="button" class="close" onclick="this.parentElement.style.display=\'none\'">&times;</button>
                          </div>';
                }
            }
            ?>
            
            <!-- Logo/Icon -->
            <div class="login-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            
            <!-- Title -->
            <h1 class="login-title">SISWA LOGIN</h1>
            <p class="login-subtitle">Monitoring Pembayaran SPP</p>
            
            <!-- Login Form -->
            <form action="cek_login_siswa.php" method="post">
                <!-- NISN -->
                <div class="modern-form-group">
                    <label for="nisn">NISN</label>
                    <i class="fas fa-id-card input-icon"></i>
                    <input type="text" 
                           id="nisn" 
                           name="username" 
                           class="modern-input" 
                           placeholder="Masukkan NISN" 
                           value="<?php echo isset($_COOKIE['siswa_username']) ? $_COOKIE['siswa_username'] : ''; ?>"
                           required 
                           autofocus
                           maxlength="11">
                    <small class="helper-text">Nomor Induk Siswa Nasional (11 digit)</small>
                </div>
                
                <!-- Password -->
                <div class="modern-form-group">
                    <label for="password">Password</label>
                    <i class="fas fa-key input-icon"></i>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="modern-input" 
                           placeholder="Contoh: 150805" 
                           autocomplete="off"
                           required
                           maxlength="6">
                    <small class="helper-text">Format: DDMMYY (Tanggal lahir 6 digit)</small>
                </div>
                
                <!-- Remember & Forgot -->
                <div class="remember-forgot">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" <?php echo isset($_COOKIE['siswa_remember']) && $_COOKIE['siswa_remember'] == 'true' ? 'checked' : ''; ?>>
                        <span>Ingat Saya</span>
                    </label>
                    <a href="lupa_password_siswa.php" class="forgot-password">Lupa Password?</a>
                </div>
                
                <!-- Login Button -->
                <button type="submit" class="btn-login">
                    Login
                </button>
                
                <!-- Secondary Button -->
                <button type="button" class="btn-secondary-login" onclick="window.location.href='index.php'">
                    Login Sebagai Admin
                </button>
            </form>
            
            <!-- Switch Login -->
            <div class="switch-login">
                Password adalah tanggal lahir Anda<br>
                <strong>Contoh:</strong> Lahir 15 Agustus 2005 = <strong>150805</strong>
            </div>
        </div>
    </div>
</body>
</html>
