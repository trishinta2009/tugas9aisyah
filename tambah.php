<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Produk</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #f2f4f7; }
    form { width: 400px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.>    input { width: 100%; padding: 8px; margin-bottom: 10px; border-radius: 6px; border: 1px solid #ccc; }
    button { background: #007bff; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; }
    a { text-decoration: none; color: #007bff; }
</style>
</head>
<body>

<h2 style="text-align:center;">Tambah Produk</h2>
<form action="" method="post">
    <label>Nama Produk</label>
    <input type="text" name="nama_produk" required>
    <label>Harga</label>
    <input type="number" name="harga" step="0.01" required>
    <label>Stok</label>
    <input type="number" name="stok" required>
    <button type="submit" name="simpan">Simpan</button>
</form>
<center><a href="index.php">← Kembali</a></center>

<?php
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
     $sql = "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama', '$harga', '$stok')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data berhasil ditambahkan!');window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah data!');</script>";
    }
}
?>
</body>
</html>