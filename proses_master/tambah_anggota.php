<?php
include "../config/koneksi.php";
include "../config/auto_id.php";

/* AUTO ID ANGGOTA */
$id_anggota = autoID($koneksi, "anggota", "id_anggota", "AGT");

/* SIMPAN DATA */
if (isset($_POST['simpan'])) {

    $nama            = $_POST['nama'];
    $alamat          = $_POST['alamat'];
    $no_hp           = $_POST['no_hp'];
    $tanggal_daftar  = $_POST['tanggal_daftar'];

    mysqli_query($koneksi, "
        INSERT INTO anggota
        (id_anggota, nama, alamat, no_hp, tanggal_daftar)
        VALUES
        ('$id_anggota', '$nama', '$alamat', '$no_hp', '$tanggal_daftar')
    ");

    header("Location: ../masterdata/master_anggota.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota</title>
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
        <h1>Tambah Data Anggota</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Anggota</label>
                <input type="text" value="<?= $id_anggota ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" required>
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="text" name="no_hp" required>
            </div>

            <div class="form-group">
                <label>Tanggal Daftar</label>
                <input type="date" name="tanggal_daftar" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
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
