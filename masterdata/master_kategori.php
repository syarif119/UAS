<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Anggota</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Perpustakaan</h2>
    <a href="../index.php">Dashboard</a>

    <div class="category">Master Data</div>
    <a href="master_anggota.php">Data Anggota</a>
    <a href="master_buku.php">Data Buku</a>
    <a href="master_kategori.php" class="active">Data Kategori</a>
    <a href="master_rak.php">Data Rak</a>
    <a href="master_penerbit.php">Data Penerbit</a>
    <a href="master_pengarang.php">Data Pengarang</a>
    <a href="master_petugas.php">Data Petugas</a>
    <a href="master_cabang.php">Data Cabang</a>  
</div>

<div class="content">
    <div class="header">
        <h1>Kelola Data Kategori</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_master/tambah_kategori.php'">
        + Tambah Kategori
    </button>

    <div class="table-container">
        <table border="1" cellspacing="0" cellpadding="8">
            <thead>
                <tr>
                    <th>ID Kategori</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $query = "SELECT * FROM kategori";
            $result = mysqli_query($koneksi, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".$row['id_kategori']."</td>";
                    echo "<td>".$row['nama_kategori']."</td>";
                    echo "<td>
                            <a href='../proses_master/edit_kategori.php?id=".$row['id_kategori']."'>Edit</a> |
                            <a href='../hapus.php?aksi=kategori&id=".$row['id_kategori']."' 
                               onclick=\"return confirm('Yakin ingin menghapus?')\">
                               Hapus
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Data kategori kosong</td></tr>";
            }
            ?>

            </tbody>
        </table>
    </div>
</div>

</body>
</html>
