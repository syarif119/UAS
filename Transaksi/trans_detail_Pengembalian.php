<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengembalian</title>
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
    <a href="trans_detail_pengembalian.php" class="active">Detail Pengembalian</a>
    <a href="trans_denda.php"> Data Denda</a>
    <a href="trans_buku_pengarang.php">Buku & Pengarang</a>
</div>

<div class="content">

    <div class="header">
        <h1>Detail Pengembalian</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_trans/tambah_detail_pengembalian.php'">
        + Transaksi Baru
    </button>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID Kembali</th>
                    <th>ID Buku</th>
                    <th>Kondisi Buku</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $q = mysqli_query($koneksi,"SELECT * FROM pengembalian_detail");
            while($d = mysqli_fetch_assoc($q)){
                echo "<tr>
                    <td>{$d['id_kembali']}</td>
                    <td>{$d['id_buku']}</td>
                    <td>{$d['kondisi_buku']}</td>
                </tr>";
            }
            ?>

            </tbody>
        </table>
    </div>

</div>
</body>
</html>
