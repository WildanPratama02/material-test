<?php 

// mengaktifkan session php
session_start();
 
// menghubungkan dengan koneksi
include 'koneksi.php';
 
// menangkap data yang dikirim dari form
$username = $_POST['username'];
$password = $_POST['password'];
 
// menyeleksi data admin dengan username dan password yang sesuai
$login = mysqli_query($koneksi,"SELECT * from tb_user where username='$username' AND password='$password'");
 
// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($login);
 
if($cek > 0){

	$_SESSION['status'] = "login";
 
	$data = mysqli_fetch_assoc($login);
 
	// cek jika user login sebagai admin
	if($data['level']=="administrator"){
		// buat session login dan username
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "administrator";
		// alihkan ke halaman dashboard admin
		header("location:../pages/home_admin.php");
 
	// cek jika user login sebagai pegawai
	}else if($data['level']=="qip"){
		// buat session login dan username
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "qip";
		// alihkan ke halaman dashboard pegawai
		header("location:../pages/home_quality.php");
 
	// cek jika user login sebagai pengurus
	}else if($data['level']=="view"){
		// buat session login dan username
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "view";
		// alihkan ke halaman dashboard pengurus
		header("location:halaman_view.php");
 
	}else{
 
		// alihkan ke halaman login kembali
		header("location:../pages/login.php?pesan=gagal");
	}	
}else{
	header("location:../pages/login.php?pesan=gagal");
}
 
?>