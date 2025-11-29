<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require "function.php";

// Ambil kategori dari link jika ada
$kategori_id = isset($_GET['kategori_id']) ? $_GET['kategori_id'] : '';

// Filter data buku berdasarkan kategori (opsional)
$where = '';
if ($kategori_id) {
    $where = "WHERE kategori_id = '$kategori_id'";
}

// Pagination
$jumlahDataPerHalaman = 5;
$totalDataQuery = query("SELECT COUNT(*) AS total FROM buku $where")[0];
$jumlahData = $totalDataQuery['total'];
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
$halamanAktif = isset($_GET["halaman"]) ? $_GET["halaman"] : 1;
$awalData = ($halamanAktif - 1) * $jumlahDataPerHalaman;

// Ambil data buku kategori
$produk = query("SELECT * FROM buku $where ORDER BY id DESC LIMIT $awalData, $jumlahDataPerHalaman");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Produk Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Data Produk Kategori <?= $kategori_id ? $kategori_id : 'Semua' ?></h3>

    <div class="mb-3 d-flex justify-content-between">
        <a href="tambah_kategori.php" class="btn btn-primary">Tambah Kategori</a>
        <a href="index.php" class="btn btn-secondary">Kembali ke Semua Produk</a>
    </div>

    <!-- Pagination -->
    <nav>
        <ul class="pagination">
            <?php if ($halamanAktif > 1) : ?>
                <li class="page-item">
                    <a class="page-link" href="?kategori_id=<?= $kategori_id ?>&halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                <li class="page-item <?= ($i == $halamanAktif) ? 'active' : '' ?>">
                    <a class="page-link" href="?kategori_id=<?= $kategori_id ?>&halaman=<?= $i; ?>">
                        <?= $i; ?>
                    </a>
                </li>
            <?php endfor; ?>

            <?php if ($halamanAktif < $jumlahHalaman) : ?>
                <li class="page-item">
                    <a class="page-link" href="?kategori_id=<?= $kategori_id ?>&halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Gambar</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Tanggal Input</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = $awalData + 1; ?>
            <?php foreach ($produk as $p) : ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= $p['id']; ?></td>
                <td><?= $p['judul']; ?></td>
                <td><?= $p['pengarang']; ?></td>
                <td><?= $p['penerbit']; ?></td>
                <td><?= $p['tahun']; ?></td>
                <td><?= $p['stok']; ?></td>
                <td><img src="img/<?= $p['gambar']; ?>" width="60"></td>
                <td>
                    <a href="index_kategori.php?kategori=<?= $p['kategori']; ?>" class="text-decoration-none">
                                <?= $p['kategori']; ?>
                            </a>
                </td>
                <td><?= $p['deskripsi']; ?></td>
                <td><?= $p['tanggal_input']; ?></td>
                <td>
                    <a href="edit_data.php?id=<?= $p['id']; ?>" class="btn btn-warning btn-sm"> Edit</a>
                    <a href="hapus_kategori.php?kategori_id=<?= $p['kategori_id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus kategori ini?');">
                        Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
</body>
</html>
