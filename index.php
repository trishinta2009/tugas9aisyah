<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Produk</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #f2f4f7; margin: 0; padding: 0; }
    h2 { text-align: center; margin-top: 20px; color: #333; }
    table { width: 80%; margin: 20px auto; border-collapse: collapse; background: #fff; box-shadow: 0 3px 8px rgba(0,0,0,0.1); }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    th { background: #007bff; color: #fff; }
    tr:nth-child(even) { background: #f9f9f9; }
    a.btn { text-decoration: none; padding: 6px 10px; border-radius: 6px; color: #fff; }
    .tambah { background: #28a745; display: inline-block; margin: 20px auto; text-align: center; }
    .edit { background: #ffc107; }
    .hapus { background: #dc3545; }
    .container { text-align: center; }
</style>
</head>
<body>

<h2>Data Produk</h2>
<div class="container">
    <a href="tambah.php" class="btn tambah">+ Tambah Produk</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php
    $query = mysqli_query($conn, "SELECT * FROM produk");
    while ($data = mysqli_fetch_array($query)) {
        echo "<tr>
            <td>$data[id_produk]</td>
            <td>$data[nama_produk]</td>
            <td>Rp " . number_format($data['harga'], 2, ',', '.') . "</td>
            <td>$data[stok]</td>
            <td>
                <a href='ubah.php?id=$data[id_produk]' class='btn edit'>Ubah</a>
                <a href='hapus.php?id=$data[id_produk]' class='btn hapus' onclick='return confirm(\"Yakin mau hapus?\")'>Hapus</a>
            </td>
        </tr>";
    }
    ?>
</table>

</body>
</html>