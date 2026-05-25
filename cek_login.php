<?php 
// mengaktifkan session pada php
session_start();

// menghubungkan php dengan koneksi database
include 'koneksi.php';

// menangkap data yang dikirim dari form login
$username = $_POST['username'];
$password = $_POST['password'];
$remember = isset($_POST['remember']) ? $_POST['remember'] : '';

// menyeleksi data petugas dengan username dan password yang sesuai
// HANYA admin dan petugas yang bisa login di sini
$login = mysqli_query($koneksi,"SELECT * FROM petugas WHERE username='$username' AND password='$password' AND (level='admin' OR level='petugas')");
// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($login);

// cek apakah username dan password di temukan pada database
if($cek > 0){

	$data = mysqli_fetch_assoc($login);
	
	// Jika remember me dicentang, simpan username saja ke cookie (30 hari)
	if($remember == 'on'){
		setcookie('admin_username', $username, time() + (86400 * 30), "/"); // 30 hari
		setcookie('admin_remember', 'true', time() + (86400 * 30), "/"); // 30 hari
	} else {
		// Hapus cookie jika tidak dicentang
		setcookie('admin_username', '', time() - 3600, "/");
		setcookie('admin_remember', '', time() - 3600, "/");
	}

	// cek jika user login sebagai admin
	if($data['level']=="admin"){

		// buat session login dan username
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "admin";
		// alihkan ke halaman dashboard admin
		header("location:admin/dashboard.php");

	// cek jika user login sebagai petugas
	}else if($data['level']=="petugas"){
		// buat session login dan username
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "petugas";
		// alihkan ke halaman dashboard petugas
		header("location:admin/dashboard.php");

	}else{
		// alihkan ke halaman login kembali
		header("location:index.php?pesan=gagal");
	}

	
}else{
	header("location:index.php?pesan=gagal");
}



?>