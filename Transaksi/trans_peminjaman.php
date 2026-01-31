<?php
require_once __DIR__ . "/../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Peminjaman</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>
    
    <div class="category">Transaksi</div>
    <a href="trans_peminjaman.php" class="active">Peminjaman</a>
    <a href="trans_detail_peminjaman.php">Detail Peminjaman</a>
    <a href="trans_pengembalian.php">Pengembalian</a>
    <a href="trans_detail_pengembalian.php">Detail Pengembalian</a>
    <a href="trans_denda.php">Data Denda</a>
    <a href="trans_buku_pengarang.php">Buku & Pengarang</a>
</div>

<div class="content">
    <div class="header">
        <h1>Transaksi Peminjaman</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_trans/tambah_peminjaman.php'">
    + Transaksi Baru
</button>
    <table>
        <thead>
            <tr>
                <th>ID Peminjaman</th>
                <th>ID Anggota</th>
                <th>ID Petugas</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Jatuh Tempo</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM peminjaman");
        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?= $data['id_peminjaman']; ?></td>
                <td><?= $data['id_anggota']; ?></td>
                <td><?= $data['id_petugas']; ?></td>
                <td><?= $data['tanggal_pinjam']; ?></td>
                <td><?= $data['tanggal_jatuh_tempo']; ?></td>
            </tr>
        <?php } ?>

        </tbody>
    </table>
</div>

</body>
</html>
