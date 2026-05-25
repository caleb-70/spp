<?php 
// mengaktifkan session pada php
session_start();

// menghubungkan php dengan koneksi database
include 'koneksi.php';

// menangkap data yang dikirim dari form login
$username = $_POST['username'];
$password = $_POST['password'];
$remember = isset($_POST['remember']) ? $_POST['remember'] : '';

// menyeleksi data siswa dengan NISN dan password yang sesuai
$login = mysqli_query($koneksi,"SELECT * FROM petugas WHERE username='$username' AND password='$password' AND level='siswa'");

// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($login);

// cek apakah username dan password di temukan pada database
if($cek > 0){
	$data = mysqli_fetch_assoc($login);
	
	// Jika remember me dicentang, simpan NISN saja ke cookie (30 hari)
	if($remember == 'on'){
		setcookie('siswa_username', $username, time() + (86400 * 30), "/"); // 30 hari
		setcookie('siswa_remember', 'true', time() + (86400 * 30), "/"); // 30 hari
	} else {
		// Hapus cookie jika tidak dicentang
		setcookie('siswa_username', '', time() - 3600, "/");
		setcookie('siswa_remember', '', time() - 3600, "/");
	}
	
	// buat session login dan username
	$_SESSION['username'] = $username;
	$_SESSION['level'] = "siswa";
	
	// alihkan ke halaman dashboard siswa
	header("location:siswa/dashboard.php");
} else {
	// alihkan ke halaman login siswa dengan pesan gagal
	header("location:login_siswa.php?pesan=gagal");
}
?>
