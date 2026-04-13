<?php
session_start();

if (!isset($_SESSION['gmail'])) {
    header("Location: login.php");
    exit;
}
?>


<body>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f5f5f5;
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }
    
    .card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        padding: 30px;
        margin-bottom: 20px;
    }
    
    h2 {
        color: #333;
        margin-bottom: 15px;
    }
    
    p {
        color: #666;
        margin-bottom: 25px;
        font-size: 16px;
    }
    
    .actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    a {
        padding: 12px 24px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .logout {
        background-color: #ff0000;
        color: white;
    }
    
    .logout:hover:hover {
        background-color: #b30000;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 0, 0, 0.3);
    }
    
    .daftar-buku {
        background-color: #28a745;
        color: white;
    }
    
    .daftar-buku:hover {
        background-color: #1e7e34;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40,167,69,0.3);
    }

    .daftar-peminjaman {
        background-color: #007bff;
        color: white;
    }

    .daftar-peminjaman:hover {
        background-color: #0056b3;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,123,255,0.3);

}
</style>
<div class="container">
    <div class="card" style="text-align: center;">
<h2>Selamat datang</h2>
<p>Login berhasil sebagai <?php echo $_SESSION['gmail']; ?></p>

<a href="logout.php" class="logout">Logout</a>
<a href="buku/index.php" class="daftar-buku">Lihat Daftar Buku</a>
<a href="peminjaman/index.php" class="daftar-peminjaman">Lihat Daftar Peminjaman</a>
</head>
</body>