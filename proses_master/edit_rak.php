<?php
require_once __DIR__ . "/../config/koneksi.php";

/* =========================
   AMBIL DATA BERDASARKAN ID
   ========================= */
$id = $_GET['id'];

$q = mysqli_query($koneksi, "
    SELECT * FROM rak
    WHERE id_rak = '$id'
");

$data = mysqli_fetch_assoc($q);

/* =========================
   PROSES UPDATE
   ========================= */
if (isset($_POST['update'])) {

    $nama = $_POST['nama'];

    mysqli_query($koneksi, "
        UPDATE rak
        SET lokasi = '$nama'
        WHERE id_rak = '$id'
    ");

    header("Location: ../masterdata/master_rak.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Rak</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="../masterdata/master_rak.php" class="active">
        Data Rak
    </a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="header">
        <h1>Edit Data Rak</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Rak</label>
                <input type="text"
                       value="<?= $data['id_rak'] ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>Nama Rak</label>
                <input type="text"
                       name="nama"
                       value="<?= $data['lokasi'] ?>"
                       required>
            </div>

            <button type="submit" name="update" class="btn btn-add">
                Update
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
