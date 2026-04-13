<?php
$conn = mysqli_connect("localhost", "root", "", "perpus");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>