<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pengaduan WHERE id='$id'");
$row = mysqli_fetch_array($data);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $laporan = $_POST['laporan'];

    // FIX DI SINI
    $update = "UPDATE pengaduan SET name='$nama', laporan='$laporan' WHERE id='$id'";

    if (mysqli_query($conn, $update)) {
        header("location:index.php");
    }
}
?>

<h2>Edit Laporan</h2>

<form method="POST">
<label>Nama:</label><br>
<!-- FIX DI SINI -->
<input type="text" name="nama" value="<?php echo $row['name']; ?>"><br><br>

<label>Laporan:</label><br>
<textarea name="laporan"><?php echo $row['laporan']; ?></textarea><br><br>

<button type="submit">Simpan Perubahan</button>
<a href="index.php">Batal</a>
</form>