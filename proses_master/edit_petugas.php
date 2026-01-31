<?php
require_once __DIR__ . "/../config/koneksi.php";

$id = $_GET['id'];

/* AMBIL DATA */
$q = mysqli_query($koneksi, "
    SELECT * FROM petugas WHERE id_petugas='$id'
");
$data = mysqli_fetch_assoc($q);

/* UPDATE */
if (isset($_POST['update'])) {

    $nama      = $_POST['nama_petugas'];
    $id_cabang = $_POST['id_cabang'];

    mysqli_query($koneksi, "
        UPDATE petugas SET
            nama_petugas = '$nama',
            id_cabang    = '$id_cabang'
        WHERE id_petugas = '$id'
    ");

    header("Location: ../masterdata/master_petugas.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Petugas</title>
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
        <h1>Edit Data Petugas</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Petugas</label>
                <input type="text" value="<?= $data['id_petugas'] ?>" readonly>
            </div>

            <div class="form-group">
                <label>Nama Petugas</label>
                <input type="text" name="nama_petugas"
                       value="<?= $data['nama_petugas'] ?>" required>
            </div>

            <div class="form-group">
                <label>Cabang</label>
                <select name="id_cabang" required>
                    <?php
                    $q = mysqli_query($koneksi,"SELECT * FROM cabang");
                    while($c = mysqli_fetch_assoc($q)){
                        $sel = ($c['id_cabang']==$data['id_cabang'])?"selected":"";
                        echo "<option value='{$c['id_cabang']}' $sel>
                                {$c['nama_cabang']}
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="update" class="btn btn-add">Update</button>
            <a href="../masterdata/master_petugas.php" class="btn btn-delete">Batal</a>

        </form>
    </div>
</div>

</body>
</html>
