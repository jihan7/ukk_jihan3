<?php
include 'koneksi.php';

$id_kategori = $_GET['id_kategori'];

mysqli_query($conn,"DELETE FROM kategori WHERE id_kategori='$id_kategori'");
 
header("location:halaman_admin.php?modul=kategori");
?>