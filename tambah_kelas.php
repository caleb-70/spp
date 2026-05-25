<?php
  include('koneksi.php');
  include('admin/includes/sidebar.php');
?>

<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-plus"></i> Tambah Data Kelas</h4>
        </div>
        <div class="card-body">
            <form method="post" action="proses_tambahkelas.php">
                <div class="form-group">
                    <label><strong>Nama Kelas</strong></label>
                    <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: XII MIPA 1" required>
                </div>
                
                <div class="form-group">
                    <label><strong>Kompetensi Keahlian</strong></label>
                    <input type="text" name="kompetensi_keahlian" class="form-control" placeholder="Contoh: MIPA" required>
                </div>
                
                <div class="text-right">
                    <a href="kelas.php" class="btn btn-secondary" style="border-radius: 8px;">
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
