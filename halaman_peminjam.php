<?php
session_start();

// Cek login
if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Ambil data alat
$query = mysqli_query($conn, "SELECT * FROM alat ORDER BY id_alat DESC");

 
// ambil input search
$search = isset($_GET['search']) ? $_GET['search'] : '';

// query sesuai tabel kamu
$query = mysqli_query($conn, "
SELECT alat.*, kategori.nama_kategori 
FROM alat 
LEFT JOIN kategori ON alat.id_kategori = kategori.id_kategori
WHERE alat.nama_alat LIKE '%$search%' 
   OR kategori.nama_kategori LIKE '%$search%'
");

// cek error
if(!$query){
    die("Query error: " . mysqli_error($conn));
}


$id_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoSport Rent - Halaman Peminjam</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class=" flex flex-col min-h-screen">

<!-- Navbar -->
<nav class="bg-white shadow-md">
    <div class="container mx-auto flex items-center justify-between py-2 px-6 h-16">

        <!-- LOGO -->
        <div class="flex items-center space-x-3">
            <a href="halaman_peminjam.php">
                <img src="img/logoukk-removebg-preview.png" class="w-24">
            </a>
            <span class="text-2xl font-bold">GoSport Rent</span>
        </div>

        <!-- SEARCH BAR -->
        <form method="GET" action="halaman_peminjam.php" class="w-1/2 mx-6 flex gap-2">
            <input 
                type="text" 
                name="search" 
                placeholder="Cari alat..." 
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                class="w-full border px-4 py-2 rounded-full"
            >
        </form>
        <!-- peminjaman -->
         <a href="hal_kelola_peminjaman.php?id_alat=<?php echo $data['id_alat']; ?>" 
   class="bg-black text-white px-6 py-3 rounded-2xl font-bold hover:bg-blue-600">
  Kelola Peminjaman
</a>
        <!-- LOGOUT -->
        <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-3xl hover:opacity-80">
            Logout
        </a>
    </div>
</nav>

<?php
// Ambil kategori yang dipilih atau kosongkan
$kategori_filter = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Ambil semua kategori untuk navbar
$query_kategori = mysqli_query($conn, "SELECT * FROM kategori");
if(!$query_kategori){
    die("Query error: " . mysqli_error($conn));
}
?>

<!-- NAVBAR KATEGORI - DI SEJAJARKAN -->
<div class="bg-white shadow-md mx-6 mt-6 rounded-xl p-4">
    <div class="flex justify-center items-center flex-wrap gap-4">
        <a href="?kategori=" 
           class="<?php echo $kategori_filter == '' ? 'bg-[#4988C4] text-white' : 'bg-[#BDE8F5]'; ?> px-6 py-3 rounded-3xl font-semibold hover:bg-[#4988C4] hover:text-white transition-all">
            Semua Kategori
        </a>
        <?php while($k = mysqli_fetch_assoc($query_kategori)){ ?>
            <a href="?kategori=<?php echo $k['id_kategori']; ?>&search=<?php echo urlencode($search); ?>" 
               class="<?php echo $kategori_filter == $k['id_kategori'] ? 'bg-[#4988C4] text-white' : 'bg-[#BDE8F5]'; ?> px-6 py-3 rounded-3xl font-semibold hover:bg-[#4988C4] hover:text-white transition-all">
                <?php echo $k['nama_kategori']; ?>
            </a>
        <?php } ?>
    </div>
</div>

<?php
// mengambil kategori dan search unt filter produk
$kategori_filter = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$where_conditions = [];
$params = [];

if($kategori_filter > 0){
    $where_conditions[] = "a.id_kategori = $kategori_filter";
}

if(!empty($search)){
    $where_conditions[] = "a.nama_alat LIKE '%$search%'";
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

$sql = "SELECT a.*, k.nama_kategori FROM alat a 
        LEFT JOIN kategori k ON a.id_kategori = k.id_kategori 
        $where_clause 
        ORDER BY a.nama_alat ASC";

$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query error: " . mysqli_error($conn));
}

$jumlah_produk = mysqli_num_rows($result);
?>

<!-- judul -->
<section class="">
    <?php if($kategori_filter != ''){ 
        $kategori_nama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_kategori FROM kategori WHERE id_kategori='$kategori_filter'"));
    ?></br>
    <h1 class="text-4xl font-arial font-semibold text-center py-2 mx-6 rounded-lg">
        <?php echo $kategori_nama['nama_kategori'] ?? 'Semua'; ?>
    </h1></br>
    <?php } ?>
<?php 
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'nama';
?>

<!-- jumlah produk ditemukan -->
<div class="container mx-auto px-6 mt-4">
    <p class="font-semibold text-gray-600 ">
        Menampilkan <?php echo $jumlah_produk; ?> dari <?php echo $jumlah_produk; ?> produk
    </p>
</div></br></br>

<!-- FORM HIDDEN UNTUK SORT -->
<form method="GET" class="hidden">
    <input type="hidden" name="kategori" value="<?php echo $kategori_filter; ?>">
    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
</form>
    <div class="container mx-auto py-4 px-6">
        <?php if($jumlah_produk == 0){ ?>
            <div class="text-center py-12">
                <p class="text-2xl text-gray-500 mb-4">Produk tidak ditemukan</p>
                <a href="halaman_peminjam.php" class="bg-[#4988C4] text-white px-6 py-3 rounded-3xl font-semibold hover:opacity-80">
                    Kembali ke Semua Produk
                </a>
            </div>
        <?php } else { ?>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php while($a = mysqli_fetch_assoc($result)){ ?>


                
                    <!-- CARD PRODUK -->
                    <div class="bg-white rounded-xl px-2 py-2 shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                        <img src="img/<?php echo htmlspecialchars($a['foto']); ?>" 
                             class="w-full h-48 object-cover" alt="<?php echo htmlspecialchars($a['nama_alat']); ?>">
    
                        <div class="p-4">
                            <h3 class="text-lg font-semibold mb-2 line-clamp-2">
                                <?php echo htmlspecialchars($a['nama_alat']); ?>
                            </h3>
    
                            <p class="text-gray-500 text-sm mb-1">
                                Kategori: <?php echo htmlspecialchars($a['nama_kategori']); ?>
                            </p>
    
                            <p class="text-gray-600 text-sm mb-2">
                                Stok: <span class="font-semibold"><?php echo $a['stok']; ?></span>
                            </p>
    
                            <p class="text-blue-600 font-bold text-xl mb-4">
                                Rp <?php echo number_format($a['harga_alat']); ?>
                            </p>
    
                            <a href="sewa.php?id=<?php echo $a['id_alat']; ?>" 
                               class="w-full block bg-[#4988C4] text-white py-2 rounded-3xl text-center font-semibold hover:bg-[#3a6fb0] transition-all">
                               Sewa Sekarang
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>


<!-- Footer -->
<footer class="bg-blue-50 mt-auto py-10">
    <div class="container mx-auto px-6 flex flex-wrap justify-between">

        <div class="space-y-3">
            <img src="img/logoukk-removebg-preview.png" class="w-32"/>
            <p class="text-gray-500">
                halo@jinan.com <br> (083843774210)
            </p>
        </div>

        <div>
            <h4 class="font-bold mb-2">Informasi</h4>
            <ul class="space-y-1">
                <li><a href="#">Cara Memesan</a></li>
                <li><a href="#">Cara Pengembalian</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-bold mb-2">Tentang</h4>
            <ul class="space-y-1">
                <li><a href="#">About Us</a></li>
                <li><a href="#">History</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-bold mb-2">Company</h4>
            <ul class="space-y-1">
                <li><a href="#">Support Center</a></li>
                <li><a href="#">Customer Support</a></li>
            </ul>
        </div>

    </div>
</footer>
<?php
$id = $_SESSION['id'];

mysqli_query($conn, "
    INSERT INTO log_aktivitas (id, aktivitas, tanggal)
    VALUES ('$id', 'Melakukan peminjaman alat', NOW())
") or die(mysqli_error($conn));
?>
</body>
</html>