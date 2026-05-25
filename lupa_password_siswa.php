<!DOCTYPE html>
<html>
<head>
    <title>Lupa Password - Siswa</title>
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
            max-width: 450px;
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
        .form-control {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #ddd;
        }
        .btn-reset {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px;
            width: 100%;
            font-weight: 600;
            margin-top: 10px;
        }
        .btn-reset:hover {
            opacity: 0.9;
            color: white;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #667eea;
            text-decoration: none;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="reset-header">
            <i class="fas fa-key"></i>
            <h3>Lupa Password Siswa</h3>
            <p class="text-muted">Masukkan NISN dan Tanggal Lahir untuk reset password</p>
        </div>

        <?php
        if(isset($_POST['reset'])) {
            include 'koneksi.php';
            
            $nisn = $_POST['nisn'];
            $tgl_lahir = $_POST['tgl_lahir'];
            
            // Cek apakah NISN dan tanggal lahir cocok
            $query = "SELECT * FROM siswa WHERE nisn='$nisn' AND tgl_lahir='$tgl_lahir'";
            $result = mysqli_query($koneksi, $query);
            
            if(mysqli_num_rows($result) > 0) {
                // Data cocok, generate password baru
                $date = new DateTime($tgl_lahir);
                $password = $date->format('dmy'); // Format: DDMMYY
                
                // Update password di tabel petugas
                $query_update = "UPDATE petugas SET password='$password' WHERE username='$nisn' AND level='siswa'";
                mysqli_query($koneksi, $query_update);
                
                echo '<div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <strong>Password berhasil direset!</strong><br>
                        <strong>Username (NISN):</strong> '.$nisn.'<br>
                        <strong>Password Baru:</strong> <span style="font-size: 18px; font-weight: bold;">'.$password.'</span><br>
                        <small>Silakan login dengan password baru Anda.</small>
                      </div>';
            } else {
                echo '<div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <strong>Data tidak cocok!</strong><br>
                        NISN atau Tanggal Lahir yang Anda masukkan tidak sesuai dengan data di sistem.
                      </div>';
            }
        }
        ?>

        <form method="post">
            <div class="form-group">
                <label><strong>NISN</strong></label>
                <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN" required maxlength="11">
            </div>
            
            <div class="form-group">
                <label><strong>Tanggal Lahir</strong></label>
                <input type="date" name="tgl_lahir" class="form-control" required>
                <small class="text-muted">Masukkan tanggal lahir sesuai data di sekolah</small>
            </div>
            
            <button type="submit" name="reset" class="btn btn-reset">
                <i class="fas fa-sync-alt"></i> Reset Password
            </button>
        </form>

        <div class="back-link">
            <a href="login_siswa.php"><i class="fas fa-arrow-left"></i> Kembali ke Login</a>
        </div>
    </div>
</body>
</html>
