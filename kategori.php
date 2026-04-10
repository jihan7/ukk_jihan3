<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// ambil semua kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Kategori</title>
</head>

<body class="bg-[#FFFFFF]">

<!-- NAVBAR -->
<nav class="bg-white shadow">
    <div class="container mx-auto flex items-center justify-between py-1 px-6 h-16">
         <div class="flex items-center space-x-3">
            <a href="halaman_peminjam.php">
                <img src="img/logoukk-removebg-preview.png" class="w-24">
            </a>
            <span class="text-2xl font-bold">GoSport Rent</span>
        </div>

        <div class="space-x-6 font-semibold">
            <a href="halaman_peminjam.php">Beranda</a>
            <a href="kategori.php">Kategori</a>
        </div>

        <a href="logout.php" class="bg-[#4988C4] text-white px-4 py-2 rounded-3xl">
            Logout
        </a>
    </div>
</nav>

<!-- BUTTON KATEGORI -->
<div class="flex justify-center flex-wrap gap-3 mt-6">
<?php while($k = mysqli_fetch_assoc($kategori)){ ?>
    <a href="#<?php echo $k['id_kategori']; ?>" 
       class="bg-[#BDE8F5] px-4 py-2 rounded-3xl hover:bg-[#4988C4] hover:text-white">
        <?php echo $k['nama_kategori']; ?>
    </a>
<?php } ?>
</div>

<?php
// ulang lagi query kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

while($k = mysqli_fetch_assoc($kategori)){
?>

<!-- SECTION PER KATEGORI -->
<section class="mt-10 bg-[#BDE8F5] mx-6 p-6 rounded-xl shadow">
    <h1 class="text-3xl font-bold text-center border py-3 bg-white mx-6 rounded-lg shadow">
        <?php echo $k['nama_kategori']; ?>
    </h1>

    <div id="<?php echo $k['id_kategori']; ?>" 
         class="container mx-auto px-6 mt-6">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

        <?php
        $id_kat = $k['id_kategori'];
        $alat = mysqli_query($conn, "SELECT * FROM alat WHERE id_kategori='$id_kat'");

        if(mysqli_num_rows($alat) == 0){
            echo "<p class='text-center col-span-4 text-gray-500'>Belum ada produk</p>";
        }

        while($a = mysqli_fetch_assoc($alat)){
        ?>

            <!-- CARD PRODUK -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition mb-auto">
                <img src="img/<?php echo $a['foto']; ?>" 
                     class="w-full h-50 object-cover">

                <div class="p-4">
                    <h3 class="text-lg font-semibold mb-1">
                        <?php echo $a['nama_alat']; ?>
                    </h3>

                    <p class="text-gray-500 text-sm mb-2">
                        Stok: <?php echo $a['stok']; ?>
                    </p>

                    <p class="text-blue-600 font-bold mb-3">
                        Rp <?php echo number_format($a['harga_alat']); ?>
                    </p>

                    <a href="sewa.php?id=<?php echo $a['id_alat']; ?>" 
                       class="bg-[#4988C4] text-white px-3 py-1 rounded-3xl text-sm">
                       Sewa
                    </a>
                </div>
            </div>

        <?php } ?>

        </div>
    </div>
</section>

<?php } ?>

</body>
</html>