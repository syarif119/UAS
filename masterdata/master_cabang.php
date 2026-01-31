<?php
include "../config/koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Cabang</title>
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
    <a href="master_penerbit.php">Data Penerbit</a>
    <a href="master_pengarang.php">Data Pengarang</a>
    <a href="master_petugas.php">Data Petugas</a>
    <a href="master_cabang.php" class="active">Data Cabang</a>  
</div>

<div class="content">
    <div class="header">
        <h1>Kelola Data Cabang</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_master/tambah_cabang.php'">
        + Tambah Cabang
    </button>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID Cabang</th>
                    <th>Nama Cabang</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $q = mysqli_query($koneksi, "SELECT * FROM cabang");
            while ($c = mysqli_fetch_assoc($q)) {
                echo "<tr>
                    <td>{$c['id_cabang']}</td>
                    <td>{$c['nama_cabang']}</td>
                    <td>{$c['alamat']}</td>
                    <td>
                        <a href='../proses_master/edit_cabang.php?id={$c['id_cabang']}'>Edit</a> |
                        <a href='../hapus.php?aksi=cabang&id={$c['id_cabang']}'
                           onclick=\"return confirm('Yakin hapus data ini?')\">
                           Hapus
                        </a>
                    </td>
                </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
