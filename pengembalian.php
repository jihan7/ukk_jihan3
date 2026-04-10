<?php
session_start();
include 'koneksi.php';

// Cek apakah id ada
if(isset($_GET['id_peminjaman'])){
    $id_peminjaman = $_GET['id_peminjaman'];

    $query = mysqli_query($conn, "UPDATE peminjaman 
    SET status='dikembalikan' 
    WHERE id_peminjaman='$id_peminjaman'");

    if($query){
        header("Location: peminjaman.php?pesan=berhasil");
    }else{
        echo "Gagal update: " . mysqli_error($conn);
    }

}else{
    echo "ID tidak ditemukan!";
}
?>