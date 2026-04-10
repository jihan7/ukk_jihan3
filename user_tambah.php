<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
       <h3 class="text-xl font-bold mb-4">Tambah Produk</h3>
<form method="post" action="user_tambah_aksi.php" class="bg-white p-6 rounded shadow" enctype="multipart/form-data">

    <div class="mb-4">
        <label class="block text-gray-700">Nama</label>
        <input type="text" name="nama" class="w-full px-3 py-2 border rounded" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700">username</label>
        <input type="text" name="username" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Password</label>
        <input type="password" name="password" class="w-full px-3 py-2 border rounded" required>
    </div>
    <div class="mb-4">
        <label class="block text-gray-700">Level</label>
        <input type="text" name="level" class="w-full px-3 py-2 border rounded" required>
    </div>
        <div class="mb-4">
        <label class="block text-gray-700">Alamat</label>
        <input type="text" name="alamat" class="w-full px-3 py-2 border rounded" required>
    </div>
        <div class="mb-4">
        <label class="block text-gray-700">no_telp</label>
        <input type="number" name="no_telp" class="w-full px-3 py-2 border rounded" required>
    </div>
    
    

  <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
</form>
</body>
</html>