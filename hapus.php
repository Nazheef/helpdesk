<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = "DELETE FROM pengaduan WHERE id = $id";

if (mysqli_query($conn, $query)) {
    echo "<div style='color: green;'><b>Sukses</b> Laporan telah dihapus</div><hr>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>