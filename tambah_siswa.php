<?php
  include('koneksi.php');
  include('admin/includes/sidebar.php');
?>

<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-user-plus"></i> Tambah Data Siswa</h4>
        </div>
        <div class="card-body">
            <form method="post" action="proses_tambahsiswa.php">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>NISN</strong></label>
                            <input type="text" name="nisn" id="nisn" class="form-control" placeholder="Masukkan NISN" required maxlength="11" onkeyup="cekNISN()">
                            <small class="text-muted">NISN akan menjadi username login siswa</small>
                            <div id="nisn-feedback" style="margin-top: 5px;"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>NIS</strong></label>
                            <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><strong>Nama Lengkap</strong></label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Lengkap" required>
                </div>
                
                <div class="form-group">
                    <label><strong>Tanggal Lahir</strong></label>
                    <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" required onchange="generatePassword()">
                    <small class="text-muted">Format password otomatis: DDMMYY (contoh: 15 Agustus 2005 = 150805)</small>
                </div>
                
                <div class="alert alert-info" style="border-radius: 8px; display: none;" id="password-info">
                    <i class="fas fa-key"></i> <strong>Password Login Siswa:</strong> <span id="generated-password" style="font-size: 18px; font-weight: bold; color: #0056b3;"></span>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Kelas</strong></label>
                            <select class="form-control" name="id_kelas" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php
                                // Custom sort untuk kelas agar urut VII, VIII, IX, X, XI, XII
                                $query = "SELECT * FROM kelas ORDER BY 
                                         CASE 
                                            WHEN nama_kelas LIKE 'VII %' OR nama_kelas = 'VII' THEN 1
                                            WHEN nama_kelas LIKE 'VIII %' OR nama_kelas = 'VIII' THEN 2
                                            WHEN nama_kelas LIKE 'IX %' OR nama_kelas = 'IX' THEN 3
                                            WHEN nama_kelas LIKE 'X %' OR nama_kelas = 'X' THEN 4
                                            WHEN nama_kelas LIKE 'XI %' OR nama_kelas = 'XI' THEN 5
                                            WHEN nama_kelas LIKE 'XII %' OR nama_kelas = 'XII' THEN 6
                                            ELSE 7
                                         END,
                                         nama_kelas ASC";
                                $result = mysqli_query($koneksi, $query);
                                while($row = mysqli_fetch_assoc($result)){
                                    echo "<option value='{$row['id_kelas']}'>{$row['nama_kelas']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Tahun Masuk (SPP)</strong></label>
                            <select class="form-control" name="tahun" required>
                                <option value="">-- Pilih Tahun --</option>
                                <?php
                                $query = "SELECT * FROM spp ORDER BY tahun ASC";
                                $result = mysqli_query($koneksi, $query);
                                while($row = mysqli_fetch_assoc($result)){
                                    echo "<option value='{$row['id_spp']}'>{$row['tahun']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><strong>Alamat</strong></label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan Alamat Lengkap" required></textarea>
                </div>
                
                <div class="form-group">
                    <label><strong>No Telepon</strong></label>
                    <input type="text" name="no_telp" class="form-control" placeholder="Masukkan No Telepon" required>
                </div>
                
                <div class="text-right">
                    <a href="siswa.php" class="btn btn-secondary" style="border-radius: 8px;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" id="btn-submit" class="btn btn-primary" style="border-radius: 8px;">
                        <i class="fas fa-save"></i> Simpan Data & Buat Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var nisnValid = false;

function cekNISN() {
    var nisn = document.getElementById('nisn').value;
    var feedback = document.getElementById('nisn-feedback');
    var btnSubmit = document.getElementById('btn-submit');
    
    if(nisn.length >= 10) {
        // AJAX cek NISN
        fetch('cek_nisn.php?nisn=' + nisn)
            .then(response => response.json())
            .then(data => {
                if(data.exists) {
                    // NISN sudah ada
                    document.getElementById('nisn').style.borderColor = 'red';
                    feedback.innerHTML = '<span style="color: red;"><i class="fas fa-times-circle"></i> NISN sudah terdaftar!</span>';
                    btnSubmit.disabled = true;
                    btnSubmit.style.opacity = '0.5';
                    nisnValid = false;
                } else {
                    // NISN tersedia
                    document.getElementById('nisn').style.borderColor = 'green';
                    feedback.innerHTML = '<span style="color: green;"><i class="fas fa-check-circle"></i> NISN tersedia</span>';
                    btnSubmit.disabled = false;
                    btnSubmit.style.opacity = '1';
                    nisnValid = true;
                }
            });
    } else {
        document.getElementById('nisn').style.borderColor = '#ced4da';
        feedback.innerHTML = '';
        btnSubmit.disabled = false;
        btnSubmit.style.opacity = '1';
        nisnValid = false;
    }
}

function generatePassword() {
    var tglLahir = document.getElementById('tgl_lahir').value;
    if(tglLahir) {
        // Parse tanggal lahir
        var date = new Date(tglLahir);
        var day = String(date.getDate()).padStart(2, '0');
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var year = String(date.getFullYear()).slice(-2);
        
        // Generate password format DDMMYY
        var password = day + month + year;
        
        // Tampilkan password
        document.getElementById('generated-password').textContent = password;
        document.getElementById('password-info').style.display = 'block';
    }
}

// Validasi form sebelum submit
document.querySelector('form').addEventListener('submit', function(e) {
    var nisn = document.getElementById('nisn').value;
    if(nisn.length >= 10 && !nisnValid) {
        e.preventDefault();
        alert('NISN sudah terdaftar! Silakan gunakan NISN yang berbeda.');
        return false;
    }
});
</script>

<?php include('admin/includes/footer.php'); ?>
