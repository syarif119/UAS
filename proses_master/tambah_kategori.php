<?php
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/auto_id.php";

/* =========================
   AUTO ID KATEGORI
   ========================= */
$id_kategori = autoID($koneksi, "kategori", "id_kategori", "KAT");

/* =========================
   SIMPAN DATA
   ========================= */
if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];

    mysqli_query($koneksi, "
        INSERT INTO kategori
        (id_kategori, nama_kategori)
        VALUES
        ('$id_kategori', '$nama')
    ");

    header("Location: ../masterdata/master_kategori.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="../masterdata/master_kategori.php" class="active">
        Data Kategori
    </a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="header">
        <h1>Tambah Data Kategori</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Kategori</label>
                <input type="text" value="<?= $id_kategori ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
            </button>

            <a href="../masterdata/master_kategori.php"
               class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>
</div>

</body>
</html>
