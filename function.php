<?php

// ======================================
// KONEKSI DATABASE
// ======================================
$conn = mysqli_connect("localhost", "root", "", "simbs");

if (!$conn) {
    die("Koneksi database gagal!");
}

// ======================================
// FUNCTION QUERY
// ======================================
function query($query)
{
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}



// ======================================
// REGISTER USER
// ======================================
function register($data)
{
    global $conn;

    $username = strtolower(trim($data["username"]));
    $email    = strtolower(trim($data["email"]));
    $password = $data["password"];

    if ($username == "" || $email == "" || $password == "") {
        return "Semua field wajib diisi!";
    }

    // cek username duplikat
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        return "Username sudah digunakan!";
    }

    // cek email duplikat
    $cek2 = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek2) > 0) {
        return "Email sudah digunakan!";
    }

    // hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, email, password)
              VALUES ('$username', '$email', '$hash')";

    if (mysqli_query($conn, $query)) {
        return true;
    } else {
        return "Gagal melakukan register!";
    }
}



// ======================================
// LOGIN USER
// ======================================
function login($data)
{
    global $conn;

    $username = strtolower(trim($data["username"]));
    $password = $data["password"];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if (mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row["password"])) {

            $_SESSION["login"] = true;
            $_SESSION["username"] = $row["username"];
            $_SESSION["id"] = $row["id"];

            return 1; // success
        } else {
            return "Password salah!";
        }
    }

    return "Username tidak ditemukan!";
}



// ======================================
// UPLOAD FILE GAMBAR
// ======================================
function upload()
{
    $namaFile = $_FILES["gambar"]["name"];
    $tmpName  = $_FILES["gambar"]["tmp_name"];
    $error    = $_FILES["gambar"]["error"];

    // jika user tidak pilih gambar
    if ($error === 4) {
        return "";
    }

    // ekstensi
    $validExt = ["jpg", "jpeg", "png"];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ext, $validExt)) {
        return false;
    }

    // nama file baru unik
    $namaBaru = uniqid() . "." . $ext;

    move_uploaded_file($tmpName, "img/" . $namaBaru);

    return $namaBaru;
}



// ======================================
// TAMBAH DATA BUKU (sesuai tabel Anda)
// ======================================
function tambah_buku($data)
{
    global $conn;

    $judul      = htmlspecialchars($data["judul"]);
    $pengarang  = htmlspecialchars($data["pengarang"]);
    $penerbit   = htmlspecialchars($data["penerbit"]);
    $tahun      = htmlspecialchars($data["tahun"]);
    $stok       = htmlspecialchars($data["stok"]);
    $kategori   = htmlspecialchars($data["kategori_id"]);
    $deskripsi  = htmlspecialchars($data["deskripsi"]);

    // upload gambar
    $gambar = upload();
    if ($gambar === false) {
        return "Format gambar tidak valid!";
    }

    $query = "
        INSERT INTO buku 
        (judul, pengarang, penerbit, tahun, stok, kategori_id, gambar, deskripsi, tanggal_input)
        VALUES
        ('$judul', '$pengarang', '$penerbit', '$tahun', '$stok', '$kategori', '$gambar', '$deskripsi', NOW())
    ";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}



// ======================================
// EDIT DATA BUKU
// ======================================
function edit_buku($data)
{
    global $conn;

    $id         = $data["id"];
    $judul      = htmlspecialchars($data["judul"]);
    $pengarang  = htmlspecialchars($data["pengarang"]);
    $penerbit   = htmlspecialchars($data["penerbit"]);
    $tahun      = htmlspecialchars($data["tahun"]);
    $stok       = htmlspecialchars($data["stok"]);
    $kategori   = htmlspecialchars($data["kategori_id"]);
    $deskripsi  = htmlspecialchars($data["deskripsi"]);

    $gambar_lama = $data["gambar_lama"];

    // cek jika ada gambar baru
    if ($_FILES["gambar"]["error"] === 4) {
        $gambar = $gambar_lama;
    } else {
        $gambar = upload();

        if ($gambar === false) {
            return -1;
        }

        // hapus gambar lama
        if ($gambar_lama != "" && file_exists("img/" . $gambar_lama)) {
            unlink("img/" . $gambar_lama);
        }
    }

    $query = "
        UPDATE buku SET
            judul='$judul',
            pengarang='$pengarang',
            penerbit='$penerbit',
            tahun='$tahun',
            stok='$stok',
            kategori_id='$kategori',
            gambar='$gambar',
            deskripsi='$deskripsi'
        WHERE id=$id
    ";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}



// ======================================
// HAPUS BUKU
// ======================================
function hapus_buku($id)
{
    global $conn;

    // ambil gambar dulu
    $buku = query("SELECT * FROM buku WHERE id=$id")[0];

    if ($buku["gambar"] != "" && file_exists("img/" . $buku["gambar"])) {
        unlink("img/" . $buku["gambar"]);
    }

    mysqli_query($conn, "DELETE FROM buku WHERE id=$id");

    return mysqli_affected_rows($conn);
}

?>
