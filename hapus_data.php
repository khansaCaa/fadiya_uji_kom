 <?php
require "function.php";
$id = $_GET['id'];

if (hapus_buku($id) > 0)
    echo "<script>alert('Data dihapus!');document.location='index.php';</script>";
else
    echo "<script>alert('Gagal dihapus!');document.location='index.php';</script>";
