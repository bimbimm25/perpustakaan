<?php
include("../utils/koneksi.php");

$name = $POST['nama'];
$kelas = $POST['kelas'];
$alamat = $_POST['alamat'];
$tanggal_daftar = $_POST['tanggal_daftar'];
$gmail = $_POST['gmail'];
$password = $_POST['password'];

mysqli_query($conn, "UPDATE anggota SET nama='$name', kelas='$kelas', alamat='$alamat', tanggal_daftar='$tanggal_daftar', gmail='$gmail', password='$password' WHERE id='".$_POST['id']."'");

header("location: index.php");
?>