<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>list produk</title>
</head>
<body>
    <h2 class="text-2xl font-bold mb-4">Daftar Produk</h2>
<a href="?modul=pengembalian&aksi=pengembalian" style="background-color: #456882;" class="text-white px-4 py-2 rounded mb-4 inline-block hover:opacity-80">Tambah Kategori</a>
<table class="min-w-full bg-white border">
    <thead>
        <tr class="bg-gray-200">
            <th class="py-2 px-4 border">No</th>
            <th class="py-2 px-4 border">ID pengembalian</th>
            <th class="py-2 px-4 border">ID Peminjaman</th>
            <th class="py-2 px-4 border">Tanggal Pengembalian</th>
            <th class="py-2 px-4 border">Denda</th>
            <th class="py-2 px-4 border">Kondisi Alat</th>
            <th class="py-2 px-4 border">Aksi</th>
         

        </tr>
    </thead>
    <tbody>
        <?php
        include 'koneksi.php';
        $no = 1;
        $data = mysqli_query($conn,"SELECT * FROM pengembalian");
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td class="py-2 px-4 border"><?php echo $no++; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['id_pengembalian']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['id_peminjaman']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['tanggal_pengembalian']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['denda']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['kondisi_alat']; ?></td>
            <td class="py-2 px-4 border">
                <a href="?modul=pengembalian&aksi=edit&id=<?php echo $d['id_pengembalian']; ?>" class="text-blue-500 hover:text-blue-700">Edit</a>
                <a href="?modul=pengembalian&aksi=hapus&id=<?php echo $d['id_pengembalian']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>


</body>
</html>