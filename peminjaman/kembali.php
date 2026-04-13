<?php
include("../utils/koneksi.php");

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT p.id, a.nama AS nama_anggota, b.judul AS judul_buku, p.tanggal_pinjam, p.status FROM peminjaman p JOIN anggota a ON p.anggota_id = a.id JOIN buku b ON p.buku_id = b.id WHERE p.id='$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    echo "Data peminjaman tidak ditemukan.";
    exit;
}

if ($row['status'] == 'kembali') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Buku</title>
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
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        h2 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        
        .info-section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 30px;
            border-left: 4px solid #2c3e50;
        }
        
        .info-item {
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .info-item:last-child {
            margin-bottom: 0;
        }
        
        .info-label {
            color: #666;
            font-weight: 600;
            font-size: 14px;
        }
        
        .info-value {
            color: #2c3e50;
            font-size: 15px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="date"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 15px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        
        input[type="date"]:focus {
            outline: none;
            border-color: #2c3e50;
            box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
        }
        
        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }
        
        input[type="submit"] {
            flex: 1;
            padding: 12px 24px;
            background-color: #27ae60;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
        }
        
        input[type="submit"]:hover {
            background-color: #229954;
        }
        
        input[type="submit"]:active {
            transform: translateY(1px);
        }
        
        .back-link {
            display: inline-block;
            padding: 12px 24px;
            background-color: #ecf0f1;
            color: #2c3e50;
            text-decoration: none;
            border-radius: 4px;
            font-size: 15px;
            font-weight: 600;
            transition: background-color 0.3s;
            text-align: center;
            flex: 1;
        }
        
        .back-link:hover {
            background-color: #d5dbdb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Pengembalian Buku</h2>
        
        <div class="info-section">
            <div class="info-item">
                <span class="info-label">Nama Anggota:</span>
                <span class="info-value"><?php echo htmlspecialchars($row['nama_anggota']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Judul Buku:</span>
                <span class="info-value"><?php echo htmlspecialchars($row['judul_buku']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Tanggal Pinjam:</span>
                <span class="info-value"><?php echo htmlspecialchars($row['tanggal_pinjam']); ?></span>
            </div>
        </div>
        
        <form action="proses_kembali.php" method="post">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
            
            <div class="form-group">
                <label for="tanggal_kembali">Tanggal Kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali" required>
            </div>
            
            <div class="button-group">
                <input type="submit" value="Simpan Pengembalian">
                <a href="index.php" class="back-link">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>