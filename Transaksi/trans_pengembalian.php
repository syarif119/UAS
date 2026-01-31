<?php
require_once __DIR__ . "/../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Pengembalian</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>
    
    <div class="category">Transaksi</div>
    <a href="trans_peminjaman.php">Peminjaman</a>
    <a href="trans_detail_peminjaman.php">Detail Peminjaman</a>
    <a href="trans_pengembalian.php" class="active">Pengembalian</a>
    <a href="trans_detail_pengembalian.php">Detail Pengembalian</a>
    <a href="trans_denda.php">Data Denda</a>
    <a href="trans_buku_pengarang.php">Buku & Pengarang</a>
</div>

<div class="content">
    <div class="header">
        <h1>Transaksi Pengembalian</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_trans/tambah_pengembalian.php'">
    + Transaksi Baru
</button>


    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID Kembali</th>
                    <th>ID Peminjaman</th>
                    <th>Tanggal Kembali</th>
                    <th>ID Petugas</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM pengembalian");

            if (mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_assoc($query)) {
                    echo "<tr>";
                    echo "<td>".$row['id_kembali']."</td>";
                    echo "<td>".$row['id_peminjaman']."</td>";
                    echo "<td>".$row['tanggal_kembali']."</td>";
                    echo "<td>".$row['id_petugas']."</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Data pengembalian kosong</td></tr>";
            }
            ?>

            </tbody>
        </table>
    </div>
</div>

</body>
</html>
