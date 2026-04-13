<?php
include("../utils/koneksi.php");
$result = mysqli_query($conn, "SELECT * FROM anggota");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>
</head>
<body>
    <h1>Perpustakaan</h1>
<a href="create.php"> + Tambah anggota</a>
<hr>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Alamat</th>
        <th>Tanggal daftar</th>
        <th>Gmail</th>
        <th>Password</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nama']; ?></td>
        <td><?php echo $row['kelas']; ?></td>
        <td><?php echo $row['alamat']; ?></td>
        <td><?php echo $row['tanggal_daftar']; ?></td>
        <td><?php echo $row['gmail']; ?></td>
        <td><?php echo $row['password']; ?></td>
        <td><a href="edit.php?id=<?= $row['id']; ?>">Edit</a> | <a href="delete.php?id=<?= $row['id']; ?>">Hapus</a></td>
    </tr>
    <?php } ?>
</table>
</body>
</html>