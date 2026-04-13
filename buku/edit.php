<?php
include("../utils/koneksi.php");

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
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
        Nama buku: <br>
        <input type="text" name="nama" value="<?= $row['judul']; ?>">
        <br><br>
        Penulis: <br>
        <input type="text" name="penulis" value="<?= $row['penulis']; ?>">
        <br><br>
        Penerbit: <br>
        <input type="text" name="penerbit" value="<?= $row['penerbit']; ?>">
        <br><br>
        Tahun terbit : <br>
        <input type="date" name="tahun_terbit" value="<?= $row['tahun_terbit']; ?>">
        <br><br>
        Stok: <br>
        <input type="number" name="stok" value="<?= $row['stok']; ?>">
        <br><br>
        <input type="submit" value="Simpan">

    </form>
</body>
</html>