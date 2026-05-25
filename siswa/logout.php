<?php 
// mengaktifkan session php
session_start();

// menghapus semua session
session_destroy();

// mengalihkan halaman ke login siswa
header("location:../login_siswa.php");
?>
