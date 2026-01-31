<?php
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/auto_id.php";

/* AUTO ID */
$id_petugas = autoID($koneksi, "petugas", "id_petugas", "PTG");

/* SIMPAN DATA */
if (isset($_POST['simpan'])) {

    $nama      = $_POST['nama_petugas'];
    $id_cabang = $_POST['id_cabang'];

    mysqli_query($koneksi, "
        INSERT INTO petugas
        (id_petugas, nama_petugas, id_cabang)
        VALUES
        ('$id_petugas', '$nama', '$id_cabang')
    ");

    header("Location: ../masterdata/master_petugas.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Petugas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="../masterdata/master_petugas.php" class="active">Data Petugas</a>
</div>

<div class="content">
    <div class="header">
        <h1>Tambah Data Petugas</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Petugas</label>
                <input type="text" value="<?= $id_petugas ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Petugas</label>
                <input type="text" name="nama_petugas" required>
            </div>

            <div class="form-group">
                <label>Cabang</label>
                <select name="id_cabang" required>
                    <option value="">-- Pilih Cabang --</option>
                    <?php
                    $q = mysqli_query($koneksi,"SELECT * FROM cabang");
                    while($c = mysqli_fetch_assoc($q)){
                        echo "<option value='{$c['id_cabang']}'>
                                {$c['id_cabang']} - {$c['nama_cabang']}
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="simpan" class="btn btn-add">Simpan</button>
            <a href="../masterdata/master_petugas.php" class="btn btn-delete">Batal</a>

        </form>
    </div>
</div>

</body>
</html>
