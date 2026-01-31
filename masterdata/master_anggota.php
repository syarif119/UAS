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
    <a href="master_anggota.php" class="active">Data Anggota</a>
    <a href="master_buku.php">Data Buku</a>
    <a href="master_kategori.php">Data Kategori</a>
    <a href="master_rak.php">Data Rak</a>
    <a href="master_penerbit.php">Data Penerbit</a>
    <a href="master_pengarang.php">Data Pengarang</a>
    <a href="master_petugas.php">Data Petugas</a>
    <a href="master_cabang.php">Data Cabang</a>  
</div>

<div class="content">
    <div class="header">
        <h1>Kelola Data Anggota</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_master/tambah_anggota.php'">
        + Tambah Anggota
    </button>

    <div class="table-container">
        <table border="1" cellspacing="0" cellpadding="8">
            <thead>
                <tr>
                    <th>ID Anggota</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $query = "SELECT * FROM anggota";
            $result = mysqli_query($koneksi, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".$row['id_anggota']."</td>";
                    echo "<td>".$row['nama']."</td>";
                    echo "<td>".$row['alamat']."</td>";
                    echo "<td>".$row['no_hp']."</td>";
                    echo "<td>".$row['tanggal_daftar']."</td>";
                    echo "<td>
                       <a href='../proses_master/edit_anggota.php?id=".$row['id_anggota']."'>Edit</a> |
                        <a href='../hapus.php?aksi=anggota&id=".$row['id_anggota']."' 
                               onclick=\"return confirm('Yakin ingin menghapus data anggota ini?')\">
                               Hapus
                            </a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Data anggota kosong</td></tr>";
            }
            ?>

            </tbody>
        </table>
    </div>
</div>

</body>
</html>
