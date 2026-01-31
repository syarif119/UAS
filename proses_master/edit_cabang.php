<?php
require_once __DIR__ . "/../config/koneksi.php";

/* =========================
   AMBIL ID DARI URL
   ========================= */
$id = $_GET['id'];

/* =========================
   AMBIL DATA CABANG
   ========================= */
$q = mysqli_query($koneksi, "
    SELECT * FROM cabang
    WHERE id_cabang = '$id'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Data cabang tidak ditemukan");
}

/* =========================
   PROSES UPDATE
   ========================= */
if (isset($_POST['update'])) {

    $nama   = $_POST['nama_cabang'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi, "
        UPDATE cabang
        SET
            nama_cabang = '$nama',
            alamat      = '$alamat'
        WHERE id_cabang = '$id'
    ");

    header("Location: ../masterdata/master_cabang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Cabang</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="../masterdata/master_cabang.php" class="active">
        Data Cabang
    </a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="header">
        <h1>Edit Data Cabang</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Cabang</label>
                <input type="text"
                       value="<?= $data['id_cabang']; ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>Nama Cabang</label>
                <input type="text"
                       name="nama_cabang"
                       value="<?= $data['nama_cabang']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat"
                          rows="3"
                          required><?= $data['alamat']; ?></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-add">
                Update
            </button>

            <a href="../masterdata/master_cabang.php"
               class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>
</div>

</body>
</html>
