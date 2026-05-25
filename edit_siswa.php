<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET["id"];
    
    $query = "SELECT s.*, k.nama_kelas, sp.tahun 
              FROM siswa s
              LEFT JOIN kelas k ON s.id_kelas = k.id_kelas
              LEFT JOIN spp sp ON s.id_spp = sp.id_spp
              WHERE s.nisn='$id'";
    $result = mysqli_query($koneksi, $query);
    
    if(!$result){
        die ("Query Error: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    }
    
    $data = mysqli_fetch_assoc($result);
    
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan pada database');window.location='siswa.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Masukkan data id.');window.location='siswa.php';</script>";
    exit();
}

include('admin/includes/sidebar.php');
?>

<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-user-edit"></i> Edit Data Siswa</h4>
        </div>
        <div class="card-body">
            <form method="post" action="proses_editsiswa.php">
                <input type="hidden" name="id" value="<?php echo $data['nisn']; ?>">
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>NISN</strong></label>
                            <input type="text" class="form-control" value="<?php echo $data['nisn']; ?>" disabled>
                            <small class="text-muted">NISN tidak dapat diubah</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>NIS</strong></label>
                            <input type="text" name="nis" class="form-control" value="<?php echo $data['nis']; ?>" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><strong>Nama Lengkap</strong></label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $data['nama']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label><strong>Tanggal Lahir</strong></label>
                    <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" value="<?php echo $data['tgl_lahir']; ?>" required onchange="generatePassword()">
                    <small class="text-muted">Jika diubah, password login akan otomatis berubah sesuai tanggal lahir baru</small>
                </div>
                
                <div class="alert alert-warning" style="border-radius: 8px; display: none;" id="password-info">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Password Baru:</strong> <span id="generated-password" style="font-size: 18px; font-weight: bold; color: #856404;"></span>
                    <br><small>Password akan otomatis diupdate jika tanggal lahir diubah</small>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Kelas</strong></label>
                            <select class="form-control" name="id_kelas" required>
                                <?php
                                // Custom sort untuk kelas agar urut VII, VIII, IX, X, XI, XII
                                $query_kelas = "SELECT * FROM kelas ORDER BY 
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
                                $result_kelas = mysqli_query($koneksi, $query_kelas);
                                while($kelas = mysqli_fetch_assoc($result_kelas)){
                                    $selected = ($kelas['id_kelas'] == $data['id_kelas']) ? 'selected' : '';
                                    echo "<option value='{$kelas['id_kelas']}' $selected>{$kelas['nama_kelas']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Tahun Masuk (SPP)</strong></label>
                            <select class="form-control" name="tahun" required>
                                <?php
                                $query_spp = "SELECT * FROM spp ORDER BY tahun ASC";
                                $result_spp = mysqli_query($koneksi, $query_spp);
                                while($spp = mysqli_fetch_assoc($result_spp)){
                                    $selected = ($spp['id_spp'] == $data['id_spp']) ? 'selected' : '';
                                    echo "<option value='{$spp['id_spp']}' $selected>{$spp['tahun']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><strong>Alamat</strong></label>
                    <textarea name="alamat" class="form-control" rows="3" required><?php echo $data['alamat']; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label><strong>No Telepon</strong></label>
                    <input type="text" name="no_telp" class="form-control" value="<?php echo $data['no_telp']; ?>" required>
                </div>
                
                <div class="text-right">
                    <a href="siswa.php" class="btn btn-secondary" style="border-radius: 8px;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary" style="border-radius: 8px;">
                        <i class="fas fa-save"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Simpan tanggal lahir awal
var originalTglLahir = '<?php echo $data['tgl_lahir']; ?>';

function generatePassword() {
    var tglLahir = document.getElementById('tgl_lahir').value;
    
    // Cek apakah tanggal lahir berubah
    if(tglLahir && tglLahir !== originalTglLahir) {
        var date = new Date(tglLahir);
        var day = String(date.getDate()).padStart(2, '0');
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var year = String(date.getFullYear()).slice(-2);
        
        var password = day + month + year;
        
        document.getElementById('generated-password').textContent = password;
        document.getElementById('password-info').style.display = 'block';
    } else {
        document.getElementById('password-info').style.display = 'none';
    }
}
</script>

<?php include('admin/includes/footer.php'); ?>
