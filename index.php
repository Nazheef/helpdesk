<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST["nama"];
    $laporan = $_POST["laporan"];

    $query = "INSERT INTO pengaduan (nama, laporan) VALUES ('$nama', '$laporan')";
    
    if (mysqli_query($conn, $query)) {
        echo "<div style='color: green;'><b>Sukses</b> Laporan dari <b>$nama</b> telah diterima</div><hr>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// ambil data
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
    <input type="text" name="nama" placeholder="Nama Lengkap" required><br><br>

    <label>Isi Laporan</label><br>
    <textarea name="laporan" placeholder="Tulis Kendala Anda Disini" required></textarea><br><br>

    <button type="submit">Kirim Laporan</button>
</form>

<hr>

<h2>Daftar Laporan Masuk</h2>
<table>
    <tr>
        <th>No</th>
        <th>Nama Pelapor</th>
        <th>Isi Laporan</th>
    </tr>

    <?php
    $no = 1;
    while ($row = mysqli_fetch_array($result)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['nama']; ?></td>
        <td><?php echo $row['laporan']; ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>