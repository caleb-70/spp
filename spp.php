<?php
  include('koneksi.php');
  include('admin/includes/sidebar.php');
?>
      
<div class="container-fluid" style="padding: 20px;">
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-database"></i> Data SPP</h4>
        </div>
        <div class="card-body">
            <a href="tambah_spp.php" class="btn btn-primary mb-3" style="border-radius: 8px;">
                <i class="fas fa-plus"></i> Tambah Data SPP
            </a>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead style="background: #f8f9fa;">
                        <tr>
                            <th width="80">No</th>
                            <th>Tahun</th>
                            <th>Nominal</th>
                            <th width="200">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // jalankan query untuk menampilkan semua data diurutkan berdasarkan id
                        $query = "SELECT * FROM spp ORDER BY id_spp ASC";
                        $result = mysqli_query($koneksi, $query);
                        //mengecek apakah ada error ketika menjalankan query
                        if(!$result){
                            die ("Query Error: ".mysqli_errno($koneksi).
                               " - ".mysqli_error($koneksi));
                        }

                        //buat perulangan untuk element tabel dari data mahasiswa
                        $no = 1; //variabel untuk membuat nomor urut
                        // hasil query akan disimpan dalam variabel $data dalam bentuk array
                        // kemudian dicetak dengan perulangan while
                        while($row = mysqli_fetch_assoc($result))
                        {
                        ?>
                        <tr>  
                            <td><?php echo $no; ?></td>
                            <td><?php echo $row['tahun']; ?></td>
                            <td>Rp <?php echo number_format($row['nominal'], 0, ',', '.'); ?></td>   
                            <td>
                                <a href="edit_spp.php?id=<?php echo $row['id_spp']; ?>" class="btn btn-sm btn-primary" style="border-radius: 6px;"><i class="fas fa-edit"></i> Edit</a>
                                <button type="button" class="btn btn-sm btn-danger" style="border-radius: 6px;" 
                                        onclick="confirmDelete(
                                            '<?php echo $row['id_spp']; ?>',
                                            'Konfirmasi Hapus SPP',
                                            {
                                                'Tahun': '<?php echo $row['tahun']; ?>',
                                                'Nominal': 'Rp <?php echo number_format($row['nominal'], 0, ',', '.'); ?>'
                                            },
                                            'proses_hapusspp.php?id=<?php echo $row['id_spp']; ?>'
                                        )">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                        <?php
                            $no++; //untuk nomor urut terus bertambah 1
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