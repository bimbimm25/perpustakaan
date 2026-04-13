<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Tambah anggota</h2>

    <form action="store.php" method="post">
    Nama anggota: <br>
    <input type="text" name="nama" required><br><br>
    Kelas: <br>
    <input type="text" name="kelas" required><br><br>
    Alamat: <br>
    <input type="text" name="alamat" required><br><br>
    Tanggal daftar: <br>
    <input type="date" name="tanggal_daftar" required><br><br>
    Gmail: <br>
    <input type="email" name="gmail" required><br><br>
    Password: <br>
    <input type="password" name="password" required><br><br>
    <input type="submit" value="Simpan">
</form>
</body>
</html>