<?php
include_once __DIR__ . "/../config/koneksi.php";

/* =========================
   PROSES SIMPAN
   ========================= */
if (isset($_POST['simpan'])) {

    $id_kembali = $_POST['id_kembali'];
    $id_buku    = $_POST['id_buku'];
    $kondisi    = $_POST['kondisi'];

    /* CEK DUPLIKAT (PK GABUNGAN) */
    $cek = mysqli_query($koneksi, "
        SELECT *
        FROM pengembalian_detail
        WHERE id_kembali = '$id_kembali'
        AND id_buku = '$id_buku'
    ");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Buku ini sudah tercatat pada pengembalian tersebut!');
            history.back();
        </script>";
        exit;
    }

    /* INSERT JIKA AMAN */
    mysqli_query($koneksi, "
        INSERT INTO pengembalian_detail
        (id_kembali, id_buku, kondisi_buku)
        VALUES
        ('$id_kembali', '$id_buku', '$kondisi')
    ");

    header("Location: ../transaksi/trans_detail_pengembalian.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Detail Pengembalian</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Transaksi</div>
    <a href="../transaksi/trans_pengembalian.php">Pengembalian</a>
    <a href="../transaksi/trans_detail_pengembalian.php" class="active">
        Detail Pengembalian
    </a>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="header">
        <h1>Tambah Detail Pengembalian</h1>
    </div>

    <div class="form-container">
        <form method="post">

            <!-- ID KEMBALI -->
            <div class="form-group">
                <label>ID Pengembalian</label>
                <select name="id_kembali" required>
                    <option value="">-- Pilih Pengembalian --</option>
                    <?php
                    $q = mysqli_query($koneksi, "
                        SELECT id_kembali
                        FROM pengembalian
                        ORDER BY tanggal_kembali DESC
                    ");
                    while ($d = mysqli_fetch_assoc($q)) {
                        echo "<option value='{$d['id_kembali']}'>
                                {$d['id_kembali']}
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

            <!-- KONDISI -->
            <div class="form-group">
                <label>Kondisi Buku</label>
                <select name="kondisi" required>
                    <option value="Baik">Baik</option>
                    <option value="Rusak">Rusak</option>
                    <option value="Hilang">Hilang</option>
                </select>
            </div>

            <!-- BUTTON -->
            <button type="submit" name="simpan" class="btn btn-add">
                Simpan
            </button>

            <a href="../transaksi/trans_detail_pengembalian.php"
               class="btn btn-delete">
                Batal
            </a>

        </form>
    </div>
</div>

</body>
</html>
