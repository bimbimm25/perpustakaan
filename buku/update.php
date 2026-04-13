<?php
include("../utils/koneksi.php");

$name = $_POST['nama'];
$penulis = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$tahun_terbit = $_POST['tahun_terbit'];
$stok = $_POST['stok'];

mysqli_query($conn, "UPDATE buku SET judul='$name', penulis='$penulis', penerbit='$penerbit', tahun_terbit='$tahun_terbit', stok='$stok' WHERE id='".$_POST['id']."'");

header("Location: index.php");
?>