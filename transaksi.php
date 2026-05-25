<?php
    include('koneksi.php');
    
    // Set timezone Jakarta
    date_default_timezone_set('Asia/Jakarta');
    
    // Cek session
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    // Ambil ID petugas dari session
    $username = $_SESSION['username'];
    $query_petugas = mysqli_query($koneksi, "SELECT id_petugas FROM petugas WHERE username='$username'");
    $data_petugas = mysqli_fetch_array($query_petugas);
    $id_petugas_login = $data_petugas['id_petugas'];
    
    include('admin/includes/sidebar.php');
    
    // Ambil tahun SPP yang aktif (format tahun ajaran)
    $query_tahun_aktif = mysqli_query($koneksi, "SELECT tahun FROM spp ORDER BY tahun DESC LIMIT 1");
    $tahun_aktif = mysqli_fetch_array($query_tahun_aktif)['tahun'];
    
    // Konversi tahun ke format tahun ajaran (misal: 2024 -> 2024/2025)
    // Jika tahun sudah format 2024/2025, biarkan. Jika masih 2024, konversi
    if(!strpos($tahun_aktif, '/')){
        $tahun_aktif = $tahun_aktif . '/' . ($tahun_aktif + 1);
    }
?>

<div class="container-fluid" style="padding: 20px;">
    <!-- Form Cari Siswa -->
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none; margin-bottom: 20px;">
        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-search"></i> Cari Siswa</h4>
        </div>
        <div class="card-body">
            <form action="" method="get">
                <div class="row">
                    <div class="col-md-10">
                        <input type="text" class="form-control" name="nisn" list="siswa-list" placeholder="Ketik NISN atau Nama Siswa..." value="<?php echo isset($_GET['nisn']) ? $_GET['nisn'] : ''; ?>" autocomplete="off" required>
                        <datalist id="siswa-list">
                            <?php
                            $query_siswa = mysqli_query($koneksi, "SELECT s.nisn, s.nama, k.nama_kelas 
                                                                   FROM siswa s 
                                                                   JOIN kelas k ON s.id_kelas = k.id_kelas 
                                                                   ORDER BY s.nama ASC");
                            while($siswa = mysqli_fetch_array($query_siswa)){
                                echo "<option value='{$siswa['nisn']}'>{$siswa['nisn']} - {$siswa['nama']} ({$siswa['nama_kelas']})</option>";
                            }
                            ?>
                        </datalist>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-block" type="submit" name="cari" style="border-radius: 8px;">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php 
    if (isset($_GET['nisn']) && $_GET['nisn']!='') {
        $nisn_cari = mysqli_real_escape_string($koneksi, $_GET['nisn']);
        
        $query = mysqli_query($koneksi, "SELECT s.*, k.nama_kelas, sp.nominal, sp.tahun, sp.id_spp
                                         FROM siswa s 
                                         LEFT JOIN kelas k ON s.id_kelas = k.id_kelas
                                         LEFT JOIN spp sp ON s.id_spp = sp.id_spp
                                         WHERE s.nisn='$nisn_cari'");
        $data = mysqli_fetch_array($query);
        
        if($data){
            // Ambil tahun yang dipilih (dari GET parameter atau default tahun aktif)
            $tahun_dipilih = isset($_GET['tahun']) ? mysqli_real_escape_string($koneksi, $_GET['tahun']) : $tahun_aktif;
            
            // Ekstrak tahun awal dari format tahun ajaran (2024/2025 -> 2024)
            $tahun_query = $tahun_dipilih;
            if(strpos($tahun_dipilih, '/')){
                $tahun_parts = explode('/', $tahun_dipilih);
                $tahun_query = $tahun_parts[0];
            }
            
            // Ambil data pembayaran siswa untuk tahun yang dipilih
            $query_bayar = mysqli_query($koneksi, "SELECT bulan_dibayar, tahun_dibayar 
                                                   FROM pembayaran 
                                                   WHERE nisn='$data[nisn]' AND tahun_dibayar='$tahun_query'");
            
            $bulan_sudah_bayar = array();
            while($bayar = mysqli_fetch_array($query_bayar)){
                $bulan_sudah_bayar[] = strtolower($bayar['bulan_dibayar']);
            }
            
            $bulan_list = array(
                'juli' => 'Juli', 'agustus' => 'Agustus', 'september' => 'September',
                'oktober' => 'Oktober', 'november' => 'November', 'desember' => 'Desember',
                'januari' => 'Januari', 'februari' => 'Februari', 'maret' => 'Maret',
                'april' => 'April', 'mei' => 'Mei', 'juni' => 'Juni'
            );
    ?>

    <!-- Data Siswa -->
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none; margin-bottom: 20px;">
        <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-user"></i> Data Siswa</h4>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <td width="200"><strong>NISN</strong></td>
                    <td>: <?php echo $data['nisn']; ?></td>
                    <td width="200"><strong>Nama Siswa</strong></td>
                    <td>: <?php echo $data['nama']; ?></td>
                </tr>
                <tr>
                    <td><strong>Kelas</strong></td>
                    <td>: <?php echo $data['nama_kelas']; ?></td>
                    <td><strong>SPP Per Bulan</strong></td>
                    <td>: <strong style="color: #667eea;">Rp <?php echo number_format($data['nominal'], 0, ',', '.'); ?></strong></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Form Pembayaran -->
    <div class="card" style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: none; margin-bottom: 20px;">
        <div class="card-header" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border-radius: 12px 12px 0 0;">
            <h4 style="margin: 0;"><i class="fas fa-money-check-alt"></i> Pilih Tahun & Bulan Pembayaran</h4>
        </div>
        <div class="card-body">
            <!-- Pilih Tahun -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <label><strong>Pilih Tahun Ajaran</strong></label>
                    <select class="form-control" id="pilihTahun" onchange="loadStatusPembayaran()">
                        <?php
                        // Deteksi kelas siswa untuk menentukan berapa tahun yang bisa dibayar
                        $nama_kelas = strtoupper($data['nama_kelas']); // Uppercase untuk deteksi lebih akurat
                        $tingkat_kelas = 1; // Default
                        
                        // Ekstrak tingkat kelas dengan prioritas IX > VIII > VII
                        // Cek IX dulu (kelas 9)
                        if(strpos($nama_kelas, 'IX') !== false || preg_match('/\b9\b/', $nama_kelas)){
                            $tingkat_kelas = 3; // Kelas 9 = 3 tahun
                        }
                        // Cek VIII (kelas 8) - harus sebelum VII
                        else if(strpos($nama_kelas, 'VIII') !== false || preg_match('/\b8\b/', $nama_kelas)){
                            $tingkat_kelas = 2; // Kelas 8 = 2 tahun
                        }
                        // Cek VII (kelas 7)
                        else if(strpos($nama_kelas, 'VII') !== false || preg_match('/\b7\b/', $nama_kelas)){
                            $tingkat_kelas = 1; // Kelas 7 = 1 tahun
                        }
                        
                        // Ambil tahun SPP yang sesuai dengan tingkat kelas
                        // ORDER BY tahun DESC = ambil tahun terbaru dulu
                        // LIMIT $tingkat_kelas = batasi sesuai kelas (1, 2, atau 3 tahun terakhir)
                        $query_tahun_list = mysqli_query($koneksi, "SELECT DISTINCT tahun FROM spp ORDER BY tahun DESC LIMIT $tingkat_kelas");
                        
                        $tahun_tersedia = array();
                        while($tahun_row = mysqli_fetch_array($query_tahun_list)){
                            // Konversi ke format tahun ajaran
                            $tahun_ajaran = $tahun_row['tahun'];
                            if(!strpos($tahun_ajaran, '/')){
                                $tahun_ajaran = $tahun_ajaran . '/' . ($tahun_ajaran + 1);
                            }
                            
                            $tahun_tersedia[] = $tahun_ajaran;
                            $selected = ($tahun_ajaran == $tahun_dipilih) ? 'selected' : '';
                            echo "<option value='{$tahun_ajaran}' $selected>{$tahun_ajaran}</option>";
                        }
                        ?>
                    </select>
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> 
                        Kelas <strong><?php echo $data['nama_kelas']; ?></strong> dapat membayar 
                        <strong><?php echo $tingkat_kelas; ?> tahun terakhir</strong>
                        <?php if($tingkat_kelas == 1): ?>
                            (tahun ini saja)
                        <?php elseif($tingkat_kelas == 2): ?>
                            (tahun ini + 1 tahun lalu)
                        <?php else: ?>
                            (tahun ini + 2 tahun lalu)
                        <?php endif; ?>
                        <br>
                        <small style="color: #999;">
                            Debug: Nama Kelas = "<?php echo $nama_kelas; ?>", Tingkat = <?php echo $tingkat_kelas; ?>
                        </small>
                    </small>
                </div>
            </div>
            
            <div id="formPembayaranContainer">
                <!-- Form akan di-load via JavaScript atau PHP -->
            </div>
        </div>
    </div>

    <script>
    function loadStatusPembayaran() {
        const tahun = document.getElementById('pilihTahun').value;
        const nisn = '<?php echo $data['nisn']; ?>';
        
        // Redirect ke halaman yang sama dengan parameter tahun
        window.location.href = 'transaksi.php?nisn=' + nisn + '&tahun=' + tahun;
    }
    </script>
            <form action="proses_transaksi.php" method="post" id="formPembayaran">
                <input type="hidden" name="id_petugas" value="<?php echo $id_petugas_login; ?>">
                <input type="hidden" name="nisn" value="<?php echo $data['nisn']; ?>">
                <input type="hidden" name="id_spp" value="<?php echo $data['id_spp']; ?>">
                <input type="hidden" name="jumlah_bayar" value="<?php echo $data['nominal']; ?>">
                <input type="hidden" name="tahun_dibayar" value="<?php echo $tahun_query; ?>">
                <input type="hidden" name="tgl_bayar" value="<?php echo date('Y-m-d'); ?>">
                
                <div class="alert alert-info" style="border-radius: 8px;">
                    <i class="fas fa-info-circle"></i> <strong>Informasi:</strong> Tanggal pembayaran otomatis: <strong><?php echo date('d/m/Y H:i:s'); ?></strong> (GMT+7 Jakarta)
                </div>
                
                <?php if($tahun_dipilih != $tahun_aktif): ?>
                <div class="alert alert-warning" style="border-radius: 8px;">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Perhatian:</strong> Anda sedang membayar tunggakan tahun <strong><?php echo $tahun_dipilih; ?></strong> (bukan tahun aktif <?php echo $tahun_aktif; ?>)
                </div>
                <?php endif; ?>
                
                <h5 class="mb-3"><i class="fas fa-calendar-check"></i> Status Pembayaran Tahun <?php echo $tahun_dipilih; ?></h5>
                
                <div class="row">
                    <?php
                    $col_count = 0;
                    foreach($bulan_list as $key => $bulan){
                        $is_paid = in_array($key, $bulan_sudah_bayar);
                        $disabled = $is_paid ? 'disabled' : '';
                        $checked_class = $is_paid ? 'paid' : 'unpaid';
                        $badge = $is_paid ? '<span class="badge badge-success ml-2"><i class="fas fa-check"></i> Lunas</span>' : '<span class="badge badge-warning ml-2"><i class="fas fa-clock"></i> Belum Bayar</span>';
                        
                        echo '<div class="col-md-3 mb-3">
                                <div class="bulan-checkbox ' . $checked_class . '">
                                    <label style="cursor: pointer; display: block; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; transition: all 0.3s;">
                                        <input type="checkbox" name="bulan_dibayar[]" value="' . $key . '" ' . $disabled . ' style="margin-right: 8px;">
                                        <strong>' . $bulan . '</strong>
                                        ' . $badge . '
                                    </label>
                                </div>
                              </div>';
                        
                        $col_count++;
                    }
                    ?>
                </div>
                
                <div class="alert alert-warning" style="border-radius: 8px;">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Perhatian:</strong> Pilih bulan yang ingin dibayar (bisa lebih dari 1 bulan). Bulan yang sudah lunas tidak bisa dipilih.
                </div>
                
                <div class="text-center">
                    <button type="submit" class="btn btn-success btn-lg" style="border-radius: 8px; padding: 12px 50px;" id="btnProses">
                        <i class="fas fa-check"></i> Proses Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php 
        } else {
            echo '<div class="alert alert-danger" style="border-radius: 8px;">Data siswa tidak ditemukan!</div>';
        }
    }
    ?>
</div>

<style>
.bulan-checkbox.unpaid label {
    background: #fff;
    border-color: #e0e0e0;
}

.bulan-checkbox.unpaid label:hover {
    border-color: #667eea;
    background: rgba(102, 126, 234, 0.05);
}

.bulan-checkbox.unpaid input[type="checkbox"]:checked + strong {
    color: #667eea;
}

.bulan-checkbox.unpaid label:has(input:checked) {
    border-color: #667eea;
    background: rgba(102, 126, 234, 0.1);
}

.bulan-checkbox.paid label {
    background: #f0f0f0;
    border-color: #d0d0d0;
    cursor: not-allowed;
    opacity: 0.6;
}

.badge {
    font-size: 10px;
    padding: 3px 8px;
}
</style>

<script>
// Validasi minimal 1 bulan dipilih
document.getElementById('formPembayaran').addEventListener('submit', function(e) {
    const checkboxes = document.querySelectorAll('input[name="bulan_dibayar[]"]:checked');
    
    if(checkboxes.length === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 bulan untuk dibayar!');
        return false;
    }
    
    // Konfirmasi pembayaran
    const bulan_dipilih = [];
    checkboxes.forEach(function(checkbox) {
        const label = checkbox.parentElement.querySelector('strong').textContent;
        bulan_dipilih.push(label);
    });
    
    const nominal = <?php echo isset($data['nominal']) ? $data['nominal'] : 0; ?>;
    const total = nominal * checkboxes.length;
    
    const konfirmasi = confirm(
        'Konfirmasi Pembayaran\\n\\n' +
        'Bulan: ' + bulan_dipilih.join(', ') + '\\n' +
        'Jumlah Bulan: ' + checkboxes.length + '\\n' +
        'Total Bayar: Rp ' + total.toLocaleString('id-ID') + '\\n\\n' +
        'Proses pembayaran?'
    );
    
    if(!konfirmasi) {
        e.preventDefault();
        return false;
    }
});
</script>

<?php include('admin/includes/footer.php'); ?>
