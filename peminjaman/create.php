<?php
include("../utils/koneksi.php");

$anggota = mysqli_query($conn, "SELECT id, nama FROM anggota ORDER BY nama ASC");
$buku = mysqli_query($conn, "SELECT id, judul FROM buku ORDER BY judul ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 500px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        h2 {
            color: #333;
            margin-bottom: 25px;
            font-size: 24px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            color: #555;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        select, input[type="date"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        
        select:focus, input[type="date"]:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 0 3px rgba(76,175,80,0.1);
        }
        
        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }
        
        button:hover {
            background-color: #45a049;
        }
        
        button:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Peminjaman</h2>

        <form action="store.php" method="post">
            <div class="form-group">
                <label for="anggota_id">Anggota</label>
                <select name="anggota_id" id="anggota_id" required>
                    <option value="">-- Pilih anggota --</option>
                    <?php while ($row = mysqli_fetch_assoc($anggota)) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['nama']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="buku_id">Buku</label>
                <select name="buku_id" id="buku_id" required>
                    <option value="">-- Pilih buku --</option>
                    <?php while ($row = mysqli_fetch_assoc($buku)) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['judul']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_pinjam">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required>
            </div>

            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>