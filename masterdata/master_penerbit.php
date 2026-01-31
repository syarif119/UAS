<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Penerbit</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="master_anggota.php">Data Anggota</a>
    <a href="master_buku.php">Data Buku</a>
    <a href="master_kategori.php">Data Kategori</a>
    <a href="master_rak.php">Data Rak</a>
    <a href="master_penerbit.php" class="active">Data Penerbit</a>
    <a href="master_pengarang.php">Data Pengarang</a>
    <a href="master_petugas.php">Data Petugas</a>
    <a href="master_cabang.php">Data Cabang</a>
</div>

<div class="content">
    <div class="header">
        <h1>Kelola Data Penerbit</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_master/tambah_penerbit.php'">
        + Tambah Penerbit
    </button>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID Penerbit</th>
                    <th>Nama Penerbit</th>
                    <th>Kota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $query = "SELECT * FROM penerbit";
            $result = mysqli_query($koneksi, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".$row['id_penerbit']."</td>";
                    echo "<td>".$row['nama_penerbit']."</td>";
                    echo "<td>".$row['kota']."</td>";
                    echo "<td>
                            <a href='../proses_master/edit_penerbit.php?id=".$row['id_penerbit']."'>Edit</a> |
                            <a href='../hapus.php?aksi=penerbit&id=".$row['id_penerbit']."'
                               onclick=\"return confirm('Yakin ingin menghapus data penerbit ini?')\">
                               Hapus
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Data penerbit kosong</td></tr>";
            }
            ?>

            </tbody>
        </table>
    </div>
</div>

</body>
</html>
