<?php
include 'koneksi.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];

switch($aksi) {
    case 'setujui':
        mysqli_query($conn, "UPDATE peminjaman_user SET ststus='disetujui' WHERE id='$id'");
        break;
        
    case 'tolak':
        mysqli_query($conn, "UPDATE peminjaman_user SET ststus='ditolak' WHERE id='$id'");
        break;
        
    case 'dipinjam':
        mysqli_query($conn, "UPDATE peminjaman_user SET ststus='dipinjam' WHERE id='$id'");
        break;
        
    case 'pengembalian':
        mysqli_query($conn, "UPDATE peminjaman_user SET ststus='pengembalian' WHERE id='$id'");
        break;
        
    case 'dikembalikan':
        mysqli_query($conn, "UPDATE peminjaman_user SET ststus='dikembalikan' WHERE id='$id'");
        break;
}

header("location: halaman_admin.php?modul=peminjaman"); 
?>