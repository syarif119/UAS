<?php
include_once __DIR__."/../config/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Denda</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>
    <div class="category">Transaksi</div>
    <a href="trans_peminjaman.php">Peminjaman</a>
    <a href="trans_detail_peminjaman.php">Detail Peminjaman</a>
    <a href="trans_pengembalian.php">Pengembalian</a>
    <a href="trans_detail_pengembalian.php">Detail Pengembalian</a>
    <a href="trans_denda.php" class="active">Data Denda</a>
    <a href="trans_buku_pengarang.php">Buku & Pengarang</a>
</div>

<div class="content">

    <div class="header">
        <h1>Data Denda</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_trans/tambah_denda.php'">
        + Transaksi Baru
    </button>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID Denda</th>
                    <th>ID Kembali</th>
                    <th>Jumlah Denda</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $q = mysqli_query($koneksi,"SELECT * FROM denda");
            while($d = mysqli_fetch_assoc($q)){
                echo "<tr>
                    <td>{$d['id_denda']}</td>
                    <td>{$d['id_kembali']}</td>
                    <td>Rp ".number_format($d['jumlah_denda'],0,',','.')."</td>

                </tr>";
            }
            ?>

            </tbody>
        </table>
    </div>

</div>
</body>
</html>
