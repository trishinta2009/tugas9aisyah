<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ubah Produk</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #f2f4f7; }
    form { width: 400px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.>    input { width: 100%; padding: 8px; margin-bottom: 10px; border-radius: 6px; border: 1px solid #ccc; }
    button { background: #28a745; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; }
    a { text-decoration: none; color: #007bff; }
</style>
</head>
<body>

<?php
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id'");
$data = mysqli_fetch_array($query);
?>

<h2 style="text-align:center;">Ubah Produk</h2>
<form action="" method="post">
    <label>Nama Produk</label>
    <input type="text" name="nama_produk" value="<?= $data['nama_produk'] ?>" required>
    <label>Harga</label>
    <input type="number" name="harga" step="0.01" value="<?= $data['harga'] ?>" required>
    <label>Stok</label>
    <input type="number" name="stok" value="<?= $data['stok'] ?>" required>
    <button type="submit" name="ubah">Simpan Perubahan</button>
    </form>
<center><a href="index.php">← Kembali</a></center>

<?php
if (isset($_POST['ubah'])) {
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $sql = "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok' WHERE id_produk='$id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data berhasil diubah!');window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data!');</script>";
    }
}
?>
</body>
</html>