<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>list produk</title>
</head>
<body>
    <h2 class="text-2xl font-bold mb-4">Daftar User</h2>
<a href="?modul=user&aksi=tambah" style="background-color: #456882;" class="text-white px-4 py-2 rounded mb-4 inline-block hover:opacity-80">Tambah User</a>
<table class="min-w-full bg-white border">
    <thead>
        <tr class="bg-gray-200">
            <th class="py-2 px-4 border">No</th>
			<th class="py-2 px-4 border">ID</th>
            <th class="py-2 px-4 border">Nama</th>
            <th class="py-2 px-4 border">Username</th>
            <th class="py-2 px-4 border">Password</th>
            <th class="py-2 px-4 border">Level</th>
            <th class="py-2 px-4 border">Alamat</th>
            <th class="py-2 px-4 border">no_telepon</th>
            <th class="py-2 px-4 border">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include 'koneksi.php';
        $no = 1;
        $data = mysqli_query($conn,"SELECT * FROM user");
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td class="py-2 px-4 border"><?php echo $no++; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['id']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['nama']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['username']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['password']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['level']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['alamat']; ?></td>
            <td class="py-2 px-4 border"><?php echo $d['no_telp']; ?></td>
            <td class="py-2 px-4 border">
                <a href="?modul=produk&aksi=edit&id=<?php echo $d['id']; ?>" class="text-blue-500">Edit</a> |
                <a href="produk_hapus.php?id=<?php echo $d['id']; ?>" onclick="return confirm('Yakin hapus?')" class="text-red-500">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php
if (isset($_GET['aksi'])) {
    if ($_GET['aksi'] == 'tambah') {
        include 'user_tambah.php';
    } elseif ($_GET['aksi'] == 'edit') {
        include 'produk_edit.php';
    }
}
?>
</body>
</html>