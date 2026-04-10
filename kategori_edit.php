<?php
include 'koneksi.php';
$id_kategori = $_GET['id_kategori'];
$data = mysqli_query($conn,"SELECT * FROM kategori WHERE id_kategori='$id_kategori'");
$d = mysqli_fetch_array($data);
?>
<h3 class="text-xl font-bold mb-4">Edit Kategori</h3>
<form method="post" action="kategori_update.php" class="bg-white p-6 rounded shadow">
    <input type="hidden" name="id_kategori" value="<?php echo $d['id_kategori']; ?>">
    <div class="mb-4">
        <label class="block text-gray-700">ID Kategori</label>
        <input type="number" name="id_kategori" value="<?php echo $d['id_kategori']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700"> Nama Kategori</label>
        <input type="text" name="nama_kategori" value="<?php echo $d['nama_kategori']; ?>" class="w-full px-3 py-2 border rounded" required>
    </div>

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
</form>
