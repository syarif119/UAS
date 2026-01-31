<?php
require_once __DIR__ . "/../config/koneksi.php";

/* =========================
   VALIDASI PARAMETER ID
   ========================= */
if (!isset($_GET['id'])) {
    header("Location: ../masterdata/master_anggota.php");
    exit;
}

$id = $_GET['id'];

/* =========================
   AMBIL DATA ANGGOTA
   ========================= */
$q = mysqli_query($koneksi, "
    SELECT * FROM anggota
    WHERE id_anggota = '$id'
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "Data anggota tidak ditemukan";
    exit;
}

/* =========================
   PROSES UPDATE
   ========================= */
if (isset($_POST['update'])) {

    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];

    mysqli_query($koneksi, "
        UPDATE anggota SET
            nama   = '$nama',
            alamat = '$alamat',
            no_hp  = '$no_hp'
        WHERE id_anggota = '$id'
    ");

    header("Location: ../masterdata/master_anggota.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Anggota</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="../masterdata/master_anggota.php" class="active">
        Data Anggota
    </a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="header">
        <h1>Edit Data Anggota</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Anggota</label>
                <input type="text"
                       value="<?= $data['id_anggota']; ?>"
                       readonly>
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text"
                       name="nama"
                       value="<?= $data['nama']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text"
                       name="alamat"
                       value="<?= $data['alamat']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="text"
                       name="no_hp"
                       value="<?= $data['no_hp']; ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Tanggal Daftar</label>
                <input type="date"
                       value="<?= $data['tanggal_daftar']; ?>"
                       readonly>
            </div>

            <button type="submit" name="update" class="btn btn-add">
                Update
            </button>

            <a href="../masterdata/master_anggota.php"
               class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>

</div>

</body>
</html>
