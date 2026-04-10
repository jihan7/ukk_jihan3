<?php
include 'koneksi.php';
$id_alat = $_GET['id_alat'];
$data = mysqli_query($conn,"SELECT * FROM alat WHERE id_alat='$id_alat'");
$d = mysqli_fetch_array($data);
?>
<h3 class="text-xl font-bold mb-4">Edit Produk</h3>
<form method="post" action="produk_update.php" class="bg-white p-6 rounded shadow">
    <input type="hidden" name="id_alat" value="<?php echo $d['id_alat']; ?>">
    <div class="mb-4">
        <label class="block text-gray-700">ID Alat</label>
        <input type="number" name="id_alat" value="<?php echo $d['id_alat']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700">Nama Alat</label>
        <input type="text" name="nama_alat" value="<?php echo $d['nama_alat']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700">ID Kategori</label>
        <input type="text" name="id_kategori" value="<?php echo $d['id_kategori']; ?>" class="w-full px-3 py-2 border rounded" required>

    <div class="mb-4">
        <label class="block text-gray-700">Stock Barang</label>
        <input type="number" name="stok" value="<?php echo $d['stok']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700">Kondisi</label>
        <textarea name="kondisi" class="w-full px-3 py-2 border rounded" required><?php echo $d['kondisi']; ?></textarea>
    <div class="mb-4">

        <label class="block text-gray-700">Harga Barang</label>
        <input type="number" name="harga_alat" value="<?php echo $d['harga_alat']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>
  <div class="mb-4">

        <label>Ganti Foto</label>
        <input type="file" name="foto" value="<?php echo $d['foto']; ?>" class="w-full border rounded" required>
    </div>

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
</form>
