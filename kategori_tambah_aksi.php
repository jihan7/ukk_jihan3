<?php
include 'koneksi.php';

$id_kategori = $_POST['id_kategori'];
$nama_kategori = $_POST['nama_kategori'];

mysqli_query($conn,"INSERT INTO kategori VALUES('$id_kategori','$nama_kategori')");

header("location:halaman_admin.php?modul=kategori");
?>





