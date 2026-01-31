<?php include "../config/koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Peminjaman</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>
    
    <div class="category">Transaksi</div>
    <a href="trans_peminjaman.php">Peminjaman</a>
    <a href="trans_detail_peminjaman.php" class="active">Detail Peminjaman</a>
    <a href="trans_pengembalian.php">Pengembalian</a>
    <a href="trans_detail_pengembalian.php">Detail Pengembalian</a>
    <a href="trans_denda.php">Data Denda</a>
    <a href="trans_buku_pengarang.php">Buku & Pengarang</a>
</div>

<div class="content">
    <div class="header">
        <h1>Detail Peminjaman</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_trans/tambah_detail_peminjaman.php'">
        + Transaksi Baru
    </button>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID Peminjaman</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                </tr>
            </thead>
            <tbody>

            <?php
                $query = mysqli_query($koneksi, "
                    SELECT
                        pd.id_peminjaman,
                        a.nama AS nama_anggota,
                        b.judul,
                        p.tanggal_pinjam
                    FROM peminjaman_detail pd
                    JOIN peminjaman p ON pd.id_peminjaman = p.id_peminjaman
                    JOIN anggota a    ON p.id_anggota = a.id_anggota
                    JOIN buku b       ON pd.id_buku = b.id_buku
                    ORDER BY p.tanggal_pinjam DESC
                ");

            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>
                    <td>{$row['id_peminjaman']}</td>
                    <td>{$row['nama_anggota']}</td>
                    <td>{$row['judul']}</td>
                    <td>{$row['tanggal_pinjam']}</td>
                </tr>";
            }
            ?>

            </tbody>
        </table>
    </div>
</div>

</body>
</html>
