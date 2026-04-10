<?php
session_start();
include 'koneksi.php';

$id = $_SESSION['id']; // id user login
$aktivitas = "Melakukan peminjaman alat";

?>
<?php

include 'koneksi.php';

// wajib login
if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

// ambil semua log + username
$query = mysqli_query($conn, "
SELECT log_aktivitas.*, user.username 
FROM log_aktivitas 
JOIN user ON log_aktivitas.id = user.id 
ORDER BY tanggal DESC
");

if(!$query){
    die("Query error: " . mysqli_error($conn));
}
?>

<h2 class="text-2xl font-bold mb-4">Daftar Produk</h2>
<a href="log_hapus.php?id_log=<?= $data['id_log'] ?>" onclick="return confirm('Yakin hapus semua log?')" style="background-color: #ef4444;" class="text-white px-4 py-2 rounded mb-4 inline-block hover:opacity-80">Hapus Semua</a>

<table class="min-w-full bg-white border">
 <thead>
<tr class="bg-gray-200 ">
    <th class="py-2 px-4 border">No</th>
    <th class="py-2 px-4 border">User</th>
    <th class="py-2 px-4 border">Aktivitas</th>
    <th class="py-2 px-4 border">Tanggal</th>
    <th class="py-2 px-4 border">Aksi</th>
</tr>
 </thead>
<?php 
$no = 1;
while($data = mysqli_fetch_assoc($query)):
?>

<tr>
    <td class="py-2 px-4 border"><?= $no++ ?></td>
    <td class="py-2 px-4 border"><?= $data['username'] ?></td>
    <td class="py-2 px-4 border"><?= $data['aktivitas'] ?></td>
    <td class="py-2 px-4 border"><?= $data['tanggal'] ?></td>
    <td class="py-2 px-4 border">
        <a href="log_hapus.php?id_log=<?= $data['id_log'] ?>" onclick="return confirm('Yakin hapus?')" class="text-red-500">Hapus</a>   
</tr>

<?php endwhile; ?>
</table>