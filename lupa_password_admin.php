<!DOCTYPE html>
<html>
<head>
    <title>Lupa Password - Admin/Petugas</title>
    <link rel="stylesheet" href="admin/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="admin/assets/fontawesome-free/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .reset-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }
        .reset-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .reset-header i {
            font-size: 60px;
            color: #667eea;
            margin-bottom: 15px;
        }
        .reset-header h3 {
            color: #333;
            font-weight: 600;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="reset-header">
            <i class="fas fa-user-shield"></i>
            <h3>Lupa Password Admin/Petugas</h3>
            <p class="text-muted">Reset password untuk akun Admin atau Petugas</p>
        </div>

        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> <strong>Perhatian!</strong><br>
            Untuk keamanan, reset password Admin/Petugas harus dilakukan oleh Administrator sistem.
        </div>

        <div class="info-box">
            <h5><i class="fas fa-info-circle"></i> Cara Reset Password:</h5>
            <ol style="margin-bottom: 0;">
                <li>Hubungi Administrator sistem</li>
                <li>Berikan username Anda</li>
                <li>Administrator akan mereset password Anda</li>
                <li>Anda akan menerima password baru</li>
            </ol>
        </div>

        <div class="info-box" style="margin-top: 15px; border-left-color: #28a745;">
            <h6><i class="fas fa-user-cog"></i> Untuk Administrator:</h6>
            <p style="margin-bottom: 0;">
                Silakan login ke sistem dan akses menu <strong>Data Petugas</strong> untuk mereset password pengguna.
            </p>
        </div>

        <div class="back-link">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Kembali ke Login</a>
        </div>
    </div>
</body>
</html>
