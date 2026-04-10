<?php
session_start();
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM alat ORDER BY id_alat DESC");

echo "<div style='display:flex; flex-wrap:wrap; gap:20px;'>";

while($data = mysqli_fetch_assoc($query)){
    echo "
    <div style='width:200px; border:1px solid #ccc; border-radius:10px; padding:10px; text-align:center;'>
        <img src='img/".$data['foto']."' width='100%' style='height:150px; object-fit:cover; border-radius:8px;'>
        <h4>".$data['nama_alat']."</h4>
        <p>Stok: ".$data['stok']."</p>
        <p>Rp ".$data['harga_alat']."</p>

        <a href='sewa.php?id=".$data['id_alat']."' 
           style='display:block; margin-top:10px; background:#3498db; color:white; padding:8px; border-radius:5px; text-decoration:none;'>
           Sewa
        </a>
    </div>
    ";
}

echo "</div>";
?>