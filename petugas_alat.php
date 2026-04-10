<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>list produk</title>
</head>
<body>
    <h2 class="text-2xl font-bold mb-4">Daftar Produk</h2>
<div class="flex gap-2 mb-4">
    <a href="?modul=produk&aksi=tambah" style="background-color: #456882;" class="text-white px-4 py-2 rounded inline-block hover:opacity-80">Tambah Produk</a>
    <a href="?modul=produk&aksi=pCetak" style="background-color: #456882;" class="text-white px-4 py-2 rounded inline-block hover:opacity-80">Cetak</a>
</div>
<table class="min-w-full bg-white border">
    <thead>
        <tr class="bg-gray-200">
            <th class="py-2 px-4 border">No</th>
            <th class="py-2 px-4 border">ID Alat</th>
            <th class="py-2 px-4 border">Nama Alat</th>
            <th class="py-2 px-4 border">ID Kategori</th>
            <th class="py-2 px-4 border">Stok</th>
            <th class="py-2 px-4 border">Kondisi</th>
            <th class="py-2 px-4 border">Harga_Alat</th>
            <th class="py-2 px-4 border">foto</th>
            

        </tr>
    </thead>
    <tbody>
        <?php
        include 'koneksi.php';
        $no = 1;
        $data = mysqli_query($conn,"SELECT * FROM alat");
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td class="py-2 px-4 border"><?php echo $no++; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['id_alat']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['nama_alat']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['id_kategori']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['stok']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['kondisi']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['harga_alat']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['foto']; ?></td>
            
        </tr>
        <?php } ?>
    </tbody>
</table>


</body>
</html>