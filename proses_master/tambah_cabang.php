<?php
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/auto_id.php";

/* =========================
   AUTO ID CABANG
   ========================= */
$id_cabang = autoID($koneksi, "cabang", "id_cabang", "CAB");


/* =========================
   SIMPAN DATA
   ========================= */
if (isset($_POST['simpan'])) {

    $nama   = $_POST['nama_cabang'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi, "
        INSERT INTO cabang (id_cabang, nama_cabang, alamat)
        VALUES ('$id_cabang', '$nama', '$alamat')
    ");

    header("Location: ../masterdata/master_cabang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Cabang</title>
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
        <h1>Tambah Data Cabang</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Cabang</label>
                <input type="text"
                       value="<?= $id_cabang; ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>Nama Cabang</label>
                <input type="text"
                       name="nama_cabang"
                       required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat"
                          rows="3"
                          required></textarea>
            </div>

            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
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
