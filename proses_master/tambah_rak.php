<?php
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/auto_id.php";

/* AUTO ID RAK */
$id_rak = autoID($koneksi, "rak", "id_rak", "RAK");

/* SIMPAN DATA */
if (isset($_POST['simpan'])) {

    $lokasi = $_POST['nama'];

    mysqli_query($koneksi, "
        INSERT INTO rak
        (id_rak, lokasi)
        VALUES
        ('$id_rak', '$lokasi')
    ");

    header("Location: ../masterdata/master_rak.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Rak</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="../masterdata/master_rak.php" class="active">
        Data Rak
    </a>
</div>

<div class="content">
    <div class="header">
        <h1>Tambah Data Rak</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Rak</label>
                <input type="text" value="<?= $id_rak ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Rak</label>
                <input type="text" name="nama" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
            </button>

            <a href="../masterdata/master_rak.php"
               class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>
</div>

</body>
</html>
