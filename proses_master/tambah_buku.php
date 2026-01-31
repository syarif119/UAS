<?php
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/auto_id.php";
require_once __DIR__ . "/../config/auto_isbn.php";

/* =========================
   AUTO GENERATE
   ========================= */
$id_buku = autoID($koneksi, "buku", "id_buku", "BUK");
$isbn    = autoISBN();

/* =========================
   SIMPAN DATA
   ========================= */
if (isset($_POST['simpan'])) {

    $judul       = $_POST['judul'];
    $tahun       = $_POST['tahun_terbit'];
    $stok        = $_POST['stok'];
    $id_kategori = $_POST['id_kategori'];
    $id_penerbit = $_POST['id_penerbit'];

    mysqli_query($koneksi, "
        INSERT INTO buku
        (id_buku, isbn, judul, tahun_terbit, stok, id_kategori, id_penerbit)
        VALUES
        ('$id_buku', '$isbn', '$judul', '$tahun',
         '$stok', '$id_kategori', '$id_penerbit')
    ");

    header("Location: ../masterdata/master_buku.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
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
        <h1>Tambah Data Buku</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Buku</label>
                <input type="text" value="<?= $id_buku ?>" readonly>
            </div>

            <div class="form-group">
                <label>ISBN</label>
                <input type="text" value="<?= $isbn ?>" readonly>
            </div>

            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" required>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $q = mysqli_query($koneksi, "SELECT * FROM kategori");
                    while ($k = mysqli_fetch_assoc($q)) {
                        echo "<option value='{$k['id_kategori']}'>
                                {$k['id_kategori']} - {$k['nama_kategori']}
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <select name="id_penerbit" required>
                    <option value="">-- Pilih Penerbit --</option>
                    <?php
                    $q = mysqli_query($koneksi, "SELECT * FROM penerbit");
                    while ($p = mysqli_fetch_assoc($q)) {
                        echo "<option value='{$p['id_penerbit']}'>
                                {$p['id_penerbit']} - {$p['nama_penerbit']}
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
            </button>

            <a href="../masterdata/master_buku.php" class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>
</div>

</body>
</html>
