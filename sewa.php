<?php
session_start();
include 'koneksi.php';

// cek login
if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

// cek id dari URL
if(!isset($_GET['id'])){
    die("ID alat tidak ditemukan!");
}

$id = $_SESSION['id'];
$id_alat = $_GET['id'];

// ambil data alat (LENGKAP)
$query = mysqli_query($conn, "SELECT * FROM alat WHERE id_alat='$id_alat'");
$d = mysqli_fetch_assoc($query);

//pinjam alat, simpan ke tabel peminjaman
$query = mysqli_query($conn, "INSERT INTO peminjaman_user (id, id_alat, jumlah, status, tanggal_pinjam)
VALUES ('$id', '$id_alat', ..., 'dipinjam', NOW())");
// cek data ada atau tidak
if(!$d){
    die("Data alat tidak ditemukan!");
}

// ambil nama alat
$nama_alat = $d['nama_alat'];

// simpan log
$aktivitas = "Menyewa alat: ".$nama_alat;
echo "ID LOGIN: " . $_SESSION['id'];
mysqli_query($conn, "INSERT INTO log_aktivitas (id, aktivitas) 
VALUES ('$id', '$aktivitas')");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Form Sewa</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded-xl shadow">

<h2 class="text-xl font-bold mb-4 text-center">Form Peminjaman</h2>

<form action="sewa_aksi.php" method="POST" class="space-y-3">

    <!-- ID ALAT -->
    <input type="hidden" name="id_alat" value="<?= $d['id_alat'] ?>">
    <input type="hidden" id="harga" value="<?= $d['harga_alat'] ?>">

    <!-- NAMA BARANG -->
    <div>
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" 
               value="<?= $d['nama_alat'] ?>" 
               class="w-full border p-2 rounded bg-gray-100" readonly>
    </div>

    <!-- NAMA -->
    <div>
        <label>Nama</label>
        <input type="text" name="nama" class="w-full border p-2 rounded" required>
    </div>

    <!-- ALAMAT -->
    <div>
        <label>Alamat</label>
        <input type="text" name="alamat" class="w-full border p-2 rounded" required>
    </div>

    <!-- TELEPON -->
    <div>
        <label>Telepon</label>
        <input type="number" name="telepon" class="w-full border p-2 rounded" required>
    </div>

    <!-- JUMLAH -->
    <div>
        <label>Jumlah</label>
        <input type="number" name="jumlah" id="jumlah" class="w-full border p-2 rounded" required>
    </div>

    <!-- TANGGAL -->
    <div>
        <label>Tanggal Sewa</label>
        <input type="date" name="tanggal_sewa" class="w-full border p-2 rounded" required>
    </div>

    <!-- LAMA -->
    <div>
        <label>Lama Sewa</label>
        <input type="number" name="lama_sewa" id="lama" class="w-full border p-2 rounded" required>
    </div>

    <!-- TOTAL -->
    <div>
        <label>Total Bayar</label>
        <input type="number" name="total_bayar" id="total" 
               class="w-full border p-2 rounded bg-gray-100" readonly>
    </div>

    <button class="w-full bg-blue-500 text-white py-2 rounded">
        Sewa
    </button>

</form>
</div>

<script>
function hitung(){
    let harga = document.getElementById('harga').value;
    let jumlah = document.getElementById('jumlah').value;
    let lama = document.getElementById('lama').value;

    let total = harga * jumlah * lama;
    document.getElementById('total').value = total;
}

document.getElementById('jumlah').addEventListener('input', hitung);
document.getElementById('lama').addEventListener('input', hitung);
</script>

</body>
</html>