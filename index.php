<?php
include 'koneksi.php';
//cek apakah tombol submit sudah ditekan atau belum
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //ambil data dari form
    $nama = $_POST["nama"];
    $laporan = $_POST["laporan"];
    
    $query = "INSERT INTO pengaduan (nama, laporan) VALUES ('$nama', '$laporan')";
    if (mysqli_query($conn, $query)) {


    
    echo "<div style='color: green; <b>Suksess</b>Laporan dari <b>$nama</b> Telah Diterima</div<hr>";

}else{
    echo "Error:" . mysqli_error($conn);
}
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan -Helpdesk</title>
</head>
<body>
    <h1>Kirim Laporan Pengaduan</h1> 
    <form>
        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Nama Lengkap" required><br><br>
        <label>Isi Laporan</label>
        <textarea name="isi_laporan" placeholder="Tulis Kendala Anda Disini"></textarea><br><br>

        <button type="submit">Kirim Laporan</button>
    </form>
    
</body>
</html>