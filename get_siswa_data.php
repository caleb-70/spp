<?php
include('koneksi.php');

if(isset($_GET['nisn'])){
    $nisn = $_GET['nisn'];
    
    $query = mysqli_query($koneksi, "SELECT s.*, sp.nominal, sp.id_spp 
                                     FROM siswa s 
                                     JOIN spp sp ON s.id_spp = sp.id_spp 
                                     WHERE s.nisn='$nisn'");
    
    if($data = mysqli_fetch_array($query)){
        echo json_encode([
            'success' => true,
            'nominal' => $data['nominal'],
            'id_spp' => $data['id_spp'],
            'nama' => $data['nama']
        ]);
    } else {
        echo json_encode(['success' => false]);
    }
}
?>
