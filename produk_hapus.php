<?php
include 'koneksi.php';

$id_alat = $_GET['id_alat'];

mysqli_query($conn,"DELETE FROM alat WHERE id_alat='$id_alat'");
 
$aktivitas = "Menghapus alat ID: ".$id_alat;

header("location:halaman_admin.php?modul=produk");
?>