<?php
  include('koneksi.php');
  include('admin/includes/sidebar.php');
?>
      
<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none; margin-bottom: 20px;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-user-graduate"></i> Data Siswa</h4>
        </div>
        <div class="card-body">
            <a href="tambah_siswa.php" class="btn btn-primary mb-3" style="border-radius: 8px;">
                <i class="fas fa-plus"></i> Tambah Data Siswa
            </a>
            
            <!-- Filter Kelas dengan Dropdown -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <label><strong>Filter Berdasarkan Kelas:</strong></label>
                    <select class="form-control" id="filter-kelas" style="border-radius: 8px;">
                        <option value="all">Semua Kelas</option>
                        <?php
                        // Query untuk mendapatkan tingkat kelas yang ada siswa
                        $query_tingkat = "SELECT DISTINCT 
                                         CASE 
                                            WHEN k.nama_kelas LIKE 'VII %' OR k.nama_kelas = 'VII' THEN 'VII'
                                            WHEN k.nama_kelas LIKE 'VIII %' OR k.nama_kelas = 'VIII' THEN 'VIII'
                                            WHEN k.nama_kelas LIKE 'IX %' OR k.nama_kelas = 'IX' THEN 'IX'
                                            WHEN k.nama_kelas LIKE 'X %' OR k.nama_kelas = 'X' THEN 'X'
                                            WHEN k.nama_kelas LIKE 'XI %' OR k.nama_kelas = 'XI' THEN 'XI'
                                            WHEN k.nama_kelas LIKE 'XII %' OR k.nama_kelas = 'XII' THEN 'XII'
                                            ELSE NULL
                                         END as tingkat
                                         FROM kelas k
                                         JOIN siswa s ON k.id_kelas = s.id_kelas
                                         HAVING tingkat IS NOT NULL
                                         ORDER BY 
                                         CASE tingkat
                                            WHEN 'VII' THEN 1
                                            WHEN 'VIII' THEN 2
                                            WHEN 'IX' THEN 3
                                            WHEN 'X' THEN 4
                                            WHEN 'XI' THEN 5
                                            WHEN 'XII' THEN 6
                                            ELSE 7
                                         END";
                        $result_tingkat = mysqli_query($koneksi, $query_tingkat);
                        
                        while($row = mysqli_fetch_assoc($result_tingkat)) {
                            $tingkat = $row['tingkat'];
                            echo "<option value='$tingkat'>Kelas $tingkat</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <?php
            // Query untuk mendapatkan semua tingkat kelas yang ada siswa
            $query_all_tingkat = "SELECT DISTINCT 
                                 CASE 
                                    WHEN k.nama_kelas LIKE 'VII %' OR k.nama_kelas = 'VII' THEN 'VII'
                                    WHEN k.nama_kelas LIKE 'VIII %' OR k.nama_kelas = 'VIII' THEN 'VIII'
                                    WHEN k.nama_kelas LIKE 'IX %' OR k.nama_kelas = 'IX' THEN 'IX'
                                    WHEN k.nama_kelas LIKE 'X %' OR k.nama_kelas = 'X' THEN 'X'
                                    WHEN k.nama_kelas LIKE 'XI %' OR k.nama_kelas = 'XI' THEN 'XI'
                                    WHEN k.nama_kelas LIKE 'XII %' OR k.nama_kelas = 'XII' THEN 'XII'
                                    ELSE NULL
                                 END as tingkat
                                 FROM kelas k
                                 JOIN siswa s ON k.id_kelas = s.id_kelas
                                 HAVING tingkat IS NOT NULL
                                 ORDER BY 
                                 CASE tingkat
                                    WHEN 'VII' THEN 1
                                    WHEN 'VIII' THEN 2
                                    WHEN 'IX' THEN 3
                                    WHEN 'X' THEN 4
                                    WHEN 'XI' THEN 5
                                    WHEN 'XII' THEN 6
                                    ELSE 7
                                 END";
            $result_all_tingkat = mysqli_query($koneksi, $query_all_tingkat);
            
            $tingkat_array = [];
            while($row = mysqli_fetch_assoc($result_all_tingkat)) {
                $tingkat_array[] = $row['tingkat'];
            }
            
            // Loop untuk setiap tingkat kelas
            foreach($tingkat_array as $tingkat) {
                // Tentukan where clause berdasarkan tingkat - harus exact match
                $where_clause = "(k.nama_kelas LIKE '$tingkat %' OR k.nama_kelas = '$tingkat')";
                
                $query = "SELECT s.*, k.nama_kelas, sp.tahun 
                         FROM siswa s
                         JOIN kelas k ON s.id_kelas = k.id_kelas
                         JOIN spp sp ON s.id_spp = sp.id_spp
                         WHERE $where_clause
                         ORDER BY k.nama_kelas ASC, s.nama ASC";
                $result = mysqli_query($koneksi, $query);
                
                // Cek apakah ada siswa di tingkat ini
                if(mysqli_num_rows($result) > 0) {
            ?>
            
            <div class="kelas-group" data-tingkat="<?php echo $tingkat; ?>">
                <div class="card" style="border-radius: 12px; margin-bottom: 20px; border: 2px solid #667eea;">
                    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px 10px 0 0;">
                        <h5 style="margin: 0;"><i class="fas fa-users"></i> Kelas <?php echo $tingkat; ?></h5>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <div class="table-responsive">
                            <table class="table table-hover" style="margin-bottom: 0;">
                                <thead style="background: #f8f9fa;">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>NISN</th>
                                        <th>NIS</th>
                                        <th>Nama</th>
                                        <th>Kelas</th>
                                        <th>Alamat</th>
                                        <th>No Telp</th>
                                        <th>SPP</th>
                                        <th width="150">Action</th>   
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $total_siswa = 0;
                                    mysqli_data_seek($result, 0); // Reset pointer
                                    while($row = mysqli_fetch_assoc($result)) {
                                        $total_siswa++;
                                    ?>
                                    <tr>  
                                        <td><?php echo $no; ?></td>
                                        <td><?php echo $row['nisn']; ?></td>
                                        <td><?php echo $row['nis']; ?></td>
                                        <td><strong><?php echo $row['nama']; ?></strong></td>
                                        <td><span class="badge badge-primary"><?php echo $row['nama_kelas']; ?></span></td>  
                                        <td><?php echo substr($row['alamat'], 0, 30); ?></td>
                                        <td><?php echo $row['no_telp']; ?></td>
                                        <td><?php echo $row['tahun']; ?></td>
                                        <td>
                                            <a href="edit_siswa.php?id=<?php echo $row['nisn']; ?>" class="btn btn-sm btn-primary" style="border-radius: 6px;">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" style="border-radius: 6px;" 
                                                    onclick="confirmDelete(
                                                        '<?php echo $row['nisn']; ?>',
                                                        'Konfirmasi Hapus Siswa',
                                                        {
                                                            'NISN': '<?php echo $row['nisn']; ?>',
                                                            'Nama': '<?php echo $row['nama']; ?>',
                                                            'Kelas': '<?php echo $row['nama_kelas']; ?>',
                                                            'Peringatan': 'Data pembayaran & akun login akan terhapus!'
                                                        },
                                                        'proses_hapussiswa.php?id=<?php echo $row['nisn']; ?>'
                                                    )">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                    <?php
                                        $no++;
                                    }
                                    ?>
                                </tbody>
                                <tfoot style="background: #f8f9fa;">
                                    <tr>
                                        <td colspan="9" style="text-align: right; padding: 10px;">
                                            <strong>Total Siswa Kelas <?php echo $tingkat; ?>: <?php echo $total_siswa; ?> siswa</strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php 
                }
            } 
            
            // Cek apakah ada siswa sama sekali
            $query_total = "SELECT COUNT(*) as total FROM siswa";
            $result_total = mysqli_query($koneksi, $query_total);
            $data_total = mysqli_fetch_assoc($result_total);
            
            if($data_total['total'] == 0) {
                echo '<div class="alert alert-info" style="border-radius: 8px;">
                        <i class="fas fa-info-circle"></i> Belum ada data siswa. Silakan tambah data siswa terlebih dahulu.
                      </div>';
            }
            ?>
            
        </div>
    </div>
</div>

<style>
.kelas-group {
    animation: fadeIn 0.3s ease-in;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
// Filter kelas dengan dropdown
document.getElementById('filter-kelas').addEventListener('change', function() {
    const kelas = this.value;
    const groups = document.querySelectorAll('.kelas-group');
    
    if(kelas === 'all') {
        groups.forEach(group => group.style.display = 'block');
    } else {
        groups.forEach(group => {
            if(group.getAttribute('data-tingkat') === kelas) {
                group.style.display = 'block';
            } else {
                group.style.display = 'none';
            }
        });
    }
});
</script>

<?php include('includes/delete_confirmation_modal.php'); ?>
<?php include('includes/notification_modal.php'); ?>
<?php include('admin/includes/footer.php'); ?>
