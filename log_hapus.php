<?php
include 'koneksi.php';

if(isset($_GET['id_log'])){
    $id_log = $_GET['id_log'];

    mysqli_query($conn, "DELETE FROM log_aktivitas WHERE id_log='$id_log'");
}

header("Location: halaman_admin.php?modul=log");
exit;
?>