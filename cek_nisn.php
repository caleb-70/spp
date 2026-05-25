<?php
include 'koneksi.php';

// Set header untuk JSON response
header('Content-Type: application/json');

// Validasi input
if(!isset($_GET['nisn']) || empty($_GET['nisn'])) {
    echo json_encode(['exists' => false, 'error' => 'NISN tidak valid']);
    exit();
}

// Escape input untuk mencegah SQL injection
$nisn = mysqli_real_escape_string($koneksi, $_GET['nisn']);

// Cek apakah NISN sudah ada
$query = "SELECT nisn FROM siswa WHERE nisn='$nisn'";
$result = mysqli_query($koneksi, $query);

if(mysqli_num_rows($result) > 0) {
    echo json_encode(['exists' => true]);
} else {
    echo json_encode(['exists' => false]);
}
?>
