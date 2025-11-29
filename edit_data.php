<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require("function.php");

// Ambil ID dari URL
$id = $_GET["id"];

// Ambil data lama berdasarkan ID
$buku = query("SELECT * FROM buku WHERE id = $id")[0];

// Tombol submit ditekan
if (isset($_POST["tombol_submit"])) {
    
    if (edit_data($_POST) > 0) {
        echo "<script>
                alert('Data buku berhasil diupdate!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal mengupdate data buku!');
                document.location.href = 'index.php';
              </script>";
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">
    
    <h2 class="text-center fw-bold mb-4">Edit Data Buku</h2>
    <a href="index.php" class="d-block mb-3">← Kembali</a>

    <div class="col-md-6 mx-auto bg-white p-4 shadow-sm rounded">

        <form action="" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= $buku['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?= $buku['gambar']; ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Judul Buku</label>
                <input type="text" class="form-control" name="judul" required
                       value="<?= $buku['judul']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Pengarang</label>
                <input type="text" class="form-control" name="pengarang" required
                       value="<?= $buku['pengarang']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Penerbit</label>
                <input type="text" class="form-control" name="penerbit" required
                       value="<?= $buku['penerbit']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tahun Terbit</label>
                <input type="number" class="form-control" name="tahun" required
                       value="<?= $buku['tahun']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Stok</label>
                <input type="number" class="form-control" name="stok" required
                       value="<?= $buku['stok']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Gambar Buku</label><br>
                <img src="img/<?= $buku['gambar']; ?>" width="80" class="mb-2">
                <input type="file" class="form-control" name="gambar">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" rows="3"><?= $buku['deskripsi']; ?></textarea>
            </div>

            <button type="submit" name="tombol_submit" class="btn btn-primary w-100">
                Update Data
            </button>

        </form>
    </div>

</div>

</body>
</html>
