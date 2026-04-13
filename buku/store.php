<?php
include("../utils/koneksi.php");

$name = $_POST['nama'];
$penulis = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$tahun_terbit = $_POST['tahun_terbit'];
$stok = $_POST['stok'];

mysqli_query($conn, "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES ('$name', '$penulis', '$penerbit', '$tahun_terbit', '$stok')");

header("Location: index.php");
?>