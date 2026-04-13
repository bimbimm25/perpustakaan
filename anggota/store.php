<?php
include("../utils/koneksi.php");

$name = $_POST['nama'];
$kelas = $_POST['kelas'];
$alamat = $_POST['alamat'];
$tanggal_daftar = $_POST['tanggal_daftar'];
$gmail = $_POST['gmail'];
$password = $_POST['password'];

mysqli_query($conn, "INSERT INTO anggota (nama, kelas, alamat, tanggal_daftar, gmail, password) VALUES ('$name', '$kelas', '$alamat', '$tanggal_daftar', '$gmail', '$password')");

header("location: index.php");
?>