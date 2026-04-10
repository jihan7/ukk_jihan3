<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$level = $_POST['level'];
$alamat = $_POST['alamat'];
$no_telp = $_POST['no_telp'];

mysqli_query($conn,"INSERT INTO user VALUES('$id','$nama','$username','$password','$level','$alamat','$no_telp')");

header("location:halaman_admin.php?modul=user");
?>


