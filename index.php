<?php

session_start();

if(!isset($_SESSION['id'])){
    $_SESSION['redirect'] = $_SERVER['REQUEST_URI']; // ⬅️ WAJIB ini
    header("Location: login.php");
    exit;
}

include 'koneksi.php';
// Ambil data alat
$query = mysqli_query($conn, "SELECT * FROM alat ORDER BY id_alat DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>web</title>
</head>
<body>
    <!--GoSport Rent-->
    <!---->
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
            <a class="hover:text-blue-500" href="index.php">Beranda</a>
            <a class="hover:text-blue-500" href="loginterlebihdahulu.php">Kategori</a>
            <a class="hover:text-blue-500" href="loginterlebihdahulu.php">Riwayat</a>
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
</nav>

    <!--hero selection-->
   <section class="px-6 container mx-auto flex justif-between items-center my-0 space-x-6">
    <div class="w-3/6">
        <h4 class="text-xl font-bold">Mulai Petualangan Anda</h4>
        <h3 class="text-5xl font-bold whitespace-nowrap ">RumahMu, Gym TerbaikMu</h3>
        <h4 class="text-gray-500 text-lg mb-7">Transformasi ruang kosong jadi tempat bakar kalori</h4>
       <a href="register.php" class="bg-red-500 text-white px-4 py-2 rounded-3xl">
       Buat Akun
    </a>
    </div>
    <img class="w-3/6" src="img/coursel-removebg-preview.png" >
   </section>
   
   <!--partner-->
   
    <section class="py-6 border-t border-b">
     <div class="container mx-auto flex justify-around items-center max-w-5xl">
          <div class="text-center">
                <img class="w-24 mx-auto" src="img/Fitness.jpg" alt="GYM"/>
                <p class="mt-2 text-gray-700 font-semibold">Fitness & Gym equipment</p>
          </div>
          <div class="text-center">
                <img class="w-24 mx-auto" src="img/Search Icons.jpg" alt="Cardio"/>
                <p class="mt-2 text-gray-700 font-semibold">Cardio & Outdoor</p>
           </div>
          <div class="text-center">
             <img class="w-24 mx-auto" src="img/tenda.jpg" alt="tenda"/>
            <p class="mt-2 text-gray-700 font-semibold">Adventure & Outdoor Sport</p>
        </div>
          <div class="text-center">
               <img class="w-24 mx-auto" src="img/badmin.jpg" alt="badmin"/>
                <p class="mt-2 text-gray-700 font-semibold">Sport Specific</p>
        </div>
       
     </div>
    </section>
</br>
<br/>
<!--judul-->
<section class="container mx-auto px-6">
 <h2 class="text-3xl font-bold mb-2">Produk Pilihan</h2>
    <p class="text-gray-500 text-lg mt-2 mb-5">Jasa penyewaan alat olahraga terbaik</p>
</section>
<!-- Produk -->
<section class="relative py-20">
    <div class="absolute inset-0 bg-[url('img/bg.png')] bg-cover bg-center"></div>
    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative flex flex-wrap gap-5 justify-center">
   

    <div class="flex flex-wrap gap-5 justify-center">
        <?php
        if(mysqli_num_rows($query) == 0){
            echo "<p class='text-gray-500'>Belum ada produk.</p>";
        } else {
            while($data = mysqli_fetch_assoc($query)){
        ?>
                <div class="w-56 bg-white rounded-xl shadow-md p-4 text-center hover:shadow-lg transition">
                    <img src="img/<?php echo $data['foto']; ?>" 
                         class="w-full h-40 object-cover rounded-md">

                    <h4 class="mt-2 font-semibold">
                        <?php echo $data['nama_alat']; ?>
                    </h4>

                    <p class="text-sm text-gray-500">
                        Stok: <?php echo $data['stok']; ?>
                    </p>

                    <p class="font-bold text-blue-600">
                        Rp <?php echo number_format($data['harga_alat']); ?>
                    </p>

                    <a href="loginterlebihdahulu.php?id=<?php echo $data['id_alat']; ?>" 
                       class="mt-2 inline-block bg-blue-500 text-white px-3 py-1 rounded hover:opacity-80">
                       Sewa
                    </a>
                </div>
        <?php
            }
        }
        ?>
    </div>
</section>

<!--ketentuan-->
<selection id="ketentuan">
    <div class="px-6 container mx-auto my-10">
        <h2 class="text-3xl font-bold mb-4 text-center">Ketentuan</h2>
        <h2 class="text-3xl font-bold mb-4 text-center">Sewa Alat Olahraga</h2>
        <p class="text-black mb-8 font-bold">Berikut Ketentuan:</p>
        <ol class="list-decimal list-inside space-y-4">
            <li>Pihak penyewa wajib membayar uang sewa,uang deposit dan, biaya kirim dimuka(cash/transfer).jumlah uang deposit berbeda-beda tergantung alat yang di pinjam. </li>
            <li>Pembayaran uang sewa,uang deposit dan, biaya kirim harus selesai sebelum barang dikirim.</li>
            <li>Uang deposit bisa di kembalikan setelah teknisi mengecek barang kembali dengan baik atau tidak.</li>
            <li>Barang harus dikembalikan dalam kondisi baik dan lengkap.</li>
            <li>Uang deposit bisa di ambil di 3(tiga) hari kerja uang akan di serahkan secara transfer ke rekening pelanggan.</li>
            <li>Apabila terjadi kerusakan atau hilang komponen(barang tidak sesuai dengan kondisi awal), maka akan dikenakan biaya penggantian atau service yang akan di potong dari uang deposit.</li>
        </ol>

    </div>
</selection>
<!--cara peminjaman-->
<section id="cara_peminjaman" class="py-6 border-t border-b">
    <div class="container mx-auto px-6 py-10 ">
        <h2 class="text-3xl font-bold mb-4">Cara Pemesanan</h2>
        <p class="text-gray-500 mb-8">Ikuti langkah-langkah mudah berikut untuk memesan produk kami:</p>
        <ol class="list-decimal list-inside space-y-4 text-gray-700">
            <li>Pilih produk yang ingin Anda sewa dari katalog kami.</li>
            <li>Tambahkan produk ke keranjang belanja Anda.</li>
            <li>Isi formulir pemesanan dengan informasi yang diperlukan.</li>
            <li>Lakukan pembayaran melalui metode yang tersedia.</li>
            <li>Tunggu konfirmasi pemesanan dan instruksi pengambilan produk.</li>
        </ol>
    </div>
</section>

     <!--footer-->
     <section class="px-6 container mt-auto flex justify-between bg-top bg-no-repeat pb-10" style="background-image : url('img/logo.jpg') text-gray-500;">
        <div class="space-y-3">
            <img src="img/logoukk-removebg-preview.png" class="w-32"/>
            <p class="mt-5 text-gray-500">halo@jinan.com<br/> (083843774210)</p>
        </div>
        <div>
            <h4 class="font-bold text-xl mb-4">Informasi</h4>
            <ul>
                <li><a href="#cara_peminjaman">Cara Peminjaman</a></li>
                <li><a href="">Cara Pengembalian</a></li>
                <li><a href="">About Us</a></li>
                <li><a href="">History</a></li> 
            </ul>
       </div>      
        <div>
            <h4 class="font-bold text-xl mb-4">Tentang</h4>
            <ul>
                <li><a href="">Support Center</a></li>
                <li><a href="">Customer Support</a></li>
                <li><a href="">About Us</a></li>
                <li><a href="">History</a></li> 
            </ul>
       </div>
         <div>
            <h4 class="font-bold text-xl mb-4">Company</h4>
            <ul>
                <li><a href="">Support Center</a></li>
                <li><a href="">Customer Support</a></li>
                <li><a href="">About Us</a></li>
                <li><a href="">History</a></li> 
            </ul>
       </div>
         
     </section>

</body>
</html>