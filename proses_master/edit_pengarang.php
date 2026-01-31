<?php
require_once __DIR__ . "/../config/koneksi.php";

/* =========================
   VALIDASI PARAMETER ID
   ========================= */
if (!isset($_GET['id'])) {
    header("Location: ../masterdata/master_pengarang.php");
    exit;
}

$id = $_GET['id'];

/* =========================
   AMBIL DATA PENGARANG
   ========================= */
$q = mysqli_query($koneksi, "
    SELECT * FROM pengarang
    WHERE id_pengarang = '$id'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "Data pengarang tidak ditemukan";
    exit;
}

/* =========================
   PROSES UPDATE
   ========================= */
if (isset($_POST['update'])) {

    $nama = $_POST['nama'];

    mysqli_query($koneksi, "
        UPDATE pengarang
        SET nama_pengarang = '$nama'
        WHERE id_pengarang = '$id'
    ");

    header("Location: ../masterdata/master_pengarang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengarang</title>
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
        <h1>Edit Data Pengarang</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Pengarang</label>
                <input type="text"
                       value="<?= $data['id_pengarang']; ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>Nama Pengarang</label>
                <input type="text"
                       name="nama"
                       value="<?= $data['nama_pengarang']; ?>"
                       required>
            </div>

            <button type="submit" name="update" class="btn btn-add">
                Update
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
