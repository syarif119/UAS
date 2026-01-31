<?php
require_once __DIR__ . "/../config/koneksi.php";

/* =========================
   AMBIL DATA BERDASARKAN ID
   ========================= */
$id = $_GET['id'];

$q = mysqli_query($koneksi, "
    SELECT * FROM kategori
    WHERE id_kategori = '$id'
");

$data = mysqli_fetch_assoc($q);

/* =========================
   PROSES UPDATE
   ========================= */
if (isset($_POST['update'])) {

    $nama = $_POST['nama'];

    mysqli_query($koneksi, "
        UPDATE kategori
        SET nama_kategori = '$nama'
        WHERE id_kategori = '$id'
    ");

    header("Location: ../masterdata/master_kategori.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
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
        <h1>Edit Data Kategori</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Kategori</label>
                <input type="text"
                       value="<?= $data['id_kategori'] ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text"
                       name="nama"
                       value="<?= $data['nama_kategori'] ?>"
                       required>
            </div>

            <button type="submit" name="update" class="btn btn-add">
                Update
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
