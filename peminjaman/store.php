<?php
include("../utils/koneksi.php");

$anggota_id = $_POST['anggota_id'];
$buku_id = $_POST['buku_id'];
$tanggal_pinjam = $_POST['tanggal_pinjam'];

mysqli_query($conn, "INSERT INTO peminjaman (anggota_id, buku_id, tanggal_pinjam, tanggal_kembali, status) VALUES ('$anggota_id', '$buku_id', '$tanggal_pinjam', NULL, 'dipinjam')");

header("Location: index.php");
?>