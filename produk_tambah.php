<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tambah produk</title>
</head>
<body>
    <h3 class="text-xl font-bold mb-4">Tambah Produk</h3>
<form method="post" action="produk_tambah_aksi.php" class="bg-white p-6 rounded shadow" enctype="multipart/form-data">

    <div class="mb-4">
        <label class="block text-gray-700">Nama Alat</label>
        <input type="text" name="nama_alat" class="w-full px-3 py-2 border rounded" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700">Stock Barang</label>
        <input type="number" name="stok" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">ID Kategori</label>
        <input type="text" name="id_kategori" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Kondisi</label>
        <select name="kondisi" class="w-full px-3 py-2 border rounded" required>
            <option value="">-- Pilih Kondisi --</option>
            <option value="Baik">Baik</option>
            <option value="Rusak">Rusak</option>
        </select>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Harga Alat</label>
        <input type="number" name="harga_alat" class="w-full px-3 py-2 border rounded" value="<?php echo number_format($row[$harga_alat], 0, ',', ',.'); ?>" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Foto</label>
        <input type="file" name="foto">
    </div>

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
</form>
</body>
</html>
