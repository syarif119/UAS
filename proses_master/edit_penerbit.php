<?php
require_once __DIR__ . "/../config/koneksi.php";

/* =========================
   VALIDASI PARAMETER ID
   ========================= */
if (!isset($_GET['id'])) {
    header("Location: ../masterdata/master_penerbit.php");
    exit;
}

$id = $_GET['id'];

/* =========================
   AMBIL DATA PENERBIT
   ========================= */
$q = mysqli_query($koneksi, "
    SELECT * FROM penerbit
    WHERE id_penerbit = '$id'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "Data penerbit tidak ditemukan";
    exit;
}

/* =========================
   PROSES UPDATE
   ========================= */
if (isset($_POST['update'])) {

    $nama = $_POST['nama'];   // HARUS 'nama'
    $kota = $_POST['kota'];

    mysqli_query($koneksi, "
        UPDATE penerbit
        SET nama_penerbit = '$nama',
            kota = '$kota'
        WHERE id_penerbit = '$id'
    ");

    header("Location: ../masterdata/master_penerbit.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penerbit</title>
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
        <h1>Edit Data Penerbit</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Penerbit</label>
                <input type="text"
                       value="<?= $data['id_penerbit']; ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>Nama Penerbit</label>
                <input type="text"
                       name="nama"
                       value="<?= $data['nama_penerbit']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Kota</label>
                <input type="text"
                       name="kota"
                       value="<?= $data['kota']; ?>"
                       required>
            </div>

            <button type="submit" name="update" class="btn btn-add">
                Update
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
