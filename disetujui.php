<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn," UPDATE peminjaman_user SET status='disetujui' WHERE id='$id'");

header("Location: tampilkan.php");
?>
