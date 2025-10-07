<?php
include "koneksi.php";

$id = $_GET['id'];
$sql = "DELETE FROM produk WHERE id_produk='$id'";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Data berhasil dihapus!');window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!');window.location='index.php';</script>";
}
?>