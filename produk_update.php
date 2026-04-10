<?php
session_start();
include 'koneksi.php';

$id_alat = $_POST['id_alat'];
$nama_alat = $_POST['nama_alat'];
$id_kategori = $_POST['id_kategori'];
$stok = $_POST['stok'];
$kondisi = $_POST['kondisi'];
$harga_alat = $_POST['harga_alat'];
$nama_file = $_FILES['foto']['name'];

if($nama_file != ""){
    $tmp = $_FILES['foto']['tmp_name'];
    $nama_baru = time().'_'.$nama_file;

    move_uploaded_file($tmp, "upload/".$nama_baru);

    mysqli_query($conn,"UPDATE alat SET
        nama_alat='$nama_alat',
        id_kategori='$id_kategori',
        stok='$stok',
        kondisi='$kondisi',
        harga_alat='$harga_alat',
        foto='$nama_baru'
        WHERE id_alat='$id_alat'
    ");
}else{
    mysqli_query($conn,"UPDATE alat SET
        nama_alat='$nama_alat',
        id_kategori='$id_kategori',
        stok='$stok',
        kondisi='$kondisi',
        harga_alat='$harga_alat'
        WHERE id_alat='$id_alat'
    ");
}

// LOG
$id_user = $_SESSION['id_user'];
$aktivitas = "Mengedit alat ID: ".$id_alat;

mysqli_query($conn,"INSERT INTO log_aktivitas (id_user, aktivitas) 
VALUES ('$id_user','$aktivitas')");

header("location:halaman_admin.php?modul=produk");
?>