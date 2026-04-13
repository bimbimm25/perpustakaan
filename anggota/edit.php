<?php
include("../utils/koneksi.php");

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM anggota WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit buku</title>
</head>
<body>
    <h1>Edit buku</h1>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $row['id']; ?>">
        Nama anggota: <br>
        <input type="text" name="nama" value="<?= $row['nama']; ?>">
        <br><br>
        Kelas: <br>
        <input type="text" name="kelas" value="<?= $row['kelas']; ?>">
        <br><br>
        Alamat: <br>
        <input type="text" name="alamat" value="<?= $row['alamat']; ?>">
        <br><br>
        Tanggal daftar: <br>
        <input type="date" name="tanggal_daftar" value="<?= $row['tanggal_daftar']; ?>">
        <br><br>
        Gmail: <br>
        <input type="email" name="gmail" value="<?= $row['gmail']; ?>">
        <br><br>
        Password: <br>
        <input type="password" name="password" value="<?= $row['password']; ?>">
        <br><br>
        <input type="submit" value="Simpan">

    </form>
</body>
</html>