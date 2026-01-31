<?php
include_once __DIR__ . "/../config/koneksi.php";

/* =========================
   PROSES SIMPAN
   ========================= */
if (isset($_POST['simpan'])) {

    $id_buku       = $_POST['id_buku'];
    $id_pengarang  = $_POST['id_pengarang'];

$cek = mysqli_query($koneksi, "
    SELECT 1 FROM buku_pengarang
    WHERE id_buku='$id_buku'
      AND id_pengarang='$id_pengarang'
");

if (mysqli_num_rows($cek) > 0) {
    header("Location: ../transaksi/trans_buku_pengarang.php?status=duplikat");
    exit;
}

mysqli_query($koneksi, "
    INSERT INTO buku_pengarang
    (id_buku, id_pengarang)
    VALUES
    ('$id_buku', '$id_pengarang')
");

header("Location: ../transaksi/trans_buku_pengarang.php?status=berhasil");
exit;



    header("Location: ../transaksi/trans_buku_pengarang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku Pengarang</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="../master/buku.php">Buku</a>
    <a href="../master/pengarang.php">Pengarang</a>
    <a href="../transaksi/trans_buku_pengarang.php" class="active">
        Buku & Pengarang
    </a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="header">
        <h1>Tambah Buku Pengarang</h1>
    </div>

    <div class="form-container">
        <form method="post">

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

            <!-- ID PENGARANG -->
            <div class="form-group">
                <label>Pengarang</label>
                <select name="id_pengarang" required>
                    <option value="">-- Pilih Pengarang --</option>
                    <?php
                    $q = mysqli_query($koneksi, "
                        SELECT id_pengarang, nama_pengarang
                        FROM pengarang
                        ORDER BY nama_pengarang
                    ");
                    while ($p = mysqli_fetch_assoc($q)) {
                        echo "<option value='{$p['id_pengarang']}'>
                                {$p['id_pengarang']} - {$p['nama_pengarang']}
                              </option>";
                    }
                    ?>
                </select>
            </div>

            <!-- BUTTON -->
            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
            </button>

            <a href="../transaksi/trans_buku_pengarang.php"
               class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>
</div>

</body>
</html>
