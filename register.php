<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<form action="proses_register.php" method="POST"
 class="bg-[#BDE8F5] p-6 rounded-xl shadow-md w-96 max-w-md">

  <h2 class="text-2xl font-bold text-center mb-4 text-[#13b3e4]">Register</h2>

  <input type="text" name="nama" placeholder="nama"
   class="w-full border-b p-2 mb-4 focus:outline-none " required>

  <input type="text" name="username" placeholder="username"
   class="w-full border-b p-2 mb-4 focus:outline-none" required>

  <input type="password" name="password" placeholder="Password"
   class="w-full border-b p-2 mb-4 focus:outline-none" required>

   <input type="text" name="level" placeholder="Tulis peminjam"
   class="w-full border-b p-2 mb-6 focus:outline-none" required>

   <input type="text" name="alamat" placeholder="Alamat"
   class="w-full border-b p-2 mb-6 focus:outline-none" required>

    <input type="text" name="telepon" placeholder="Telepon" 
   class="w-full border-b p-2 mb-6 focus:outline-none" required>

  <button type="submit"
   class="w-full bg-[#1abef0] text-white py-2 rounded-lg hover:bg-blue-600">
    Daftar
  </button>

</form>
</body>
</html>
