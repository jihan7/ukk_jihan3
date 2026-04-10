
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Login</title>

  

  <!-- Custom CSS -->
 
</head>
<body class="bg-[#BDE8F5] flex items-center justify-center min-h-screen">
  <div class="login-container bg-white inline-block p-4 rounded-lg">
    <h2 class="text-3xl font-bold mb-4 text-[#87def8] text-center">Masuk</h2>
<form method="POST" action="ceklogin.php">
      <div class="form-group mb-4">
        <label class="block text-gray-700 mb-2" for="username">Username</label>
        <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none fokus:ring-2 focus:ring-blue-500"type="text" id="username" name="username"  placeholder="Username Anda" required />
      </div>
      <div class="form-group mb-4">
        <label class="block text-gray-700 mb-2" for="password">Password:</label>
        <input class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" type="password" id="password" name="password" placeholder="Your Password" required />
      </div>
      <button type="submit" class="btn btn-success w-100 mt-3 fw-bold bg-[#4988C4] text-white px-4 py-2 rounded-3xl">Login</button>
    </form>
    <button class=""></button>
    <div class="mt-4 text-center">
      <p class="text-gray-600">Belum punya akun? <a href="register.php" class="text-blue-500 hover:underline">Daftar di sini</a></p>
  </div>
</body>
</html>