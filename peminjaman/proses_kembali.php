<?php
include("../utils/koneksi.php");

$id = $_POST['id'];
$tanggal_kembali = $_POST['tanggal_kembali'];

mysqli_query($conn, "UPDATE peminjaman SET tanggal_kembali='$tanggal_kembali', status='kembali' WHERE id=$id");

header("Location: index.php");
?>
