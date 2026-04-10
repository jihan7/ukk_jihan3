<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tambah produk</title>
</head>
<body>
    <h3 class="text-xl font-bold mb-4">Tambah Produk</h3>
<form method="post" action="kategori_tambah_aksi.php" class="bg-white p-6 rounded shadow">
    <div class="mb-4">
        <label class="block text-gray-700">ID</label>
        <input type="text" name="id_kategori" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Nama Kategori</label>
        <input type="text" name="nama_kategori" class="w-full px-3 py-2 border rounded" required>
    </div>

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
</form>
</body>
</html>
