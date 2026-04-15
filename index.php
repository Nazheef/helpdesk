<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST["nama"];
    $laporan = $_POST["laporan"];

    // FIX DI SINI (name, bukan nama)
    $query = "INSERT INTO pengaduan (name, laporan) VALUES ('$nama', '$laporan')";
    
    if (mysqli_query($conn, $query)) {
        echo "<div style='color: green;'><b>Sukses</b> Laporan dari <b>$nama</b> telah diterima</div><hr>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$result = mysqli_query($conn, "SELECT * FROM pengaduan");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan - Helpdesk</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h1>Kirim Laporan Pengaduan</h1> 

<form method="POST">
    <label>Nama Lengkap</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Isi Laporan</label><br>
    <textarea name="laporan" required></textarea><br><br>

    <button type="submit">Kirim Laporan</button>
</form>

<hr>

<h2>Daftar Laporan Masuk</h2>
<table>
    <tr>
        <th>No</th>
        <th>Nama Pelapor</th>
        <th>Isi Laporan</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    while ($row = mysqli_fetch_array($result)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <!-- FIX DI SINI -->
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['laporan']; ?></td>
        <td><a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')">Hapus</a> <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>