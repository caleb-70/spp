<?php
  include('koneksi.php');
  include('admin/includes/sidebar.php');
?>

<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-user-plus"></i> Tambah Data Petugas</h4>
        </div>
        <div class="card-body">
            <form method="post" action="proses_tambahpetugas.php">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Username</strong></label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Password</strong></label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><strong>Nama Petugas</strong></label>
                    <input type="text" name="nama_petugas" class="form-control" placeholder="Masukkan Nama Lengkap" required>
                </div>
                
                <div class="form-group">
                    <label><strong>Level</strong></label>
                    <select class="form-control" name="level" required>
                        <option value="">-- Pilih Level --</option>
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                    </select>
                </div>
                
                <div class="text-right">
                    <a href="petugas.php" class="btn btn-secondary" style="border-radius: 8px;">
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
