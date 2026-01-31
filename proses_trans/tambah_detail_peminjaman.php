<?php
include_once __DIR__ . "/../config/koneksi.php";

/* =========================
   PROSES SIMPAN
   ========================= */
if (isset($_POST['simpan'])) {

    $id_peminjaman = $_POST['id_peminjaman'];
    $id_buku       = $_POST['id_buku'];

    mysqli_query($koneksi, "
        INSERT INTO peminjaman_detail
        (id_peminjaman, id_buku)
        VALUES
        ('$id_peminjaman', '$id_buku')
    ");

    header("Location: ../transaksi/trans_detail_peminjaman.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Detail Peminjaman</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Transaksi</div>
    <a href="../transaksi/trans_peminjaman.php">Peminjaman</a>
    <a href="../transaksi/trans_detail_peminjaman.php" class="active">
        Detail Peminjaman
    </a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="header">
        <h1>Tambah Detail Peminjaman</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <!-- ID PEMINJAMAN -->
            <div class="form-group">
                <label>ID Peminjaman</label>
                <select name="id_peminjaman" required>
                    <option value="">-- Pilih Peminjaman --</option>
                    <?php
                    $q = mysqli_query($koneksi, "
                        SELECT id_peminjaman 
                        FROM peminjaman
                        ORDER BY tanggal_pinjam DESC
                    ");
                    while ($p = mysqli_fetch_assoc($q)) {
                        echo "<option value='{$p['id_peminjaman']}'>
                                {$p['id_peminjaman']}
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <!-- ID BUKU -->
            <div class="form-group">
                <label>Buku</label>
                <select name="id_buku" required>
                    <option value="">-- Pilih Buku --</option>
                    <?php
                    $q = mysqli_query($koneksi, "
                        SELECT id_buku, judul 
                        FROM buku
                        ORDER BY judul
                    ");
                    while ($b = mysqli_fetch_assoc($q)) {
                        echo "<option value='{$b['id_buku']}'>
                                {$b['id_buku']} - {$b['judul']}
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <!-- BUTTON -->
            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
            </button>

            <a href="../transaksi/trans_detail_peminjaman.php"
               class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>
</div>

</body>
</html>
