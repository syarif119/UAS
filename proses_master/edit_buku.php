<?php
require_once __DIR__ . "/../config/koneksi.php";

/* =========================
   VALIDASI ID
   ========================= */
if (!isset($_GET['id'])) {
    header("Location: ../masterdata/master_buku.php");
    exit;
}

$id = $_GET['id'];

/* =========================
   AMBIL DATA BUKU
   ========================= */
$q = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id'");
$buku = mysqli_fetch_assoc($q);

if (!$buku) {
    echo "Data buku tidak ditemukan";
    exit;
}

/* =========================
   PROSES UPDATE
   ========================= */
if (isset($_POST['update'])) {

    $isbn        = $_POST['isbn'];
    $judul       = $_POST['judul'];
    $tahun       = $_POST['tahun'];
    $stok        = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $id_penerbit = $_POST['id_penerbit'];

    mysqli_query($koneksi, "
        UPDATE buku SET
            isbn='$isbn',
            judul='$judul',
            tahun_terbit='$tahun',
            stok='$stok',
            id_kategori='$id_kategori',
            id_penerbit='$id_penerbit'
        WHERE id_buku='$id'
    ");

    header("Location: ../masterdata/master_buku.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Buku</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="../masterdata/master_buku.php" class="active">Data Buku</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="header">
        <h1>Edit Data Buku</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Buku</label>
                <input type="text"
                       value="<?= $buku['id_buku']; ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>ISBN</label>
                <input type="text"
                       name="isbn"
                       value="<?= $buku['isbn']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Judul</label>
                <input type="text"
                       name="judul"
                       value="<?= $buku['judul']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number"
                       name="tahun"
                       value="<?= $buku['tahun_terbit']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number"
                       name="stok"
                       value="<?= $buku['stok']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>ID Kategori</label>
                <input type="text"
                       name="id_kategori"
                       value="<?= $buku['id_kategori']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>ID Penerbit</label>
                <input type="text"
                       name="id_penerbit"
                       value="<?= $buku['id_penerbit']; ?>"
                       required>
            </div>

            <button type="submit" name="update" class="btn btn-add">
                Update
            </button>

            <a href="../masterdata/master_buku.php" class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>

</div>

</body>
</html>
