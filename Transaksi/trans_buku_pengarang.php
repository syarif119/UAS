<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku & Pengarang</title>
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
    <a href="trans_denda.php">Data Denda</a>
    <a href="trans_buku_pengarang.php" class="active">Buku & Pengarang</a>
</div>

<div class="content">
    <div class="header">
        <h1>Relasi Buku & Pengarang</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_trans/tambah_buku_pengarang.php'">
        + Transaksi Baru
    </button>
    
    <div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Buku</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $no = 1;
            $query = mysqli_query($koneksi, "
                SELECT 
                    bp.id_buku,
                    bp.id_pengarang,
                    b.judul,
                    p.nama_pengarang
                FROM buku_pengarang bp
                JOIN buku b ON bp.id_buku = b.id_buku
                JOIN pengarang p ON bp.id_pengarang = p.id_pengarang
            ");


        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>".$no++."</td>";
                echo "<td>".$row['id_buku']."</td>";
                echo "<td>".$row['judul']."</td>";
                echo "<td>".$row['nama_pengarang']."</td>";

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Data relasi belum ada</td></tr>";
        }
        ?>

        </tbody>
    </table>
</div>

</body>
</html>
