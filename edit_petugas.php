<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET["id"];
    
    $query = "SELECT * FROM petugas WHERE id_petugas='$id'";
    $result = mysqli_query($koneksi, $query);
    
    if(!$result){
        die ("Query Error: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    }
    
    $data = mysqli_fetch_assoc($result);
    
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan pada database');window.location='petugas.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Masukkan data id.');window.location='petugas.php';</script>";
    exit();
}

include('admin/includes/sidebar.php');
?>

<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-user-edit"></i> Edit Data Petugas</h4>
        </div>
        <div class="card-body">
            <form method="post" action="proses_editpetugas.php">
                <input type="hidden" name="id" value="<?php echo $data['id_petugas']; ?>">
                
                <div class="form-group">
                    <label><strong>Username</strong></label>
                    <input type="text" name="username" class="form-control" value="<?php echo $data['username']; ?>" required>
                    <small class="text-muted">Username untuk login</small>
                </div>
                
                <div class="form-group">
                    <label><strong>Password</strong></label>
                    <input type="text" name="password" class="form-control" value="<?php echo $data['password']; ?>" required>
                    <small class="text-muted">Password untuk login</small>
                </div>
                
                <div class="form-group">
                    <label><strong>Nama Petugas</strong></label>
                    <input type="text" name="nama_petugas" class="form-control" value="<?php echo $data['nama_petugas']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label><strong>Level</strong></label>
                    <select name="level" class="form-control" required>
                        <option value="admin" <?php echo ($data['level']=='admin')?'selected':''; ?>>Admin</option>
                        <option value="petugas" <?php echo ($data['level']=='petugas')?'selected':''; ?>>Petugas</option>
                    </select>
                    <small class="text-muted">Pilih level akses pengguna</small>
                </div>
                
                <div class="text-right">
                    <a href="petugas.php" class="btn btn-secondary" style="border-radius: 8px;">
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

<?php include('admin/includes/footer.php'); ?>