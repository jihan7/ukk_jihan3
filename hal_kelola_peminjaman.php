<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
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
         <a href="hal_kelola_peminjaman.php?id=<?php echo $_SESSION['id']; ?>" 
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
session_start();
include 'koneksi.php';
// wajib login
if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}
$id = mysqli_real_escape_string($conn, $_GET['id']);
$id_alat = mysqli_real_escape_string($conn, $_GET['id_alat']);

//  AMBIL JUDUL BUKU DULU 
$cekAlat = mysqli_query($conn, "SELECT nama_alat FROM alat WHERE id_alat = '$id_alat'");
$dataAlat = mysqli_fetch_assoc($id_alat);
$judulAlat = $dataAlat['nama_alat'];
$updateStatus = mysqli_query($conn, "UPDATE peminjaman SET ststus = 'Dikembalikan' WHERE id = '$id'");

if ($updateStatus) {
    // .TAMBAHKAN STOK BUKU 
    $tambahStok = mysqli_query($conn, "UPDATE alat SET stok = stok + 1 WHERE id = '$id_alat'");

    if ($tambahStok) {
        //  CATAT LOG AKTIVITAS (Member mengembalikan buku)
        log_aktivitas($conn, "Mengembalikan alat: $judulAlat", "Pengembalian");

        echo "<script>
                alert('Alat $judulAlat berhasil dikembalikan! Stok bertambah.');
                window.location='riwayat_member.php';
              </script>";
    } else {
        echo "Gagal update stok: " . mysqli_error($conn);
    }
} else {
    echo "Gagal memproses pengembalian: " . mysqli_error($conn);
}
?>


<!--pengembalian alat-->
<footer class="bg-gray-800 text-white text-center py-4 mt-auto">
    <div class="container mx-auto">
        &copy; 2024 GoSport Rent. All rights reserved.
    </div>
</footer>

</body>
</html>