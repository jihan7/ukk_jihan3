
<?php 
// koneksi database
include 'koneksi.php';
 
// menangkap data yang di kirim dari form
$id_alat = $_POST['id_alat'];
$nama_alat = $_POST['nama_alat'];
$kategori = $_POST['kategori'];
$jumlah = $_POST['jumlah'];
$kondisi = $_POST['kondisi'];
$tanggal_input = $_POST['tanggal_input'];
    
// menginput data ke database
mysqli_query($conn,"insert into alat values('','$id_alat','$nama_alat','$kategori','$jumlah','$kondisi','$tanggal_input')");
 
// mengalihkan halaman kembali ke index.php
header("location:berhasil.php");
 
?>