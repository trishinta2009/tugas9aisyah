<?php
$host = "localhost";
$user = "xirpl3-26"; // ubah jika perlu, misal 0087391853
$pass = "0087391853";
$db   = "db_xirpl3-26_1";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>