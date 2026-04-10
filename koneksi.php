<?php
$host = "127.0.0.1"; // lebih aman daripada localhost
$user = "root";
$pass = "";
$db   = "ukk_jihan";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>