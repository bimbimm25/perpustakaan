<?php
include("../utils/koneksi.php");

$id = $_GET['id'];
$data = mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");

header("Location: index.php");
?>