<?php
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Rak</title>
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
    <a href="master_rak.php" class="active">Data Rak</a>
    <a href="master_penerbit.php">Data Penerbit</a>
    <a href="master_pengarang.php">Data Pengarang</a>
    <a href="master_petugas.php">Data Petugas</a>
    <a href="master_cabang.php">Data Cabang</a>
</div>

<div class="content">
    <div class="header">
        <h1>Kelola Data Rak</h1>
    </div>

    <button class="btn btn-add"
        onclick="location.href='../proses_master/tambah_rak.php'">
        + Tambah Rak
    </button>

    <table>
        <thead>
            <tr>
                <th>ID Rak</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM rak");
        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?= $data['id_rak']; ?></td>
                <td><?= $data['lokasi']; ?></td>
                <td>
                    <a href="../proses_master/edit_rak.php?id=<?= $data['id_rak']; ?>">Edit</a> |
                   <a href="../hapus.php?aksi=rak&id=<?= $data['id_rak']; ?>"
                       onclick="return confirm('Yakin ingin menghapus data rak ini?')">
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
