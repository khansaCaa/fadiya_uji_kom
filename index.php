<?php
session_start();

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require "function.php";

// -----------------------------------------
// SEARCH
// -----------------------------------------
$keyword = "";
$where = "";

if (isset($_POST["tombol_search"])) {
    $keyword = $_POST["keyword"];
    $where = "WHERE judul LIKE '%$keyword%' 
              OR pengarang LIKE '%$keyword%' 
              OR penerbit LIKE '%$keyword%' 
              OR kategori_id LIKE '%$keyword%' 
              OR deskripsi LIKE '%$keyword%'";
}

// -----------------------------------------
// PAGINATION
// -----------------------------------------
$jumlahDataPerHalaman = 5;

$totalDataQuery = query("SELECT COUNT(*) AS total FROM buku $where")[0];
$jumlahData = $totalDataQuery['total'];
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
$halamanAktif = isset($_GET["halaman"]) ? $_GET["halaman"] : 1;
$awalData = ($halamanAktif - 1) * $jumlahDataPerHalaman;

$produk = query("SELECT * FROM buku $where ORDER BY id DESC LIMIT $awalData, $jumlahDataPerHalaman");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<style>
body { background: #f0f2f5; }
.sidebar {
    width: 250px; height: 100vh; background: #23272f;
    color: white; position: fixed; padding: 20px 15px;
}
.sidebar-item { padding: 10px; margin-bottom: 8px; border-radius: 8px; }
.sidebar-item:hover { background: #343a46; }
.content { margin-left: 260px; padding: 25px; }
.navbar-custom {
    height: 60px; background: white; border-radius: 10px;
    padding: 10px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}
</style>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="mb-4"><i class="fa-solid fa-circle-user"></i> Cha Library</h4>
    <p class="text-secondary">DATA MASTER</p>

    <div class="sidebar-item">
        <a href="index.php" class="text-white"><i class="fa-solid fa-box"></i> Data Produk</a>
    </div>

    <div class="sidebar-item">
        <a href="index_kategori.php" class="text-white"><i class="fa-solid fa-tags"></i> Data Kategori</a>
    </div>

    <p class="text-secondary mt-3">AUTENTIKASI</p>

    <div class="sidebar-item bg-danger">
        <a href="logout.php" class="text-white">
            <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
        </a>
    </div>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- NAVBAR -->
    <div class="navbar-custom d-flex justify-content-between align-items-center mb-4">
        <h5 class="m-0">Data Produk</h5>
        <div><i class="fa-solid fa-user"></i> <?= isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest'; ?></div>
    </div>

    <a href="tambah_data.php" class="btn btn-primary mb-3">
        <i class="fa-solid fa-plus"></i> Tambah Data
    </a>

    <!-- SEARCH -->
    <form class="mb-2" action="" method="POST" style="max-width: 250px;">
        <div class="input-group input-group-sm">
            <input type="text" class="form-control" name="keyword" placeholder="Cari produk..." autocomplete="off">
            <button class="btn btn-primary" type="submit" name="tombol_search">
                <i class="bi bi-search"></i> Cari
            </button>
        </div>
    </form>

    <!-- PAGINATION -->
    <nav aria-label="Page navigation example">
        <ul class="pagination">
            <?php if ($halamanAktif > 1) : ?>
                <li class="page-item">
                    <a class="page-link" href="?halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                <li class="page-item <?= ($i == $halamanAktif) ? 'active' : '' ?>">
                    <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($halamanAktif < $jumlahHalaman) : ?>
                <li class="page-item">
                    <a class="page-link" href="?halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- TABEL -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover text-center">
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
                        <!-- Kategori klik → index_kategori.php -->
                        <td>
                            <a href="index_kategori.php?kategori=<?= $p['kategori']; ?>" class="text-decoration-none">
                                <?= $p['kategori']; ?>
                            </a>
                        </td>
                        <td style="max-width:250px; text-align:left;"><?= $p['deskripsi']; ?></td>
                        <td><?= $p['tanggal_input']; ?></td>
                        <td>
                            <a href="edit_data.php?id=<?= $p['id']; ?>" class="btn btn-warning btn-sm"> Edit</a>
                            <a href="hapus_data.php?id=<?= $p['id']; ?>" 
                               class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">
                            Hapus </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
