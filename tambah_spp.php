<?php
  include('koneksi.php');
  include('admin/includes/sidebar.php');
?>

<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-plus"></i> Tambah Data SPP</h4>
        </div>
        <div class="card-body">
            <form method="post" action="proses_tambahspp.php">
                <div class="form-group">
                    <label><strong>Tahun</strong></label>
                    <input type="number" name="tahun" class="form-control" placeholder="Contoh: 2025" min="2020" max="2030" required>
                </div>
                
                <div class="form-group">
                    <label><strong>Nominal SPP</strong></label>
                    <input type="number" name="nominal" class="form-control" placeholder="Contoh: 170000" required>
                    <small class="form-text text-muted">Masukkan nominal tanpa titik atau koma</small>
                </div>
                
                <div class="text-right">
                    <a href="spp.php" class="btn btn-secondary" style="border-radius: 8px;">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary" style="border-radius: 8px;">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('admin/includes/footer.php'); ?>
