<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET["id"];
    
    $query = "SELECT * FROM spp WHERE id_spp='$id'";
    $result = mysqli_query($koneksi, $query);
    
    if(!$result){
        die ("Query Error: ".mysqli_errno($koneksi)." - ".mysqli_error($koneksi));
    }
    
    $data = mysqli_fetch_assoc($result);
    
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan pada database');window.location='spp.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Masukkan data id.');window.location='spp.php';</script>";
    exit();
}

include('admin/includes/sidebar.php');
?>

<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-money-check-alt"></i> Edit Data SPP</h4>
        </div>
        <div class="card-body">
            <form method="post" action="proses_editspp.php">
                <input type="hidden" name="id" value="<?php echo $data['id_spp']; ?>">
                
                <div class="form-group">
                    <label><strong>Tahun</strong></label>
                    <input type="text" class="form-control" value="<?php echo $data['tahun']; ?>" disabled>
                    <small class="text-muted">Tahun tidak dapat diubah</small>
                </div>
                
                <div class="form-group">
                    <label><strong>Nominal SPP</strong></label>
                    <input type="number" name="nominal" class="form-control" value="<?php echo $data['nominal']; ?>" required>
                    <small class="text-muted">Masukkan nominal SPP per bulan (contoh: 150000)</small>
                </div>
                
                <div class="text-right">
                    <a href="spp.php" class="btn btn-secondary" style="border-radius: 8px;">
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