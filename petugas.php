<?php
  include('koneksi.php');
  include('admin/includes/sidebar.php');
?>
      
<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-user-tie"></i> Data Petugas</h4>
        </div>
        <div class="card-body">
            <a href="tambah_petugas.php" class="btn btn-primary mb-3" style="border-radius: 8px;">
                <i class="fas fa-plus"></i> Tambah Data Petugas
            </a>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead style="background: #f8f9fa;">
                        <tr>
                            <th width="80">No</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Nama Petugas</th>
                            <th>Level</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                           <?php
                              // Filter hanya admin dan petugas, tidak tampilkan siswa
                              $query = "SELECT * FROM petugas WHERE level IN ('admin', 'petugas') ORDER BY id_petugas ASC";
                              $result = mysqli_query($koneksi, $query);
                              if(!$result){
                                die ("Query Error: ".mysqli_errno($koneksi).
                                   " - ".mysqli_error($koneksi));
                              }

                              $no = 1;
                              while($row = mysqli_fetch_assoc($result))
                              {
                              ?>
                        <tr>  
                          <td><?php echo $no; ?></td>
                          <td><?php echo $row['username']; ?></td>
                          <td><?php echo $row['password']; ?></td>
                          <td><?php echo $row['nama_petugas']; ?></td>
                          <td><span class="badge badge-<?php echo ($row['level']=='admin')?'success':'primary'; ?>"><?php echo strtoupper($row['level']); ?></span></td>   
                          <td>
                          <a href="edit_petugas.php?id=<?php echo $row['id_petugas']; ?>" class="btn btn-sm btn-primary" style="border-radius: 6px;"><i class="fas fa-edit"></i> Edit</a>
                          <button type="button" class="btn btn-sm btn-danger" style="border-radius: 6px;" 
                                  onclick="confirmDelete(
                                      '<?php echo $row['id_petugas']; ?>',
                                      'Konfirmasi Hapus Petugas',
                                      {
                                          'Username': '<?php echo $row['username']; ?>',
                                          'Nama': '<?php echo $row['nama_petugas']; ?>',
                                          'Level': '<?php echo ucfirst($row['level']); ?>'
                                      },
                                      'proses_hapuspetugas.php?id=<?php echo $row['id_petugas']; ?>'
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
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('includes/delete_confirmation_modal.php'); ?>
<?php include('admin/includes/footer.php'); ?>
