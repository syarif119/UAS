<?php
include_once __DIR__ . "/../config/koneksi.php";
include_once __DIR__ . "/../config/auto_id.php";

/* AUTO ID */
$id_denda = autoID($koneksi, "denda", "id_denda", "DND");

/* SIMPAN */
if (isset($_POST['simpan'])) {

    $id_kembali    = $_POST['id_kembali'];
    $jumlah_denda  = $_POST['jumlah_denda'];

    mysqli_query($koneksi, "
        INSERT INTO denda
        (id_denda, id_kembali, jumlah_denda)
        VALUES
        ('$id_denda', '$id_kembali', '$jumlah_denda')
    ");

    header("Location: ../transaksi/trans_denda.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Denda</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Transaksi</div>
    <a href="../transaksi/trans_denda.php" class="active">Denda</a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="header">
        <h1>Tambah Denda</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <!-- ID DENDA -->
            <div class="form-group">
                <label>ID Denda</label>
                <input type="text" value="<?= $id_denda ?>" readonly>
            </div>

            <!-- ID KEMBALI -->
            <div class="form-group">
                <label>ID Pengembalian</label>
                <select name="id_kembali" required>
                    <option value="">-- Pilih Pengembalian --</option>
                    <?php
                    $q = mysqli_query($koneksi, "SELECT id_kembali FROM pengembalian");
                    while ($k = mysqli_fetch_assoc($q)) {
                        echo "<option value='{$k['id_kembali']}'>{$k['id_kembali']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- JUMLAH DENDA -->
            <div class="form-group">
                <label>Jumlah Denda</label>
                <input type="number" name="jumlah_denda" required>
            </div>

            <!-- BUTTON -->
            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
            </button>

            <a href="../transaksi/trans_denda.php" class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>
</div>

</body>
</html>
