<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SIMBS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f6f7fb; }
.sidebar {
    width:250px;
    height:100vh;
    background:#2d3436;
    padding:20px;
    position:fixed;
    color:white;
}
.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:10px;
    border-radius:6px;
}
.sidebar a:hover{
    background:#636e72;
}
.content {
    margin-left:260px;
    padding:20px;
}
.topbar {
    background:white;
    padding:10px 20px;
    border-bottom:1px solid #ddd;
}
</style>
</head>

<body>

<div class="sidebar">
    <h4>📚 SIMBS</h4>
    <hr>
    <b>Data Master</b>
    <a href="/simbs/index.php">📘 Data Buku</a>
    <a href="/simbs/kategori/index.php">📂 Data Kategori</a>
    <hr>
    <b>Autentikasi</b>
    <a href="/simbs/logout.php">🚪 Sign Out</a>
</div>

<div class="content">
<div class="topbar d-flex justify-content-between">
    <div>Home / <?= $judul_halaman ?? "" ?></div>
    <div><b><?= $_SESSION["username"] ?? "Nama Kamu" ?></b></div>
</div>
