<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Pengarang</title>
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
    <a href="master_pengarang.php" class="active">Data Pengarang</a>
    <a href="master_petugas.php">Data Petugas</a>
    <a href="master_cabang.php">Data Cabang</a>
</div>

<div class="content">
    <div class="header">
        <h1>Kelola Data Pengarang</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_master/tambah_pengarang.php'">
        + Tambah Pengarang
    </button>

    <table>
        <thead>
            <tr>
                <th>ID Pengarang</th>
                <th>Nama Pengarang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM pengarang");
        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?= $data['id_pengarang']; ?></td>
                <td><?= $data['nama_pengarang']; ?></td>
                <td>
                    <a href="../proses_master/edit_pengarang.php?id=<?= $data['id_pengarang']; ?>">Edit</a> |
                   <a href='../hapus.php?aksi=pengarang&id=<?= $data['id_pengarang']; ?>'
                               onclick="return confirm('Yakin ingin menghapus data pengarang ini?')">
                               Hapus
                    </a>
                </td>
            </tr>
        <?php } ?>

        </tbody>
    </table>
</div>

</body>
</html>
