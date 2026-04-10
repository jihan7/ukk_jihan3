
<?php
include 'koneksi.php';

$id_kategori = $_POST['id_kategori'];
$nama_kategori = $_POST['nama_kategori'];


mysqli_query($conn,"UPDATE kategori SET id_kategori='$id_kategori', nama_kategori='$nama_kategori' WHERE id_kategori='$id_kategori'");

header("location:halaman_admin.php?modul=kategori");


?>
