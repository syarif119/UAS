<?php
include_once __DIR__ . "/../config/koneksi.php";
include_once __DIR__ . "/../config/auto_id.php";

/* AUTO GENERATE ID */
$id_kembali = autoID($koneksi, "pengembalian", "id_kembali", "KMB");

/* PROSES SIMPAN */
if (isset($_POST['simpan'])) {

    $id_peminjaman   = $_POST['id_peminjaman'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $id_petugas      = $_POST['id_petugas'];

    $query = mysqli_query($koneksi, "
        INSERT INTO pengembalian
        (id_kembali, id_peminjaman, tanggal_kembali, id_petugas)
        VALUES
        ('$id_kembali', '$id_peminjaman', '$tanggal_kembali', '$id_petugas')
    ");

    if ($query) {
        header("Location: ../transaksi/trans_pengembalian.php");
        exit;
    } else {
        die("Gagal menyimpan data pengembalian");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengembalian</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Transaksi</div>
    <a href="../transaksi/trans_pengembalian.php" class="active">Pengembalian</a>
</div>

<div class="content">
    <div class="header">
        <h1>Tambah Transaksi Pengembalian</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <div class="form-group">
                <label>ID Kembali</label>
                <input type="text" value="<?= $id_kembali; ?>" readonly>
            </div>

            <div class="form-group">
                <label>ID Peminjaman</label>
                <select name="id_peminjaman" required>
                    <option value="">-- Pilih Peminjaman --</option>
                    <?php
                    $q = mysqli_query($koneksi,"SELECT id_peminjaman FROM peminjaman");
                    while($p = mysqli_fetch_assoc($q)){
                        echo "<option value='$p[id_peminjaman]'>$p[id_peminjaman]</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" required>
            </div>

            <div class="form-group">
                <label>ID Petugas</label>
                <select name="id_petugas" required>
                    <option value="">-- Pilih Petugas --</option>
                    <?php
                    $q = mysqli_query($koneksi,"SELECT id_petugas FROM petugas");
                    while($pt = mysqli_fetch_assoc($q)){
                        echo "<option value='$pt[id_petugas]'>$pt[id_petugas]</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="simpan" class="btn btn-add">Simpan</button>
            <a href="../transaksi/trans_pengembalian.php" class="btn btn-delete">Batal</a>

        </form>
    </div>
</div>

</body>
</html>
