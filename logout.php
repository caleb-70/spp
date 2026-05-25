<?php 
// mengaktifkan session php
session_start();

// Simpan level user sebelum destroy session
$level = isset($_SESSION['level']) ? $_SESSION['level'] : '';

// menghapus semua session
session_destroy();

// mengalihkan halaman sesuai level user
if($level == 'siswa'){
    header("location:login_siswa.php");
} else {
    header("location:index.php");
}
?>
