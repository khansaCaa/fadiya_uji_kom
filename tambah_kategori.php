<?php
include "koneksi.php";

if (isset($_POST['submit'])) {
    $nama = htmlspecialchars($_POST['nama_kategori']);

    $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama')";
    mysqli_query($koneksi, $query);

    header("Location: index_kategori.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 col-md-4">

    <h3 class="fw-bold mb-3">Tambah Kategori</h3>

    <form method="POST">
        <label class="form-label">Nama Kategori</label>
        <input type="text" class="form-control" name="nama_kategori" required>

        <button class="btn btn-primary w-100 mt-3" name="submit">Simpan</button>
    </form>

</div>

</body>
</html>
