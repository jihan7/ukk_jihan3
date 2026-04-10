<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>GoSport Rent</title>
</head>
<body>
       <!--navbar-->
   <nav class="bg-white shadow-md">
    <div class="container mx-auto flex items-center justify-between py-2 px-6 h-16">
        <div class="flex items-center space-x-3">
            <a href="halaman_peminjam.php">
                <img src="img/logoukk-removebg-preview.png" class="w-24">
            </a>
            <span class="text-2xl font-bold">GoSport Rent</span>
        </div>
       
        <div class="space-x-6 font-semibold">
            <a class="hover:text-blue-500" href="halaman_peminjam.php">Beranda</a>
            <a class="hover:text-blue-500" href="kategori.php">Kategori</a>
            <a class="hover:text-blue-500" href="riwayat.php">Riwayat</a>
        </div>

        <div class="flex gap-2">
    <a href="login.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:opacity-80">
        Masuk
    </a>
    <a href="register.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl hover:opacity-80">
        Daftar
    </a>
</div>
    </div>
</nav></br></br>
    <!--berhasil-->
    <section class="px-6 container mx-auto flex justify-between items-center flex-col">
    <div class="container mx-auto px-6 bg-[#BDE8F5] text-[#0F2854] rounded-2xl p-8 inline text-center">
        <h1 class="text-2xl font-bold ">Login Terlebih Dahulu!</h1><br>
        <button><a href="login.php" class="border border-[#0F2854] px-4 py-2 rounded-lg">Masuk</a></button>
        <button><a href="register.php" class="border border-[#0F2854] px-4 py-2 rounded-lg">Daftar</a></button>
    </div>
 </section>
</body>
</html>