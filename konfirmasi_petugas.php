<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    include('koneksi.php');
    
    if(!isset($_SESSION['level']) || ($_SESSION['level'] != 'admin' && $_SESSION['level'] != 'petugas')){
        header("location:index.php?pesan=belummasuk");
        exit();
    }
    
    include('admin/includes/sidebar.php');
?>

<div class="container-fluid" style="padding: 20px;">
    <?php
    if(isset($_GET['pesan'])){
        if($_GET['pesan'] == 'sukses'){
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 8px;">
                    <strong><i class="fas fa-check-circle"></i> Berhasil!</strong> Pembayaran telah dikonfirmasi.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
        } else if($_GET['pesan'] == 'tolak'){
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 8px;">
                    <strong><i class="fas fa-times-circle"></i> Berhasil!</strong> Pembayaran telah ditolak.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
        }
    }
    ?>
    
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-check-circle"></i> History Pembayaran SPP</h4>
        </div>
        <div class="card-body">
            <?php if($_SESSION['level'] == 'admin'){ ?>
            <div class="alert alert-warning" style="border-radius: 8px;">
                <i class="fas fa-exclamation-triangle"></i> <strong>Info Admin:</strong> Anda dapat menghapus data pembayaran duplikat atau salah input dengan klik tombol <strong>Hapus</strong>.
            </div>
            <?php } ?>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead style="background: #f8f9fa;">
                        <tr>
                            <th width="50">No</th>
                            <th>Kode</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Bulan/Tahun</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th width="150">Waktu Input</th>
                            <th width="120">Status</th>
                            <?php if($_SESSION['level'] == 'admin'){ ?>
                            <th width="100">Aksi</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($koneksi, "SELECT p.*, s.nama 
                                                         FROM pembayaran p
                                                         JOIN siswa s ON p.nisn = s.nisn
                                                         ORDER BY p.created_at DESC
                                                         LIMIT 100");
                        
                        if(mysqli_num_rows($query) > 0){
                            $no = 1;
                            while($data = mysqli_fetch_array($query)){
                                // Cek apakah kolom ada
                                $kode = isset($data['payment_reference']) ? $data['payment_reference'] : 'N/A';
                                $metode = isset($data['metode_pembayaran']) ? ucwords(str_replace('_', ' ', $data['metode_pembayaran'])) : 'Tunai';
                                
                                // Format waktu input
                                $waktu_input = isset($data['created_at']) && $data['created_at'] ? 
                                              date('d/m/Y H:i', strtotime($data['created_at'])) : 
                                              date('d/m/Y H:i', strtotime($data['tgl_bayar']));
                                
                                echo "<tr>
                                        <td>$no</td>
                                        <td><span class='badge badge-info'>$kode</span></td>
                                        <td>{$data['nisn']}</td>
                                        <td>{$data['nama']}</td>
                                        <td>" . ucfirst($data['bulan_dibayar']) . " {$data['tahun_dibayar']}</td>
                                        <td><strong>Rp " . number_format($data['jumlah_bayar'], 0, ',', '.') . "</strong></td>
                                        <td>$metode</td>
                                        <td><small class='text-muted'><i class='fas fa-clock'></i> $waktu_input</small></td>
                                        <td>
                                            <span class='badge badge-success'><i class='fas fa-check'></i> Lunas</span>
                                        </td>";
                                
                                // Tombol hapus hanya untuk admin
                                if($_SESSION['level'] == 'admin'){
                                    echo "<td>
                                            <button type='button' 
                                               class='btn btn-sm btn-danger' 
                                               style='border-radius: 6px;'
                                               onclick='confirmDelete(
                                                   \"{$data['id_pembayaran']}\",
                                                   \"Konfirmasi Hapus Pembayaran\",
                                                   {
                                                       \"NISN\": \"{$data['nisn']}\",
                                                       \"Nama\": \"{$data['nama']}\",
                                                       \"Bulan\": \"" . ucfirst($data['bulan_dibayar']) . " {$data['tahun_dibayar']}\",
                                                       \"Jumlah\": \"Rp " . number_format($data['jumlah_bayar'], 0, ',', '.') . "\"
                                                   },
                                                   \"proses_hapuspembayaran.php?id={$data['id_pembayaran']}\"
                                               )'>
                                                <i class='fas fa-trash'></i> Hapus
                                            </button>
                                          </td>";
                                }
                                
                                echo "</tr>";
                                $no++;
                            }
                        } else {
                            $colspan = ($_SESSION['level'] == 'admin') ? 9 : 8;
                            echo "<tr><td colspan='$colspan' class='text-center'>
                                    <div class='alert alert-info' style='margin: 20px 0; border-radius: 8px;'>
                                        <i class='fas fa-info-circle'></i> Belum ada data pembayaran
                                    </div>
                                  </td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('includes/delete_confirmation_modal.php'); ?>
<?php include('includes/notification_modal.php'); ?>
<?php include('admin/includes/footer.php'); ?>
