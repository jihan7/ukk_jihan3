
<?php
var_dump($_POST);

session_start();
include 'koneksi.php';

// ambil data

$nama_alat = $_POST['nama_alat'];
$id_kategori = $_POST['id_kategori'];
$stok = $_POST['stok'];
$kondisi = $_POST['kondisi'];
$harga_alat = $_POST['harga_alat'];

// cek file (FIX DI SINI)
$foto = '';
if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
    $foto = time().'_'.$_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp, "img/".$foto);
}

// simpen data alat
$query1 = mysqli_query($conn,"INSERT INTO alat 
(nama_alat, id_kategori, stok, kondisi, harga_alat, foto) 
VALUES ('$nama_alat','$id_kategori','$stok','$kondisi','$harga_alat','$foto')");

$aktivitas = "Menambahkan alat baru: ".$nama_alat;

if(!$query1){
    die("Error simpan alat: " . mysqli_error($conn));
}



echo "<script>
alert('Data berhasil disimpan!');
window.location='halaman_admin.php?modul=tambah_produk';
</script>";
?>