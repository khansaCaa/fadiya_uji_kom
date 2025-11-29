<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require("function.php");

if (isset($_POST['tombol_submit'])) {

    if (tambah_data($_POST) > 0) {
        echo "<script>
                alert('Data buku berhasil ditambahkan!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menambahkan buku!');
                document.location.href = 'index.php';
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">
    
    <h2 class="text-center fw-bold mb-4">Tambah Data Buku</h2>
    <a href="index.php" class="d-block mb-3">← Kembali</a>

    <div class="col-md-6 mx-auto bg-white p-4 shadow-sm rounded">

        <form action="" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label fw-bold">Judul Buku</label>
                <input type="text" class="form-control" name="judul" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Pengarang</label>
                <input type="text" class="form-control" name="pengarang" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Penerbit</label>
                <input type="text" class="form-control" name="penerbit" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tahun Terbit</label>
                <input type="number" class="form-control" name="tahun" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Stok</label>
                <input type="number" class="form-control" name="stok" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Gambar Buku</label>
                <input type="file" class="form-control" name="gambar" required>
            </div>


            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="3"></textarea>
            </div>

            <button type="submit" name="tombol_submit" class="btn btn-primary w-100">
                Simpan
            </button>

        </form>
    </div>

</div>

</body>
</html>
