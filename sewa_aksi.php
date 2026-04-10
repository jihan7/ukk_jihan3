<?php
include 'koneksi.php';

// ambil data dari form
$nama_barang = $_POST['nama_barang'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$telepon = $_POST['telepon'];
$jumlah = $_POST['jumlah'];
$tanggal_sewa = $_POST['tanggal_sewa'];
$lama_sewa = $_POST['lama_sewa'];
$total_bayar = $_POST['total_bayar'];
$id_alat = $_POST['id_alat'];

// validasi
if(empty($id_alat)){
    die("ID alat kosong!");
}

// simpan ke tabel
$query = mysqli_query($conn, "
INSERT INTO peminjaman_user 
(nama_barang, nama, alamat, telepon, tanggal_sewa, lama_sewa, total_bayar, ststus, id_alat, jumlah)
VALUES
('$nama_barang','$nama','$alamat','$telepon','$tanggal_sewa','$lama_sewa','$total_bayar','pending','$id_alat','$jumlah')
");

// cek error
if(!$query){
    die("Error: " . mysqli_error($conn));
}

// redirect
header("Location: berhasil.php");
exit;
?>