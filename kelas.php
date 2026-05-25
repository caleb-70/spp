<?php
  include('koneksi.php');
  include('admin/includes/sidebar.php');
?>
      
<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-chalkboard"></i> Data Kelas</h4>
        </div>
        <div class="card-body">
            <a href="tambah_kelas.php" class="btn btn-primary mb-3" style="border-radius: 8px;">
                <i class="fas fa-plus"></i> Tambah Data Kelas
            </a>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead style="background: #f8f9fa;">
                        <tr>
                            <th width="80">No</th>
                            <th>Nama Kelas</th>
                            <th>Kompetensi Keahlian</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                           <?php
                              $query = "SELECT * FROM kelas ORDER BY id_kelas ASC";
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
                          <td><?php echo $row['nama_kelas']; ?></td>
                          <td><?php echo $row['kompetensi_keahlian']; ?></td>   
                          <td>
                          <a href="edit_kelas.php?id=<?php echo $row['id_kelas']; ?>" class="btn btn-sm btn-primary" style="border-radius: 6px;"><i class="fas fa-edit"></i> Edit</a>
                          <button type="button" class="btn btn-sm btn-danger" style="border-radius: 6px;" 
                                  onclick="confirmDelete(
                                      '<?php echo $row['id_kelas']; ?>',
                                      'Konfirmasi Hapus Kelas',
                                      {
                                          'Nama Kelas': '<?php echo $row['nama_kelas']; ?>',
                                          'Kompetensi': '<?php echo $row['kompetensi_keahlian']; ?>'
                                      },
                                      'proses_hapuskelas.php?id=<?php echo $row['id_kelas']; ?>'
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
