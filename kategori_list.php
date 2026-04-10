<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>list produk</title>
</head>
<body>
    <h2 class="text-2xl font-bold mb-4">Daftar Produk</h2>
<a href="?modul=kategori&aksi=kategori_tambah" style="background-color: #456882;" class="text-white px-4 py-2 rounded mb-4 inline-block hover:opacity-80">Tambah Kategori</a>
<table class="min-w-full bg-white border">
    <thead>
        <tr class="bg-gray-200">
            <th class="py-2 px-4 border">No</th>
            <th class="py-2 px-4 border">ID Kategori</th>
            <th class="py-2 px-4 border">Nama Kategori</th>
            <th class="py-2 px-4 border">Aksi</th>

        </tr>
    </thead>
    <tbody>
        <?php
        include 'koneksi.php';
        $no = 1;
        $data = mysqli_query($conn,"SELECT * FROM kategori");
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td class="py-2 px-4 border"><?php echo $no++; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['id_kategori']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['nama_kategori']; ?></td>
            <td class="py-2 px-4 border">
                <a href="?modul=kategori&aksi=edit&id_kategori=<?php echo $d['id_kategori']; ?>" class="text-blue-500">Edit</a> |
                <a href="kategori_hapus.php?id_kategori=<?php echo $d['id_kategori']; ?>" onclick="return confirm('Yakin hapus?')" class="text-red-500">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php
if (isset($_GET['aksi'])) {
    if ($_GET['aksi'] == 'kategori_tambah') {
        include 'kategori_tambah.php';
    } elseif ($_GET['aksi'] == 'edit') {
        include 'kategori_edit.php';
    }
}
?>
</body>
</html>