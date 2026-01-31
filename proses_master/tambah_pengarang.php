<?php
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/auto_id.php";

/* =========================
   AUTO ID PENGARANG
   ========================= */
$id_pengarang = autoID($koneksi, "pengarang", "id_pengarang", "PGR");

/* =========================
   SIMPAN DATA
   ========================= */
if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];

    mysqli_query($koneksi, "
        INSERT INTO pengarang
        (id_pengarang, nama_pengarang)
        VALUES
        ('$id_pengarang', '$nama')
    ");

    header("Location: ../masterdata/master_pengarang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengarang</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="../masterdata/master_pengarang.php" class="active">
        Data Pengarang
    </a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="header">
        <h1>Tambah Data Pengarang</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Pengarang</label>
                <input type="text" value="<?= $id_pengarang ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Pengarang</label>
                <input type="text" name="nama" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
            </button>

            <a href="../masterdata/master_pengarang.php"
               class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>
</div>

</body>
</html>
