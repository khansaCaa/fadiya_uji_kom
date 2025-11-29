<?php

$host = "localhost";
$user = "root"; 
$pass = ""; 
$db   = "simbs"; // ganti sesuai nama database kamu

$koneksi = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
