<?php
session_start();
include "utils/koneksi.php";

$gmail = $_POST['gmail'];
$password = $_POST['password'];

$query = "SELECT * FROM anggota WHERE gmail='$gmail' AND password='$password'";
$result = mysqli_query($conn, $query);

$data = mysqli_fetch_assoc($result);

if ($data) {
    $_SESSION['gmail'] = $data['gmail'];
    header("Location: dashboard.php");
} else {
    echo "Login gagal. Gmail atau password salah.";
}
?>