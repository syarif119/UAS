<?php
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/auto_id.php";

/* =========================
   AUTO ID PENERBIT
   ========================= */
$id_penerbit = autoID($koneksi, "penerbit", "id_penerbit", "PNB");

/* =========================
   SIMPAN DATA
   ========================= */
if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];
    $kota = $_POST['kota'];

    mysqli_query($koneksi, "
        INSERT INTO penerbit
        (id_penerbit, nama_penerbit, kota)
        VALUES
        ('$id_penerbit', '$nama', '$kota')
    ");

    header("Location: ../masterdata/master_penerbit.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penerbit</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="../masterdata/master_penerbit.php" class="active">
        Data Penerbit
    </a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="header">
        <h1>Tambah Data Penerbit</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Penerbit</label>
                <input type="text" value="<?= $id_penerbit ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Penerbit</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Kota</label>
                <input type="text" name="kota" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
            </button>

            <a href="../masterdata/master_penerbit.php"
               class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>
</div>

</body>
</html>
