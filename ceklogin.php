<?php 
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$login = mysqli_query($conn,"SELECT * FROM user WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){

	$data = mysqli_fetch_assoc($login);

	// ✅ TAMBAHKAN INI (PENTING BANGET)
	$_SESSION['id'] = $data['id'];
	$_SESSION['username'] = $data['username'];
	$_SESSION['level'] = $data['level'];

	if($data['level']=="admin"){
		header("location:halaman_admin.php");

	}else if($data['level']=="pegawai"){
		header("location:halaman_pegawai.php");

	}else if($data['level']=="peminjam"){
		header("location:halaman_peminjam.php");

	}else{
		header("location:index.php?pesan=gagal");
	}

}else{
	header("location:index.php?pesan=gagal");
}
?>