<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
       
    
        <div class="w-64 sidebar-fixed bg-[#4988C4] text-white min-h-screen">
            <div class="p-4 sticky top-0 bg-[#4988C4]">
                <h2 class="text-xl font-bold">Admin Panel</h2>
            </div>
            <nav class="mt-4">
                 <a href="?modul=produk" class="block py-2 px-4 hover:bg-[#E9E3DF]">Produk/Alat</a>
                 <a href="?modul=user" class="block py-2 px-4 hover:bg-[#86B0BD]">User</a>
                 <a href="?modul=kategori" class="block py-2 px-4 hover:bg-[#86B0BD]">Kategori</a>
                 <a href="?modul=peminjaman" class="block py-2 px-4 hover:bg-[#86B0BD]">Peminjaman</a>
                 <a href="?modul=log" class="block py-2 px-4 hover:bg-[#86B0BD]">Log Aktivitas</a>
                 <a href="?modul=logout" class="block py-2 px-4 hover:bg-[#86B0BD]">Logout</a>
                 
            </nav>
        </div>
        

        <div class="flex-1 p-6">
            <?php
            $modul = isset($_GET['modul']) ? $_GET['modul'] : 'produk';
            switch ($modul) {
              case 'produk':
                    include 'produk_list.php';
                    break;
                case 'user':
                    include 'user_tampilkan.php';
                    break;
                case 'kategori':
                    include 'kategori_list.php';
                    break;
                case 'peminjaman':
                    include 'tampilkan.php';
                    break;
                case 'log':
                    include 'log.php';
                    break;
                case 'logout':
                    include 'logout.php';
                    break;
                default:
                    include 'produk_list.php';
            }
            ?>
        </div>
    </div>
</body>
</html>
