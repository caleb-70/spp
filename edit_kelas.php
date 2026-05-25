<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET["id"];
    
    $query = "SELECT * FROM kelas WHERE id_kelas='$id'";
    $result = mysqli_query($koneksi, $query);
    
    if(!$result){
        die ("Query Error: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    }
    
    $data = mysqli_fetch_assoc($result);
    
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan pada database');window.location='kelas.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Masukkan data id.');window.location='kelas.php';</script>";
    exit();
}

include('admin/includes/sidebar.php');
?>

<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-edit"></i> Edit Data Kelas</h4>
        </div>
        <div class="card-body">
            <form method="post" action="proses_editkelas.php">
                <input type="hidden" name="id" value="<?php echo $data['id_kelas']; ?>">
                
                <div class="form-group">
                    <label><strong>Nama Kelas</strong></label>
                    <input type="text" name="nama_kelas" class="form-control" value="<?php echo $data['nama_kelas']; ?>" required>
                    <small class="text-muted">Contoh: VII A, VIII B, IX C</small>
                </div>
                
                <div class="form-group">
                    <label><strong>Kompetensi Keahlian</strong></label>
                    <input type="text" name="kompetensi_keahlian" class="form-control" value="<?php echo $data['kompetensi_keahlian']; ?>" required>
                    <small class="text-muted">Contoh: Umum, IPA, IPS</small>
                </div>
                
                <div class="text-right">
                    <a href="kelas.php" class="btn btn-secondary" style="border-radius: 8px;">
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