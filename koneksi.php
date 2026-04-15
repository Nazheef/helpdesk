<?php
$host = 'localhost';
$db   = 'db_pengaduan';
$user = "root";
$pass = "";



$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}


?>