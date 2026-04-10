
<?php 
// koneksi database
include 'koneksi.php';
 
// menangkap data yang di kirim dari form
$id_peminjaman = $_POST['id_peminjaman'];
$id = $_POST['id'];
$tanggal_pinjam = $_POST['tanggal_pinjam'];
$tanggal_kembali = $_POST['tanggal_kembali'];
$status = $_POST['status'];

// menginput data ke database
mysqli_query($conn,"insert into peminjaman values('$id_peminjaman','$id','$tanggal_pinjam','$tanggal_kembali','$status')");
 
// mengalihkan halaman kembali ke index.php
header("location:berhasil.php");
 
?>

<?php
include 'config.php';

if($_POST) {
    $id_barang = $_POST['id_barang'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    $tanggal_sewa = $_POST['tanggal_sewa'];
    $lama_sewa = $_POST['lama_sewa'];
    
    // Ambil harga dari database
    $barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id_barang'"));
    $total_bayar = $barang['harga_sewa_hari'] * $lama_sewa;
    
    // Simpan ke database
    $sql = "INSERT INTO peminjaman (nama_barang, nama_peminjam, alamat, telepon, tanggal_sewa, lama_sewa, total_bayar) VALUES (
        '{$barang['nama_barang']}', '$nama', '$alamat', '$telepon', '$tanggal_sewa', '$lama_sewa', '$total_bayar'
    )";
    
    if(mysqli_query($koneksi, $sql)) {
        // Kurangi stok
        mysqli_query($koneksi, "UPDATE barang SET stok = stok - 1 WHERE id = '$id_barang'");
        echo "<script>
            alert('✅ Peminjaman berhasil disimpan! Total: Rp ".number_format($total_bayar).");
            window.location='index.php';
        </script>";
    } else {
        echo "<script>alert('❌ Error: ".mysqli_error($koneksi)."'); history.back();</script>";
    }
}
?>